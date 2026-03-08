<?php

namespace App\Http\Controllers;

use App\Exceptions\PetstoreApiException;
use App\Http\Requests\StorePetRequest;
use App\Http\Requests\UpdatePetRequest;
use App\Services\PetPhotoStorage;
use App\Services\PetstoreApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PetController extends Controller
{
    public function __construct(
        private PetstoreApiService $petstore,
        private PetPhotoStorage $photoStorage
    ) {}

    public function index(Request $request): View
    {
        $status = $request->query('status', 'available');
        $statuses = array_filter(explode(',', $status)) ?: ['available', 'pending', 'sold'];
        $pets = [];

        try {
            $pets = $this->petstore->findByStatus($statuses);
        } catch (PetstoreApiException $e) {
            $request->session()->flash('error', $e->getUserMessage());
        } catch (\Throwable $e) {
            $request->session()->flash('error', 'Unable to connect to Petstore API. Please try again later.');
        }

        return view('pets.index', ['pets' => $pets, 'currentStatus' => $status]);
    }

    public function show(int $pet): View|RedirectResponse
    {
        try {
            $model = $this->petstore->find($pet);
        } catch (PetstoreApiException $e) {
            return redirect()->route('pets.index')->with('error', $e->getUserMessage());
        } catch (\Throwable $e) {
            return redirect()->route('pets.index')->with('error', 'Unable to connect to Petstore API. Please try again later.');
        }

        $photos = $this->buildPhotoList($model);
        return view('pets.show', ['pet' => $model, 'photos' => $photos]);
    }

    public function create(): View
    {
        return view('pets.create');
    }

    public function store(StorePetRequest $request): RedirectResponse
    {
        if ($request->hasFile('image')) {
            $request->validate(['image' => ['file', 'image', 'max:5120']]);
        }

        $payload = $this->buildPetPayload($request->validated());

        try {
            $created = $this->petstore->add($payload);
        } catch (PetstoreApiException $e) {
            return redirect()->back()->withInput()->with('error', $e->getUserMessage());
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Unable to connect to Petstore API. Please try again later.');
        }

        $newId = $created['id'] ?? null;
        if ($newId && $request->hasFile('image')) {
            $file = $request->file('image');
            try {
                $this->petstore->uploadImage((int) $newId, $file->getRealPath(), $file->getClientOriginalName(), null);
            } catch (\Throwable $e) {
            }
            $this->photoStorage->storeUpload($file, (int) $newId);
        }

        return redirect()->route('pets.index')->with('success', 'Pet added.');
    }

    public function edit(int $pet): View|RedirectResponse
    {
        try {
            $model = $this->petstore->find($pet);
        } catch (PetstoreApiException $e) {
            return redirect()->route('pets.index')->with('error', $e->getUserMessage());
        } catch (\Throwable $e) {
            return redirect()->route('pets.index')->with('error', 'Unable to connect to Petstore API. Please try again later.');
        }

        $photos = $this->buildPhotoList($model);
        return view('pets.edit', ['pet' => $model, 'photos' => $photos]);
    }

    public function update(UpdatePetRequest $request, int $pet): RedirectResponse
    {
        if ($request->hasFile('image')) {
            $request->validate(['image' => ['file', 'image', 'max:5120']]);
        }

        $payload = $this->buildPetPayload($request->validated(), $pet);

        try {
            $this->petstore->update($payload);
        } catch (PetstoreApiException $e) {
            return redirect()->back()->withInput()->with('error', $e->getUserMessage());
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Unable to connect to Petstore API. Please try again later.');
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            try {
                $this->petstore->uploadImage($pet, $file->getRealPath(), $file->getClientOriginalName(), null);
            } catch (\Throwable $e) {
            }
            $this->photoStorage->storeUpload($file, $pet);
            return redirect()->route('pets.edit', $pet)->with('success', 'Photo added.');
        }

        return redirect()->route('pets.index')->with('success', 'Pet updated.');
    }

    public function destroy(int $pet): RedirectResponse
    {
        try {
            $this->petstore->delete($pet);
        } catch (PetstoreApiException $e) {
            return redirect()->route('pets.index')->with('error', $e->getUserMessage());
        } catch (\Throwable $e) {
            return redirect()->route('pets.index')->with('error', 'Unable to connect to Petstore API. Please try again later.');
        }

        return redirect()->route('pets.index')->with('success', 'Pet deleted.');
    }

    private function buildPhotoList(array $pet): array
    {
        $photos = [];
        foreach ($this->photoStorage->getPathsForPet((int) $pet['id']) as $path) {
            $photos[] = ['url' => asset('storage/' . $path), 'path' => $path];
        }
        return $photos;
    }

    public function storePhoto(Request $request, int $pet): RedirectResponse
    {
        $request->validate(['image' => ['required', 'file', 'image', 'max:5120']]);
        $file = $request->file('image');
        try {
            $this->petstore->uploadImage($pet, $file->getRealPath(), $file->getClientOriginalName(), null);
        } catch (\Throwable $e) {
        }
        $this->photoStorage->storeUpload($file, $pet);
        return redirect()->route('pets.edit', $pet)->with('success', 'Photo added.');
    }

    public function destroyPhoto(Request $request, int $pet): RedirectResponse
    {
        $path = $request->input('path');
        if (!is_string($path) || $path === '') {
            return redirect()->route('pets.show', $pet)->with('error', 'Invalid request.');
        }
        if (str_contains($path, '..') || !str_starts_with($path, 'pet-photos/')) {
            return redirect()->route('pets.show', $pet)->with('error', 'Invalid request.');
        }
        if (!$this->photoStorage->removePath($pet, $path)) {
            return redirect()->route('pets.edit', $pet)->with('error', 'Photo not found.');
        }
        return redirect()->route('pets.edit', $pet)->with('success', 'Photo removed.');
    }

    private function buildPetPayload(array $data, ?int $id = null): array
    {
        $payload = [
            'name' => $data['name'],
            'photoUrls' => ['https://example.com/placeholder'],
            'status' => $data['status'] ?? null,
        ];

        if ($id !== null) {
            $payload['id'] = $id;
        }

        if (!empty($data['category']['name']) || isset($data['category']['id'])) {
            $payload['category'] = [
                'id' => (int) ($data['category']['id'] ?? 0),
                'name' => $data['category']['name'] ?? '',
            ];
        }

        if (!empty($data['tags'])) {
            $payload['tags'] = array_values(array_map(function ($tag) {
                return [
                    'id' => (int) ($tag['id'] ?? 0),
                    'name' => $tag['name'] ?? '',
                ];
            }, $data['tags']));
        }

        return $payload;
    }
}
