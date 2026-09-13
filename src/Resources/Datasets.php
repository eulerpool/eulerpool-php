<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Datasets
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Dataset Catalog */
    public function catalog(array $params = []): mixed
    {
        return $this->client->get('/datasets/catalog', $params);
    }

    /** Discounted Cash Flow Valuation */
    public function dcf(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/datasets/dcf/' . rawurlencode($identifier), $params);
    }

    /** End-of-Day Quote */
    public function eod(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/datasets/eod/' . rawurlencode($identifier), $params);
    }

    /** Biggest Gainers */
    public function gainers(array $params = []): mixed
    {
        return $this->client->get('/datasets/gainers', $params);
    }

    /** Company Dataset */
    public function get(string $dataset, ?string $identifier = null, array $params = []): mixed
    {
        if ($identifier !== null) {
            return $this->client->get('/datasets/' . rawurlencode($dataset) . '/' . rawurlencode($identifier), $params);
        }
        return $this->client->get('/datasets/' . rawurlencode($dataset), $params);
    }

    /** Industry PE Snapshots */
    public function industryPe(array $params = []): mixed
    {
        return $this->client->get('/datasets/industry-pe', $params);
    }

    /** Key Metrics (TTM) */
    public function keyMetrics(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/datasets/key-metrics/' . rawurlencode($identifier), $params);
    }

    /** Biggest Losers */
    public function losers(array $params = []): mixed
    {
        return $this->client->get('/datasets/losers', $params);
    }

    /** Most Active Stocks */
    public function mostActive(array $params = []): mixed
    {
        return $this->client->get('/datasets/most-active', $params);
    }

    /** Market News Feed */
    public function news(array $params = []): mixed
    {
        return $this->client->get('/datasets/news', $params);
    }

    /** Company Rating */
    public function rating(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/datasets/rating/' . rawurlencode($identifier), $params);
    }

    /** Financial Ratios (TTM) */
    public function ratios(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/datasets/ratios/' . rawurlencode($identifier), $params);
    }

    /** Financial Scores */
    public function scores(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/datasets/scores/' . rawurlencode($identifier), $params);
    }

    /** Sector PE Snapshots */
    public function sectorPe(array $params = []): mixed
    {
        return $this->client->get('/datasets/sector-pe', $params);
    }
}
