<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Bonds
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Bond List / Search API */
    public function list_(array $params = []): mixed
    {
        return $this->client->get('/bonds/list', $params);
    }

    public function prices(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/bonds/prices/' . rawurlencode($identifier), $params);
    }

    public function profile(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/bonds/profile/' . rawurlencode($identifier), $params);
    }

    public function ticks(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/bonds/ticks/' . rawurlencode($identifier), $params);
    }

    /** Government Bond Yield Curve API */
    public function yieldCurve(array $params = []): mixed
    {
        return $this->client->get('/bonds/yield-curve', $params);
    }
}
