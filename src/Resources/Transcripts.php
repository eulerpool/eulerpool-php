<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Transcripts
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Full Transcript */
    public function calls(string $identifier, ?string $callId = null, array $params = []): mixed
    {
        if ($callId !== null) {
            return $this->client->get('/transcripts/calls/' . rawurlencode($identifier) . '/' . rawurlencode($callId), $params);
        }
        return $this->client->get('/transcripts/calls/' . rawurlencode($identifier), $params);
    }

    /** Transcript NLP Analysis */
    public function callsNlp(string $identifier, string $callId, array $params = []): mixed
    {
        return $this->client->get('/transcripts/calls/' . rawurlencode($identifier) . '/' . rawurlencode($callId) . '/nlp', $params);
    }

    /** Search Transcripts */
    public function search(array $params = []): mixed
    {
        return $this->client->get('/transcripts/search', $params);
    }

    /** Sentiment Trend */
    public function sentimentTrend(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/transcripts/sentiment-trend/' . rawurlencode($identifier), $params);
    }
}
