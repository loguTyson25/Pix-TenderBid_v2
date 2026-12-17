<?php
namespace App\Services;

use Config\Services as CIServices;

class SsoService
{
    private string $baseUrl;
    private string $apiKey;
    private string $vendor;

    public function __construct()
    {
        $config = config('Sso');
        $this->baseUrl = rtrim($config->baseUrl, '/');
        $this->apiKey  = $config->apiKey;
        $this->vendor  = $config->vendor;
    }
    
    public function verifyToken(string $token): array
    {
        return $this->request('post', '/auth/verify-token', [], $token);
    }

    public function createUser(array $userData): array
    {
        return $this->request('post', "/vendors/{$this->vendor}/users/create", $userData);
    }

    public function updateUser(string $vendorUserId, array $userData): array
    {
        return $this->request('post', "/vendors/{$this->vendor}/users/update/{$vendorUserId}", $userData);
    }

    private function request(string $method, string $path, array $payload = [], ?string $bearerToken = null): array
    {
        try {
            $client  = CIServices::curlrequest(['timeout' => 15, 'http_errors' => false]);
            $headers = ['x-api-key' => $this->apiKey];
            if ($bearerToken) {
                $headers['Authorization'] = 'Bearer ' . $bearerToken;
            }

            $response = $client->request(strtoupper($method), $this->baseUrl . $path, [
                'headers' => $headers,
                'json'    => $payload,
            ]);

            $status = $response->getStatusCode();
            $body   = json_decode($response->getBody(), true) ?? $response->getBody();

            if ($status >= 400) {
                log_message('warning', 'SSO API call failed: ' . $path . ' status=' . $status);
                return ['success' => false, 'status' => $status, 'body' => $body, 'error' => 'SSO API returned an error response.'];
            }

            return ['success' => true, 'status' => $status, 'body' => $body, 'error' => null];
        } catch (\Throwable $e) {
            log_message('error', 'SSO API exception: ' . $e->getMessage());
            return ['success' => false, 'status' => null, 'body' => null, 'error' => 'Could not reach the SSO service.'];
        }
    }
}