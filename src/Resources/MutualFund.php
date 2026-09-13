<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class MutualFund
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Mutual Fund Countries */
    public function countries(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/mutual-fund/countries/' . rawurlencode($symbol), $params);
    }

    /** Fund Disclosure (Quarterly) */
    public function disclosure(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/mutual-fund/disclosure/' . rawurlencode($symbol), $params);
    }

    /** Mutual Fund Holdings */
    public function holdings(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/mutual-fund/holdings/' . rawurlencode($symbol), $params);
    }

    /** Mutual Fund Profile */
    public function profile(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/mutual-fund/profile/' . rawurlencode($identifier), $params);
    }

    /** Mutual Fund Sectors */
    public function sectors(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/mutual-fund/sectors/' . rawurlencode($symbol), $params);
    }
}
