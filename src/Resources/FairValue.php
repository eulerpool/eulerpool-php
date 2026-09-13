<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class FairValue
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Fair Value */
    public function byIsin(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/fair-value/by-isin/' . rawurlencode($identifier), $params);
    }
}
