<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class FixedIncome
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Bond Analytics */
    public function analytics(mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/fixed-income/analytics', $body, $params);
    }

    /** Forward Curve */
    public function curveForward(array $params = []): mixed
    {
        return $this->client->get('/fixed-income/curve/forward', $params);
    }

    /** Spot Curve */
    public function curveSpot(array $params = []): mixed
    {
        return $this->client->get('/fixed-income/curve/spot', $params);
    }

    /** Implied Default Probabilities */
    public function defaultProbabilities(array $params = []): mixed
    {
        return $this->client->get('/fixed-income/default-probabilities', $params);
    }
}
