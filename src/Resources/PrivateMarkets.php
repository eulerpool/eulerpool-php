<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class PrivateMarkets
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Private Companies */
    public function companies(array $params = []): mixed
    {
        return $this->client->get('/private-markets/companies', $params);
    }

    /** Funding Rounds */
    public function funding(string $company, array $params = []): mixed
    {
        return $this->client->get('/private-markets/funding/' . rawurlencode($company), $params);
    }
}
