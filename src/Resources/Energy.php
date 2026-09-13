<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Energy
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Coal Quarterly */
    public function coalQuarterly(array $params = []): mixed
    {
        return $this->client->get('/energy/coal/quarterly', $params);
    }

    /** Electricity Monthly */
    public function electricityMonthly(array $params = []): mixed
    {
        return $this->client->get('/energy/electricity/monthly', $params);
    }

    /** Latest Energy Data */
    public function energyLatest(array $params = []): mixed
    {
        return $this->client->get('/energy/energy/latest', $params);
    }

    /** JODI Oil & Gas Flows */
    public function jodi(array $params = []): mixed
    {
        return $this->client->get('/energy/jodi', $params);
    }

    /** Natural Gas Weekly */
    public function naturalGasWeekly(array $params = []): mixed
    {
        return $this->client->get('/energy/natural-gas/weekly', $params);
    }

    /** Petroleum Weekly */
    public function petroleumWeekly(array $params = []): mixed
    {
        return $this->client->get('/energy/petroleum/weekly', $params);
    }

    /** Pipeline Details */
    public function pipelines(?string $id = null, array $params = []): mixed
    {
        if ($id !== null) {
            return $this->client->get('/energy/pipelines/' . rawurlencode($id), $params);
        }
        return $this->client->get('/energy/pipelines/', $params);
    }

    /** Pipeline Flows */
    public function pipelinesFlows(string $id, array $params = []): mixed
    {
        return $this->client->get('/energy/pipelines/' . rawurlencode($id) . '/flows', $params);
    }

    /** Latest Pipeline Flows */
    public function pipelinesFlowsLatest(array $params = []): mixed
    {
        return $this->client->get('/energy/pipelines/flows/latest', $params);
    }

    /** Storage Facilities */
    public function storageFacilities(array $params = []): mixed
    {
        return $this->client->get('/energy/storage/facilities', $params);
    }

    /** Facility Storage Levels */
    public function storageFacilitiesLevels(string $id, array $params = []): mixed
    {
        return $this->client->get('/energy/storage/facilities/' . rawurlencode($id) . '/levels', $params);
    }

    /** Latest Storage Levels */
    public function storageLatest(array $params = []): mixed
    {
        return $this->client->get('/energy/storage/latest', $params);
    }

    /** Storage Summary */
    public function storageSummary(array $params = []): mixed
    {
        return $this->client->get('/energy/storage/summary', $params);
    }
}
