<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Dex
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Onchain Token Categories */
    public function categories(array $params = []): mixed
    {
        return $this->client->get('/dex/categories', $params);
    }

    /** DEXes on a Network */
    public function dexes(string $network, array $params = []): mixed
    {
        return $this->client->get('/dex/dexes/' . rawurlencode($network), $params);
    }

    /** Onchain DEX Networks */
    public function networks(array $params = []): mixed
    {
        return $this->client->get('/dex/networks', $params);
    }

    /** Newly Created DEX Pools */
    public function newPools(array $params = []): mixed
    {
        return $this->client->get('/dex/new-pools', $params);
    }

    /** DEX Pool OHLCV */
    public function poolOhlcv(string $network, string $address, array $params = []): mixed
    {
        return $this->client->get('/dex/pool-ohlcv/' . rawurlencode($network) . '/' . rawurlencode($address), $params);
    }

    /** Top DEX Pools by Network */
    public function pools(string $network, array $params = []): mixed
    {
        return $this->client->get('/dex/pools/' . rawurlencode($network), $params);
    }

    /** Trending DEX Pools */
    public function trendingPools(array $params = []): mixed
    {
        return $this->client->get('/dex/trending-pools', $params);
    }
}
