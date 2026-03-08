<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PetPhotoStorage
{
    private string $jsonPath;

    private string $diskPath = 'pet-photos';

    public function __construct()
    {
        $this->jsonPath = storage_path('app/pet_uploaded_photos.json');
    }

    public function getPathsForPet(int $petId): array
    {
        $data = $this->readJson();
        return $data[(string) $petId] ?? [];
    }

    public function addForPet(int $petId, string $relativePath): void
    {
        $data = $this->readJson();
        $key = (string) $petId;
        $data[$key] = array_merge($data[$key] ?? [], [$relativePath]);
        $this->writeJson($data);
    }

    public function storeUpload(UploadedFile $file, int $petId): string
    {
        $ext = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = $petId . '_' . uniqid() . '.' . strtolower($ext);
        $path = $file->storeAs($this->diskPath, $filename, 'public');
        $this->addForPet($petId, $path);
        return $path;
    }

    public function removePath(int $petId, string $relativePath): bool
    {
        $paths = $this->getPathsForPet($petId);
        if (!in_array($relativePath, $paths, true)) {
            return false;
        }
        Storage::disk('public')->delete($relativePath);
        $data = $this->readJson();
        $key = (string) $petId;
        $data[$key] = array_values(array_filter($data[$key] ?? [], fn ($p) => $p !== $relativePath));
        if (empty($data[$key])) {
            unset($data[$key]);
        }
        $this->writeJson($data);
        return true;
    }

    private function readJson(): array
    {
        if (!is_file($this->jsonPath)) {
            return [];
        }
        $raw = file_get_contents($this->jsonPath);
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function writeJson(array $data): void
    {
        if (!is_dir(dirname($this->jsonPath))) {
            mkdir(dirname($this->jsonPath), 0755, true);
        }
        file_put_contents($this->jsonPath, json_encode($data, JSON_PRETTY_PRINT));
    }
}
