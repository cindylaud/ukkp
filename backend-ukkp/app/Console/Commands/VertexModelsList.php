<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use GuzzleHttp\Client;
use Exception;

class VertexModelsList extends Command
{
    protected $signature = 'vertex:models';
    protected $description = 'List available publisher Gemini models for current project/location';

    public function handle(): int
    {
        $projectId = env('GOOGLE_PROJECT_ID');
        $location = env('VERTEX_LOCATION', 'us-central1');
        if (!$projectId) {
            $this->error('GOOGLE_PROJECT_ID not set');
            return 1;
        }

        $auth = new \App\Services\VertexAuthService();
        try {
            $token = $auth->getAccessToken();
        } catch (Exception $e) {
            $this->error('Auth error: ' . $e->getMessage());
            return 1;
        }

        // Use global host (region in path) to avoid 404 HTML responses some projects see with region subdomain
        $host = env('VERTEX_API_HOST', 'aiplatform.googleapis.com');
        $url = "https://{$host}/v1/projects/{$projectId}/locations/{$location}/publishers/google/models";
        $client = new Client(['timeout' => 60, 'connect_timeout' => 20]);
        try {
            $resp = $client->get($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Accept' => 'application/json'
                ]
            ]);
        } catch (Exception $e) {
            $this->error('Request failed: ' . $e->getMessage());
            return 1;
        }

        $data = json_decode($resp->getBody()->getContents(), true);
        if (!isset($data['models'])) {
            $this->warn('No models key in response. Raw:');
            $this->line(json_encode($data, JSON_PRETTY_PRINT));
            return 0;
        }
        $this->info('Publisher models available:');
        foreach ($data['models'] as $m) {
            $name = $m['name'] ?? 'unknown';
            $display = $m['displayName'] ?? '';
            $supported = $m['supportedInputModalities'] ?? [];
            $this->line("- {$name} | {$display} | modalities: " . implode(',', $supported));
        }
        return 0;
    }
}
