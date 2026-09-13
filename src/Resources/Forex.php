<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Forex
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Forex List API */
    public function list_(array $params = []): mixed
    {
        return $this->client->get('/forex/list', $params);
    }

    /** Forex Rates API */
    public function rates(string $basecurrency, array $params = []): mixed
    {
        return $this->client->get('/forex/rates/' . rawurlencode($basecurrency), $params);
    }
}
