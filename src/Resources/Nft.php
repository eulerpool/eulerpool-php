<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Nft
{
    public function __construct(private HttpClient $client)
    {
    }

    /** NFT Collections List API */
    public function list_(array $params = []): mixed
    {
        return $this->client->get('/nft/list', $params);
    }

    /** NFT Collection Price History */
    public function marketChart(string $id, array $params = []): mixed
    {
        return $this->client->get('/nft/market-chart/' . rawurlencode($id), $params);
    }

    /** NFT Markets Ranking */
    public function markets(array $params = []): mixed
    {
        return $this->client->get('/nft/markets', $params);
    }

    /** NFT Collection Profile API */
    public function profile(string $id, array $params = []): mixed
    {
        return $this->client->get('/nft/profile/' . rawurlencode($id), $params);
    }

    /** NFT Collection Search API */
    public function search(string $query, array $params = []): mixed
    {
        return $this->client->get('/nft/search/' . rawurlencode($query), $params);
    }
}
