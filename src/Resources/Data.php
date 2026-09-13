<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Data
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Data catalog */
    public function catalog(array $params = []): mixed
    {
        return $this->client->get('/data/catalog', $params);
    }

    /** Data health */
    public function health(array $params = []): mixed
    {
        return $this->client->get('/data/health', $params);
    }
}
