<?php

namespace App\Services;

use GuzzleHttp\Client;

class AiClient
{
    protected Client $http;
    protected string $base;

    public function __construct()
    {
        $this->base = rtrim(config('services.ai.base_url', env('AI_BASE_URL', 'http://127.0.0.1:7001')), '/');
        $this->http = new Client(['base_uri' => $this->base, 'timeout' => 10]);
    }

    public function embed(string $text): array
    {
        $res = $this->http->post('/embed', ['json' => ['text' => $text]]);
        return json_decode($res->getBody()->getContents(), true)['vector'] ?? [];
    }

    public function skills(string $text): array
    {
        $res = $this->http->post('/skills', ['json' => ['text' => $text]]);
        return json_decode($res->getBody()->getContents(), true)['skills'] ?? [];
    }

    public function match(array $vector, int $topK = 10): array
    {
        $res = $this->http->post('/match', ['json' => ['vector' => $vector, 'top_k' => $topK]]);
        return json_decode($res->getBody()->getContents(), true)['results'] ?? [];
    }
}
