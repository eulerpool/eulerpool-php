<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Shipping
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Cargo Movements */
    public function cargoes(array $params = []): mixed
    {
        return $this->client->get('/shipping/cargoes', $params);
    }

    /** Ports */
    public function ports(array $params = []): mixed
    {
        return $this->client->get('/shipping/ports', $params);
    }

    /** Port Activity */
    public function portsActivity(string $id, array $params = []): mixed
    {
        return $this->client->get('/shipping/ports/' . rawurlencode($id) . '/activity', $params);
    }

    /** Current Positions */
    public function positions(array $params = []): mixed
    {
        return $this->client->get('/shipping/positions', $params);
    }

    /** Vessel Details */
    public function vessels(?string $imo = null, array $params = []): mixed
    {
        if ($imo !== null) {
            return $this->client->get('/shipping/vessels/' . rawurlencode($imo), $params);
        }
        return $this->client->get('/shipping/vessels', $params);
    }

    /** Vessel Track */
    public function vesselsTrack(string $imo, array $params = []): mixed
    {
        return $this->client->get('/shipping/vessels/' . rawurlencode($imo) . '/track', $params);
    }

    /** Active Voyages */
    public function voyages(array $params = []): mixed
    {
        return $this->client->get('/shipping/voyages', $params);
    }
}
