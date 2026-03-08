<?php

namespace App\Services;

use App\Exceptions\PetstoreApiException;
use Illuminate\Support\Facades\Http;

class PetstoreApiService
{
    private string $baseUrl;

    private string $apiKey;

    private int $timeout = 10;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.petstore.base_url'), '/');
        $this->apiKey = config('services.petstore.api_key');
    }

    public function find(int $id): array
    {
        return $this->get("/pet/{$id}");
    }

    public function findByStatus(array $statuses = ['available', 'pending', 'sold']): array
    {
        $status = implode(',', $statuses);
        return $this->get('/pet/findByStatus', ['status' => $status]);
    }

    public function add(array $pet): array
    {
        return $this->post('/pet', $pet);
    }

    public function update(array $pet): array
    {
        return $this->put('/pet', $pet);
    }

    public function delete(int $id): void
    {
        $this->deleteRequest("/pet/{$id}");
    }

    public function uploadImage(int $petId, string $filePath, string $filename, ?string $additionalMetadata = null): array
    {
        $response = Http::timeout($this->timeout)
            ->acceptJson()
            ->attach('file', file_get_contents($filePath), $filename)
            ->post($this->baseUrl . "/pet/{$petId}/uploadImage", [
                'additionalMetadata' => $additionalMetadata ?? '',
            ]);

        return $this->handleResponse($response, "/pet/{$petId}/uploadImage");
    }

    private function get(string $path, array $query = []): array
    {
        $response = $this->request()->get($this->baseUrl . $path, $query);
        return $this->handleResponse($response, $path);
    }

    private function post(string $path, array $body): array
    {
        $response = $this->request()->post($this->baseUrl . $path, $body);
        return $this->handleResponse($response, $path);
    }

    private function put(string $path, array $body): array
    {
        $response = $this->request()->put($this->baseUrl . $path, $body);
        return $this->handleResponse($response, $path);
    }

    private function deleteRequest(string $path): void
    {
        $response = $this->request()
            ->withHeaders(['api_key' => $this->apiKey])
            ->delete($this->baseUrl . $path);
        $this->handleResponse($response, $path);
    }

    private function request(): \Illuminate\Http\Client\PendingRequest
    {
        return Http::timeout($this->timeout)
            ->acceptJson()
            ->asJson();
    }

    private function handleResponse(\Illuminate\Http\Client\Response $response, string $path): array
    {
        if ($response->successful()) {
            $body = $response->json();
            return is_array($body) ? $body : [];
        }

        $status = $response->status();
        $body = $response->json() ?? [];
        $message = $body['message'] ?? $body['type'] ?? $response->body() ?: "Petstore API error ({$status})";

        throw new PetstoreApiException($message, $status, $body);
    }
}
