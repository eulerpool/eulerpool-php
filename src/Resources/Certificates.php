<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Certificates
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Certificate List API */
    public function list_(array $params = []): mixed
    {
        return $this->client->get('/certificates/list', $params);
    }

    /** Certificate Profile API */
    public function profile(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/certificates/profile/' . rawurlencode($identifier), $params);
    }

    /** Certificate Quotes API */
    public function quotes(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/certificates/quotes/' . rawurlencode($identifier), $params);
    }
}
