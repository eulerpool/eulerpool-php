<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Government
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Government Contracts API */
    public function contracts(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/government/contracts/' . rawurlencode($ticker), $params);
    }

    /** Government Contract Statistics API */
    public function stats(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/government/stats/' . rawurlencode($ticker), $params);
    }

    /** Treasury Auction Results API */
    public function treasuryAuctions(array $params = []): mixed
    {
        return $this->client->get('/government/treasury/auctions', $params);
    }

    /** US National Debt API */
    public function treasuryDebt(array $params = []): mixed
    {
        return $this->client->get('/government/treasury/debt', $params);
    }

    /** Daily Treasury Yield Curve API */
    public function treasuryYields(array $params = []): mixed
    {
        return $this->client->get('/government/treasury/yields', $params);
    }
}
