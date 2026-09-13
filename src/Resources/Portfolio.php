<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Portfolio
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Delete portfolio */
    public function deletePortfolios(string $id, array $params = []): mixed
    {
        return $this->client->delete('/portfolio/portfolios/' . rawurlencode($id), $params);
    }

    /** List portfolios */
    public function portfolios(array $params = []): mixed
    {
        return $this->client->get('/portfolio/portfolios', $params);
    }

    /** Portfolio alerts */
    public function portfoliosAlerts(string $id, array $params = []): mixed
    {
        return $this->client->get('/portfolio/portfolios/' . rawurlencode($id) . '/alerts', $params);
    }

    /** Create alert */
    public function portfoliosAlertsId(string $id, mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/portfolio/portfolios/' . rawurlencode($id) . '/alerts', $body, $params);
    }

    /** Create portfolio */
    public function portfoliosAlt(mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/portfolio/portfolios', $body, $params);
    }

    /** Portfolio analytics */
    public function portfoliosAnalytics(string $id, array $params = []): mixed
    {
        return $this->client->get('/portfolio/portfolios/' . rawurlencode($id) . '/analytics', $params);
    }

    /** Portfolio positions */
    public function portfoliosPositions(string $id, array $params = []): mixed
    {
        return $this->client->get('/portfolio/portfolios/' . rawurlencode($id) . '/positions', $params);
    }

    /** Add transaction */
    public function portfoliosTransactions(string $id, mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/portfolio/portfolios/' . rawurlencode($id) . '/transactions', $body, $params);
    }

    /** Portfolio daily valuations */
    public function portfoliosValuations(string $id, array $params = []): mixed
    {
        return $this->client->get('/portfolio/portfolios/' . rawurlencode($id) . '/valuations', $params);
    }
}
