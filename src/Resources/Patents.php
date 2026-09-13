<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Patents
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Company Patents API */
    public function list_(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/patents/list/' . rawurlencode($ticker), $params);
    }

    /** Patent Statistics API */
    public function stats(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/patents/stats/' . rawurlencode($ticker), $params);
    }
}
