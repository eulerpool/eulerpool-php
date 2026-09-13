<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Derivatives
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Options Flow */
    public function optionsFlow(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/derivatives/options/flow/' . rawurlencode($identifier), $params);
    }

    /** Options Greeks */
    public function optionsGreeks(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/derivatives/options/greeks/' . rawurlencode($identifier), $params);
    }

    /** IV Surface */
    public function optionsIvSurface(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/derivatives/options/iv-surface/' . rawurlencode($identifier), $params);
    }

    /** Price Option */
    public function optionsPrice(mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/derivatives/options/price', $body, $params);
    }

    /** Strategy Analysis */
    public function optionsStrategy(mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/derivatives/options/strategy', $body, $params);
    }

    /** Unusual Options Activity */
    public function optionsUnusualActivity(array $params = []): mixed
    {
        return $this->client->get('/derivatives/options/unusual-activity', $params);
    }
}
