<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiService
{
    protected $baseUrl;

    public function __construct()
{
    $this->baseUrl = env('API_URL', 'http://localhost:8001/api'); 
}

    public function post($endpoint, $data = [])
    {
        return Http::withHeaders($this->getHeaders())
                   ->post($this->baseUrl . $endpoint, $data);
    }

    public function get($endpoint, $params = [])
    {
        return Http::withHeaders($this->getHeaders())
                   ->get($this->baseUrl . $endpoint, $params);
    }

    public function put($endpoint, $data = [])
    {
        return Http::withHeaders($this->getHeaders())
                   ->put($this->baseUrl . $endpoint, $data);
    }

    public function delete($endpoint)
    {
        return Http::withHeaders($this->getHeaders())
                   ->delete($this->baseUrl . $endpoint);
    }

    private function getHeaders()
    {
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        if (session()->has('api_token')) {
            $headers['Authorization'] = 'Bearer ' . session('api_token');
        }

        return $headers;
    }
}