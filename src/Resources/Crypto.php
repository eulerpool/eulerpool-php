<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Crypto
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Crypto List (Paginated) API */
    public function list_(string $start, string $end, array $params = []): mixed
    {
        return $this->client->get('/crypto/list/' . rawurlencode($start) . '/' . rawurlencode($end), $params);
    }

    /** Crypto Profile API */
    public function profile(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/crypto/profile/' . rawurlencode($symbol), $params);
    }

    /** Crypto Quotes API */
    public function quotes(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/crypto/quotes/' . rawurlencode($identifier), $params);
    }
}
