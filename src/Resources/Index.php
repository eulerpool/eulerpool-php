<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Index
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Custom Basket Builder */
    public function basket(mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/index/basket', $body, $params);
    }

    /** Index Constituents */
    public function constituents(string $id, array $params = []): mixed
    {
        return $this->client->get('/index/constituents/' . rawurlencode($id), $params);
    }
}
