<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Funds
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Form D Filings by CIK */
    public function formD(?string $cik = null, array $params = []): mixed
    {
        if ($cik !== null) {
            return $this->client->get('/funds/form-d/' . rawurlencode($cik), $params);
        }
        return $this->client->get('/funds/form-d', $params);
    }

    /** N-PORT Holdings by CIK */
    public function nport(?string $cik = null, array $params = []): mixed
    {
        if ($cik !== null) {
            return $this->client->get('/funds/nport/' . rawurlencode($cik), $params);
        }
        return $this->client->get('/funds/nport', $params);
    }
}
