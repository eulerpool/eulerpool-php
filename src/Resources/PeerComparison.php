<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class PeerComparison
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Compare Companies */
    public function compare(mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/peer-comparison/compare', $body, $params);
    }

    /** Financial Benchmarking */
    public function financialBenchmarking(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/peer-comparison/financial-benchmarking/' . rawurlencode($identifier), $params);
    }

    /** Available Metrics */
    public function metrics(array $params = []): mixed
    {
        return $this->client->get('/peer-comparison/metrics', $params);
    }

    /** Auto-Detect Peers */
    public function peers(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/peer-comparison/peers/' . rawurlencode($identifier), $params);
    }

    /** Relative Valuation */
    public function relativeValuation(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/peer-comparison/relative-valuation/' . rawurlencode($identifier), $params);
    }

    /** Scatter Plot Data */
    public function scatter(array $params = []): mixed
    {
        return $this->client->get('/peer-comparison/scatter', $params);
    }
}
