<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Sentiment
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Fund Ownership API */
    public function fundOwnership(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/sentiment/fund-ownership/' . rawurlencode($identifier), $params);
    }

    /** Insider Sentiment API */
    public function insiderSentiment(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/sentiment/insider-sentiment/' . rawurlencode($identifier), $params);
    }

    /** Institutional Ownership API */
    public function institutionalOwnership(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/sentiment/institutional-ownership/' . rawurlencode($identifier), $params);
    }

    /** News Sentiment API */
    public function newsSentiment(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/sentiment/news-sentiment/' . rawurlencode($identifier), $params);
    }

    /** Price Metrics API */
    public function priceMetrics(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/sentiment/price-metrics/' . rawurlencode($identifier), $params);
    }

    /** Sector Metrics API */
    public function sectorMetrics(array $params = []): mixed
    {
        return $this->client->get('/sentiment/sector-metrics', $params);
    }

    /** Reddit Social Sentiment API */
    public function social(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/sentiment/social/' . rawurlencode($ticker), $params);
    }

    /** Social Sentiment API */
    public function socialSentiment(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/sentiment/social-sentiment/' . rawurlencode($identifier), $params);
    }
}
