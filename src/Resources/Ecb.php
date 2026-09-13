<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Ecb
{
    public function __construct(private HttpClient $client)
    {
    }

    /** ECB exchange rate history */
    public function exchangeRates(?string $currency = null, array $params = []): mixed
    {
        if ($currency !== null) {
            return $this->client->get('/ecb/exchange-rates/' . rawurlencode($currency), $params);
        }
        return $this->client->get('/ecb/exchange-rates', $params);
    }

    /** ECB key interest rates */
    public function keyRates(array $params = []): mixed
    {
        return $this->client->get('/ecb/key-rates', $params);
    }

    /** ECB euro area yield curves */
    public function yieldCurves(array $params = []): mixed
    {
        return $this->client->get('/ecb/yield-curves', $params);
    }
}
