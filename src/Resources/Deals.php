<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Deals
{
    public function __construct(private HttpClient $client)
    {
    }

    /** M&A Deals by Ticker */
    public function ma(?string $ticker = null, array $params = []): mixed
    {
        if ($ticker !== null) {
            return $this->client->get('/deals/ma/' . rawurlencode($ticker), $params);
        }
        return $this->client->get('/deals/ma', $params);
    }

    /** M&A Monthly Activity */
    public function maStatsMonthly(array $params = []): mixed
    {
        return $this->client->get('/deals/ma/stats/monthly', $params);
    }
}
