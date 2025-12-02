<?php

namespace App\Services;

use Exception;

class VertexAuthService
{
    /**
     * Get OAuth2 access token using Service Account JWT for scope cloud-platform.
     */
    public function getAccessToken(): string
    {
        $credentialsPath = storage_path('app/google/ukkp-gcs.json');
        if (!file_exists($credentialsPath)) {
            throw new Exception('Google credentials file not found');
        }

        $creds = json_decode(file_get_contents($credentialsPath), true);
        if (!$creds || !isset($creds['client_email']) || !isset($creds['private_key'])) {
            throw new Exception('Invalid service account JSON');
        }

        $now = time();
        $header = [ 'alg' => 'RS256', 'typ' => 'JWT' ];
        $aud = 'https://oauth2.googleapis.com/token';
        $payload = [
            'iss' => $creds['client_email'],
            'scope' => 'https://www.googleapis.com/auth/cloud-platform',
            'aud' => $aud,
            'iat' => $now,
            'exp' => $now + 3600,
        ];

        $jwt = $this->signJwt($header, $payload, $creds['private_key']);

        $postData = http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]);

        $opts = [
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $postData,
                'timeout' => 30,
            ],
        ];
        $context = stream_context_create($opts);
        $response = file_get_contents($aud, false, $context);
        if ($response === false) {
            throw new Exception('Failed to retrieve access token');
        }
        $data = json_decode($response, true);
        if (!isset($data['access_token'])) {
            throw new Exception('Access token not found in response');
        }
        return $data['access_token'];
    }

    private function base64url_encode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function signJwt(array $header, array $payload, string $privateKey): string
    {
        $segments = [
            $this->base64url_encode(json_encode($header)),
            $this->base64url_encode(json_encode($payload)),
        ];
        $signingInput = implode('.', $segments);

        $key = openssl_pkey_get_private($privateKey);
        if ($key === false) {
            throw new Exception('Invalid private key');
        }
        $signature = '';
        $ok = openssl_sign($signingInput, $signature, $key, OPENSSL_ALGO_SHA256);
        openssl_free_key($key);
        if (!$ok) {
            throw new Exception('Failed to sign JWT');
        }
        $segments[] = $this->base64url_encode($signature);
        return implode('.', $segments);
    }
}
