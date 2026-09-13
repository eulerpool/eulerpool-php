<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class IceSwap
{
    public function __construct(private HttpClient $client)
    {
    }

    /** ICE-SWAP data api */
    public function data(string $code, array $params = []): mixed
    {
        return $this->client->get('/ice-swap/' . rawurlencode($code), $params);
    }
}
