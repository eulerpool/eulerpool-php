<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Backtest
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Optimize Strategy */
    public function optimize(mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/backtest/optimize', $body, $params);
    }

    /** Run Backtest */
    public function run(mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/backtest/run', $body, $params);
    }

    /** Strategy Templates */
    public function templates(array $params = []): mixed
    {
        return $this->client->get('/backtest/templates', $params);
    }

    /** Walk-Forward Analysis */
    public function walkForward(mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/backtest/walk-forward', $body, $params);
    }
}
