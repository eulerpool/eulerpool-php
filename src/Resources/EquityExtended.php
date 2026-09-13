<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class EquityExtended
{
    public function __construct(private HttpClient $client)
    {
    }

    /** AAQS (Quality Score) API */
    public function aaqs(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/aaqs/' . rawurlencode($identifier), $params);
    }

    /** Aggregate Technical Signals API */
    public function aggregateSignals(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/aggregate-signals/' . rawurlencode($identifier), $params);
    }

    /** Basic Financials (Key Ratios) API */
    public function basicFinancials(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/basic-financials/' . rawurlencode($identifier), $params);
    }

    /** Corporate Events (8-K) API */
    public function corporateEvents(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/corporate-events/' . rawurlencode($ticker), $params);
    }

    /** Earnings Calendar API */
    public function earningsCalendar(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/earnings-calendar/' . rawurlencode($identifier), $params);
    }

    /** EBITDA Estimates API */
    public function ebitdaEstimates(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/ebitda-estimates/' . rawurlencode($identifier), $params);
    }

    /** As-Reported Financials API */
    public function financialsReported(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/financials-reported/' . rawurlencode($identifier), $params);
    }

    /** Index Historical Constituents API */
    public function indexHistory(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/index-history/' . rawurlencode($symbol), $params);
    }

    /** ISIN Change History API */
    public function isinChanges(array $params = []): mixed
    {
        return $this->client->get('/equity-extended/isin-changes', $params);
    }

    /** Market News API */
    public function marketNews(array $params = []): mixed
    {
        return $this->client->get('/equity-extended/market-news', $params);
    }

    /** Options Chain API */
    public function optionsChain(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/options-chain/' . rawurlencode($identifier), $params);
    }

    /** Company Peers API */
    public function peers(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/peers/' . rawurlencode($identifier), $params);
    }

    /** Price Target History API */
    public function priceTargetHistory(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/price-target-history/' . rawurlencode($identifier), $params);
    }

    /** SEC Company Info API */
    public function secCompany(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/sec-company/' . rawurlencode($ticker), $params);
    }

    /** SEC Filings API */
    public function secFilings(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/sec-filings/' . rawurlencode($identifier), $params);
    }

    /** Short Interest API */
    public function shortInterest(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/short-interest/' . rawurlencode($identifier), $params);
    }

    /** Short Volume API */
    public function shortVolume(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/short-volume/' . rawurlencode($identifier), $params);
    }

    /** Supply Chain Relationships API */
    public function supplyChain(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/supply-chain/' . rawurlencode($ticker), $params);
    }

    /** Symbol Change History API */
    public function symbolChanges(array $params = []): mixed
    {
        return $this->client->get('/equity-extended/symbol-changes', $params);
    }

    /** Technical Indicators Time Series API */
    public function techIndicators(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/tech-indicators/' . rawurlencode($identifier), $params);
    }

    /** Technical Signals API */
    public function technicalSignals(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/technical-signals/' . rawurlencode($identifier), $params);
    }

    /** XBRL Fact Time Series API */
    public function xbrlFact(string $ticker, string $tag, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/xbrl/fact/' . rawurlencode($ticker) . '/' . rawurlencode($tag), $params);
    }

    /** SEC XBRL Facts API */
    public function xbrlFacts(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/equity-extended/xbrl/facts/' . rawurlencode($ticker), $params);
    }
}
