<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class RiskModels
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Factor Covariance Matrix */
    public function covariance(array $params = []): mixed
    {
        return $this->client->get('/risk-models/covariance', $params);
    }

    /** Factor Exposure */
    public function exposure(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/risk-models/exposure/' . rawurlencode($identifier), $params);
    }

    /** Factor Returns */
    public function factorReturns(array $params = []): mixed
    {
        return $this->client->get('/risk-models/factor-returns', $params);
    }

    /** Available Risk Factors */
    public function factors(array $params = []): mixed
    {
        return $this->client->get('/risk-models/factors', $params);
    }

    /** Portfolio Risk Decomposition */
    public function portfolioRisk(mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/risk-models/portfolio-risk', $body, $params);
    }
}
