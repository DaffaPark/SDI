<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('API_BASE_URL', 'http://localhost/api/v1');
    }

    private function request($method, $endpoint, $data = [])
    {
        $token = session('access_token');
        $url = $this->baseUrl . $endpoint;

        $response = Http::withToken($token)->$method($url, $data);

        // Jika 401 Unauthorized, coba refresh token
        if ($response->status() === 401) {
            $newToken = $this->refreshAccessToken();
            if ($newToken) {
                $response = Http::withToken($newToken)->$method($url, $data);
            }
        }

        if ($response->successful()) {
            return $response->json();
        }

        throw new \Exception("API Error: " . $response->status() . " - " . $response->body());
    }

    private function refreshAccessToken(): ?string
    {
        $refreshToken = session('refresh_token');
        if (!$refreshToken) {
            return null;
        }

        $response = Http::asForm()->post(
            config('services.keycloak.base_url') . '/realms/' . config('services.keycloak.realm') . '/protocol/openid-connect/token',
            [
                'grant_type'    => 'refresh_token',
                'client_id'     => config('services.keycloak.client_id'),
                'client_secret' => config('services.keycloak.client_secret'),
                'refresh_token' => $refreshToken,
            ]
        );

        if ($response->successful()) {
            $data = $response->json();
            session(['access_token' => $data['access_token']]);
            session(['refresh_token' => $data['refresh_token'] ?? $refreshToken]);
            return $data['access_token'];
        }

        // Refresh gagal → hapus session → user harus login ulang
        session()->forget(['access_token', 'refresh_token', 'roles']);
        return null;
    }

    public function get($endpoint) { return $this->request('get', $endpoint); }
    public function post($endpoint, $data) { return $this->request('post', $endpoint, $data); }
    public function put($endpoint, $data) { return $this->request('put', $endpoint, $data); }
    public function delete($endpoint) { return $this->request('delete', $endpoint); }
}