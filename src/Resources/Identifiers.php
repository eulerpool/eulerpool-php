<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Identifiers
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Eulerpool ID Changes */
    public function changes(array $params = []): mixed
    {
        return $this->client->get('/identifiers/changes', $params);
    }

    /** Corporate Event IDs */
    public function events(array $params = []): mixed
    {
        return $this->client->get('/identifiers/events', $params);
    }

    /** Eulerpool ID Files */
    public function files(array $params = []): mixed
    {
        return $this->client->get('/identifiers/files', $params);
    }

    /** Eulerpool ID */
    public function get(string $id, array $params = []): mixed
    {
        return $this->client->get('/identifiers/' . rawurlencode($id), $params);
    }

    /** Eulerpool ID History */
    public function history(string $id, array $params = []): mixed
    {
        return $this->client->get('/identifiers/' . rawurlencode($id) . '/history', $params);
    }

    /** Look Up Eulerpool IDs. Up to 100 codes of any kind. */
    public function lookup(string|array $ids, array $params = []): mixed
    {
        return $this->client->get('/identifiers', ['ids' => implode(',', (array) $ids)] + $params);
    }

    /** Metric IDs */
    public function metrics(array $params = []): mixed
    {
        return $this->client->get('/identifiers/metrics', $params);
    }
}
