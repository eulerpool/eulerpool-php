<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class InterestRates
{
    public function __construct(private HttpClient $client)
    {
    }

    /** FRED interest rate history */
    public function rates(?string $seriesId = null, array $params = []): mixed
    {
        if ($seriesId !== null) {
            return $this->client->get('/interest-rates/rates/' . rawurlencode($seriesId), $params);
        }
        return $this->client->get('/interest-rates/rates', $params);
    }

    /** US Treasury spreads (latest) */
    public function spreads(array $params = []): mixed
    {
        return $this->client->get('/interest-rates/spreads', $params);
    }

    /** US Treasury yield curve (latest) */
    public function yieldCurve(array $params = []): mixed
    {
        return $this->client->get('/interest-rates/yield-curve', $params);
    }
}
