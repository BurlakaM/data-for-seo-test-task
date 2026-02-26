<?php

namespace App\Services\DataForSeo;

use Illuminate\Support\Facades\Http;

class DataForSeoClient
{
    private string $token;

    private string $baseUrl;

    public function __construct()
    {
        $token = config('dataforseo.token');

        if (empty($token)) {
            throw new \Exception('DataForSeo API token is not set');
        }

        $this->token = $token;
        $this->baseUrl = config('dataforseo.base_url');
    }

    private function headers(): array
    {
        return [
            'Authorization' => 'Basic ' . $this->token,
            'Content-Type'  => 'application/json',
        ];
    }

    public function get(string $endpoint): array
    {
        $response = Http::withHeaders($this->headers())->get($this->baseUrl . $endpoint);
        $response->throw();
        return $response->json();
    }

    public function post(string $endpoint, array $payload): array
    {
        $response = Http::withHeaders($this->headers())->post($this->baseUrl . $endpoint, $payload);
        $response->throw();
        return $response->json();
    }
}
