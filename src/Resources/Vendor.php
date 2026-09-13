<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Vendor
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Vendor Warehouse Catalog */
    public function catalog(array $params = []): mixed
    {
        return $this->client->get('/vendor/catalog', $params);
    }

    /** Vendor Keyed Snapshot */
    public function get(string $vendor, string $dataset, ?string $key = null, array $params = []): mixed
    {
        if ($key !== null) {
            return $this->client->get('/vendor/' . rawurlencode($vendor) . '/' . rawurlencode($dataset) . '/' . rawurlencode($key), $params);
        }
        return $this->client->get('/vendor/' . rawurlencode($vendor) . '/' . rawurlencode($dataset), $params);
    }
}
