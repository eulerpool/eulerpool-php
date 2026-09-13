<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class News
{
    public function __construct(private HttpClient $client)
    {
    }

    /** News Feed RSS XML */
    public function feed(array $params = []): mixed
    {
        return $this->client->get('/news/feed.xml', $params);
    }
}
