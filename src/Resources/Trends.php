<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Trends
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Ticker and Trends API */
    public function tickerTrends(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/trends/ticker-trends/' . rawurlencode($symbol), $params);
    }
}
