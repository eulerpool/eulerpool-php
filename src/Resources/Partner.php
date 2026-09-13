<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Partner
{
    public function __construct(private HttpClient $client)
    {
    }

    /** AlleAktien Fundamentals */
    public function alleaktienFundamentals(array $params = []): mixed
    {
        return $this->client->get('/partner/alleaktien/fundamentals', $params);
    }
}
