<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Research
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Company News */
    public function news(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/research/news/' . rawurlencode($ticker), $params);
    }

    /** Press Releases */
    public function pressReleases(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/research/press-releases/' . rawurlencode($ticker), $params);
    }

    /** Analyst Recommendations */
    public function recommendations(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/research/recommendations/' . rawurlencode($ticker), $params);
    }
}
