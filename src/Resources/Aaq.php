<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Aaq
{
    public function __construct(private HttpClient $client)
    {
    }

    /** AAQS Score */
    public function byIsin(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/aaqs/by-isin/' . rawurlencode($identifier), $params);
    }
}
