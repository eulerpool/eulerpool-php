<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Charting
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Multi-Symbol Compare */
    public function compare(array $params = []): mixed
    {
        return $this->client->get('/charting/compare', $params);
    }

    /** Technical Indicators */
    public function indicators(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/charting/indicators/' . rawurlencode($identifier), $params);
    }

    /** OHLCV Candles */
    public function ohlcv(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/charting/ohlcv/' . rawurlencode($identifier), $params);
    }

    /** Chart Overlays */
    public function overlay(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/charting/overlay/' . rawurlencode($identifier), $params);
    }

    /** Candlestick Patterns */
    public function patterns(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/charting/patterns/' . rawurlencode($identifier), $params);
    }
}
