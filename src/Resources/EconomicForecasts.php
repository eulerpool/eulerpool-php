<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class EconomicForecasts
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Country Indicator Forecast */
    public function get(string $country, ?string $indicator = null, array $params = []): mixed
    {
        if ($indicator !== null) {
            return $this->client->get('/economic-forecasts/' . rawurlencode($country) . '/' . rawurlencode($indicator), $params);
        }
        return $this->client->get('/economic-forecasts/' . rawurlencode($country), $params);
    }

    /** Forecast Indicators */
    public function indicators(array $params = []): mixed
    {
        return $this->client->get('/economic-forecasts/indicators', $params);
    }
}
