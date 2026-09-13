<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class PortfolioRisk
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Brinson Attribution */
    public function attribution(string $portfolioId, array $params = []): mixed
    {
        return $this->client->get('/portfolio-risk/attribution/' . rawurlencode($portfolioId), $params);
    }

    /** Correlation Matrix */
    public function correlation(string $portfolioId, array $params = []): mixed
    {
        return $this->client->get('/portfolio-risk/correlation/' . rawurlencode($portfolioId), $params);
    }

    /** Risk Metrics */
    public function riskMetrics(string $portfolioId, array $params = []): mixed
    {
        return $this->client->get('/portfolio-risk/risk-metrics/' . rawurlencode($portfolioId), $params);
    }

    /** Stress Test */
    public function stressTest(string $portfolioId, mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/portfolio-risk/stress-test/' . rawurlencode($portfolioId), $body, $params);
    }

    /** Tracking Error */
    public function tracking(string $portfolioId, array $params = []): mixed
    {
        return $this->client->get('/portfolio-risk/tracking/' . rawurlencode($portfolioId), $params);
    }

    /** Value at Risk */
    public function var_(string $portfolioId, array $params = []): mixed
    {
        return $this->client->get('/portfolio-risk/var/' . rawurlencode($portfolioId), $params);
    }
}
