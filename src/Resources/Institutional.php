<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Institutional
{
    public function __construct(private HttpClient $client)
    {
    }

    /** SEC 13F Holdings by Filer */
    public function form13F(string $cik, array $params = []): mixed
    {
        return $this->client->get('/institutional/13f/' . rawurlencode($cik), $params);
    }

    /** Top 13F Filers */
    public function form13FFilers(array $params = []): mixed
    {
        return $this->client->get('/institutional/13f-filers', $params);
    }

    /** SEC 13F Institutional Holders of a Stock */
    public function form13FHolders(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/institutional/13f-holders/' . rawurlencode($ticker), $params);
    }

    /** Fund Institutional Holders of a Stock */
    public function fundHolders(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/institutional/fund-holders/' . rawurlencode($ticker), $params);
    }

    /** Fund Institutional Holdings by Filer */
    public function fundHoldings(string $cik, array $params = []): mixed
    {
        return $this->client->get('/institutional/fund-holdings/' . rawurlencode($cik), $params);
    }

    /** Institutional 13-F Portfolio API */
    public function portfolio(string $cik, array $params = []): mixed
    {
        return $this->client->get('/institutional/portfolio/' . rawurlencode($cik), $params);
    }

    /** Institutional Investor Profile API */
    public function profile(string $cik, array $params = []): mixed
    {
        return $this->client->get('/institutional/profile/' . rawurlencode($cik), $params);
    }

    /** Top Institutional Holders */
    public function topHolders(array $params = []): mixed
    {
        return $this->client->get('/institutional/top-holders', $params);
    }
}
