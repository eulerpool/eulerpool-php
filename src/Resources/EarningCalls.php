<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class EarningCalls
{
    public function __construct(private HttpClient $client)
    {
    }

    /** List earning call transcripts by ticker */
    public function list_(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/earning-calls/list/' . rawurlencode($ticker), $params);
    }

    /** Get earning call transcript by ID */
    public function transcript(string $id, array $params = []): mixed
    {
        return $this->client->get('/earning-calls/transcript/' . rawurlencode($id), $params);
    }
}
