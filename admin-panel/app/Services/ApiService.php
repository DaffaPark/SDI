<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.api.base_url', 'http://localhost/api/v1');
    }

    public function getWithQuery($endpoint, $query = [])
    {
        return $this->request('get', $endpoint, [], $query);
    }

    private function request($method, $endpoint, $data = [], $query = [])
    {
        $token = session('access_token');
        $url = $this->baseUrl . $endpoint;

        // Log untuk debugging
        Log::info('API Request', [
            'method' => $method,
            'url' => $url,
            'has_token' => !empty($token),
            'token_preview' => $token ? substr($token, 0, 20) . '...' : null
        ]);

        $request = Http::withToken($token);

        if (!empty($query)) {
            $request->withQueryParameters($query);
        }

        $response = $request->$method($url, $data);

        if ($response->successful()) {
            return $response->json();
        }

        throw new \Exception("API Error: " . $response->status() . " - " . $response->body());
    }

    public function get($endpoint)
    {
        return $this->request('get', $endpoint);
    }
    public function post($endpoint, $data)
    {
        return $this->request('post', $endpoint, $data);
    }
    public function put($endpoint, $data)
    {
        return $this->request('put', $endpoint, $data);
    }
    public function delete($endpoint)
    {
        return $this->request('delete', $endpoint);
    }


}
