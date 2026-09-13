<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Analytics
{
    public function __construct(private HttpClient $client)
    {
    }

    /** CFTC TFF Report */
    public function cftcTff(?string $marketCode = null, array $params = []): mixed
    {
        if ($marketCode !== null) {
            return $this->client->get('/analytics/cftc/tff/' . rawurlencode($marketCode), $params);
        }
        return $this->client->get('/analytics/cftc/tff', $params);
    }

    /** Corporate Events */
    public function corporateEvents(?string $ticker = null, array $params = []): mixed
    {
        if ($ticker !== null) {
            return $this->client->get('/analytics/corporate-events/' . rawurlencode($ticker), $params);
        }
        return $this->client->get('/analytics/corporate-events', $params);
    }

    /** Earnings Calendar */
    public function earningsCalendar(array $params = []): mixed
    {
        return $this->client->get('/analytics/earnings-calendar', $params);
    }

    /** Fama-French Factors */
    public function famaFrench(array $params = []): mixed
    {
        return $this->client->get('/analytics/fama-french', $params);
    }

    /** Options Volume */
    public function optionsVolume(array $params = []): mixed
    {
        return $this->client->get('/analytics/options-volume', $params);
    }
}
