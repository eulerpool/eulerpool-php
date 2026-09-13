<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Singapore
{
    public function __construct(private HttpClient $client)
    {
    }

    /** ACRA Financials by UEN */
    public function acra(?string $uen = null, array $params = []): mixed
    {
        if ($uen !== null) {
            return $this->client->get('/singapore/acra/' . rawurlencode($uen), $params);
        }
        return $this->client->get('/singapore/acra', $params);
    }

    /** SGX Announcements API */
    public function announcements(array $params = []): mixed
    {
        return $this->client->get('/singapore/announcements', $params);
    }

    /** SGX Corporate Actions API */
    public function corporateActions(array $params = []): mixed
    {
        return $this->client->get('/singapore/corporate-actions', $params);
    }

    /** Singapore Economic Statistics API */
    public function economicStats(array $params = []): mixed
    {
        return $this->client->get('/singapore/economic-stats', $params);
    }

    /** Singapore Economic Stats Series List */
    public function economicStatsSeries(array $params = []): mixed
    {
        return $this->client->get('/singapore/economic-stats/series', $params);
    }

    /** SGX Insider Trades API */
    public function insiderTrades(array $params = []): mixed
    {
        return $this->client->get('/singapore/insider-trades', $params);
    }

    /** MAS Exchange Rates API */
    public function masExchangeRates(array $params = []): mixed
    {
        return $this->client->get('/singapore/mas/exchange-rates', $params);
    }

    /** MAS Interest Rates API */
    public function masInterestRates(array $params = []): mixed
    {
        return $this->client->get('/singapore/mas/interest-rates', $params);
    }

    /** MAS Money Supply API */
    public function masMoneySupply(array $params = []): mixed
    {
        return $this->client->get('/singapore/mas/money-supply', $params);
    }

    /** S-REIT Metrics API */
    public function reits(array $params = []): mixed
    {
        return $this->client->get('/singapore/reits', $params);
    }

    /** S-REIT List API */
    public function reitsList(array $params = []): mixed
    {
        return $this->client->get('/singapore/reits/list', $params);
    }
}
