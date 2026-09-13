<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Commodity
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Crack Spreads API */
    public function crackSpreads(array $params = []): mixed
    {
        return $this->client->get('/commodity/crack-spreads', $params);
    }

    /** Futures Term Structure API */
    public function futuresCurve(string $product, array $params = []): mixed
    {
        return $this->client->get('/commodity/futures-curve/' . rawurlencode($product), $params);
    }

    /** Futures Curve History API */
    public function futuresCurveHistory(string $product, array $params = []): mixed
    {
        return $this->client->get('/commodity/futures-curve/' . rawurlencode($product) . '/history', $params);
    }

    /** Futures Settlements API */
    public function futuresSettlements(array $params = []): mixed
    {
        return $this->client->get('/commodity/futures-settlements', $params);
    }

    /** Commodities List API */
    public function list_(array $params = []): mixed
    {
        return $this->client->get('/commodity/list', $params);
    }

    /** Commodity Prices API */
    public function prices(?string $symbol = null, array $params = []): mixed
    {
        if ($symbol !== null) {
            return $this->client->get('/commodity/prices/' . rawurlencode($symbol), $params);
        }
        return $this->client->get('/commodity/prices', $params);
    }

    /** Commodity Profile API */
    public function profile(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/commodity/profile/' . rawurlencode($ticker), $params);
    }

    /** Commodity Quotes API */
    public function quotes(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/commodity/quotes/' . rawurlencode($ticker), $params);
    }
}
