<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Etf
{
    public function __construct(private HttpClient $client)
    {
    }

    /** ETF Countries API */
    public function countries(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/etf/countries/' . rawurlencode($identifier), $params);
    }

    /** ETF Description API */
    public function description(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/etf/description/' . rawurlencode($identifier), $params);
    }

    /** ETF Flows API */
    public function flows(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/etf/flows/' . rawurlencode($ticker), $params);
    }

    /** ETF Holdings API */
    public function holdings(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/etf/holdings/' . rawurlencode($identifier), $params);
    }

    /** ETF List API */
    public function list_(string $start, string $end, array $params = []): mixed
    {
        return $this->client->get('/etf/list/' . rawurlencode($start) . '/' . rawurlencode($end), $params);
    }

    /** ETF Profile API */
    public function profile(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/etf/profile/' . rawurlencode($identifier), $params);
    }

    /** ETF Quotes API */
    public function quotes(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/etf/quotes/' . rawurlencode($identifier), $params);
    }

    /** ETF Sectors API */
    public function sectors(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/etf/sectors/' . rawurlencode($identifier), $params);
    }
}
