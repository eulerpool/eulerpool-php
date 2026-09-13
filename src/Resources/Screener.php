<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Screener
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Screener Metadata */
    public function metadata(array $params = []): mixed
    {
        return $this->client->get('/screener/metadata', $params);
    }

    /** Stock Screener */
    public function screen(mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/screener/screen', $body, $params);
    }

    /** Symbol Search */
    public function search(string $query, array $params = []): mixed
    {
        return $this->client->get('/screener/search/' . rawurlencode($query), $params);
    }

    /** Screener Universe */
    public function universe(array $params = []): mixed
    {
        return $this->client->get('/screener/universe', $params);
    }
}
