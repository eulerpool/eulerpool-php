<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Market
{
    public function __construct(private HttpClient $client)
    {
    }

    /** 52-Week Analytics */
    public function analytics52Week(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/market/analytics/52week/' . rawurlencode($ticker), $params);
    }

    /** Stock Correlation */
    public function analyticsCorrelation(array $params = []): mixed
    {
        return $this->client->get('/market/analytics/correlation', $params);
    }

    /** Currency-Adjusted Returns */
    public function analyticsFxReturns(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/market/analytics/fx-returns/' . rawurlencode($identifier), $params);
    }

    /** Risk & Return Analytics */
    public function analyticsRisk(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/market/analytics/risk/' . rawurlencode($identifier), $params);
    }

    /** Market Breadth */
    public function breadth(array $params = []): mixed
    {
        return $this->client->get('/market/breadth', $params);
    }

    /** CBOE Indices */
    public function cboeIndices(array $params = []): mixed
    {
        return $this->client->get('/market/cboe/indices', $params);
    }

    /** Dark Pool Volume */
    public function darkPool(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/market/dark-pool/' . rawurlencode($ticker), $params);
    }

    /** ETF Fund Flows */
    public function etfFlows(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/market/etf-flows/' . rawurlencode($ticker), $params);
    }

    /** Exchanges */
    public function exchanges(array $params = []): mixed
    {
        return $this->client->get('/market/exchanges', $params);
    }

    /** FX Rate Series */
    public function fx(string $from, string $to, array $params = []): mixed
    {
        return $this->client->get('/market/fx/' . rawurlencode($from) . '/' . rawurlencode($to), $params);
    }

    /** Holidays by Exchange */
    public function holidays(?string $exchange = null, array $params = []): mixed
    {
        if ($exchange !== null) {
            return $this->client->get('/market/holidays/' . rawurlencode($exchange), $params);
        }
        return $this->client->get('/market/holidays', $params);
    }

    /** Market Indicators */
    public function indicators(array $params = []): mixed
    {
        return $this->client->get('/market/indicators', $params);
    }

    /** Level 2 Order Book */
    public function l2(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/market/l2/' . rawurlencode($ticker), $params);
    }

    /** Last Quote */
    public function lastQuote(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/market/last-quote/' . rawurlencode($ticker), $params);
    }

    /** Last Trade */
    public function lastTrade(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/market/last-trade/' . rawurlencode($ticker), $params);
    }

    /** Market Status */
    public function marketStatus(array $params = []): mixed
    {
        return $this->client->get('/market/market-status', $params);
    }

    /** Most Shorted Stocks */
    public function mostShorted(array $params = []): mixed
    {
        return $this->client->get('/market/most-shorted', $params);
    }

    /** Options Chain */
    public function options(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/market/options/' . rawurlencode($ticker), $params);
    }

    /** Options Flow by Ticker */
    public function optionsFlow(?string $ticker = null, array $params = []): mixed
    {
        if ($ticker !== null) {
            return $this->client->get('/market/options-flow/' . rawurlencode($ticker), $params);
        }
        return $this->client->get('/market/options-flow', $params);
    }

    /** Bulk Quotes */
    public function quotesBulk(mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/market/quotes/bulk', $body, $params);
    }

    /** Multi-Exchange Quotes */
    public function quotesExchanges(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/market/quotes/exchanges/' . rawurlencode($identifier), $params);
    }

    /** Intraday Quotes */
    public function quotesIntraday(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/market/quotes/intraday/' . rawurlencode($identifier), $params);
    }

    /** Latest Quotes */
    public function quotesLatest(array $params = []): mixed
    {
        return $this->client->get('/market/quotes/latest', $params);
    }

    /** Precomputed Risk Metrics */
    public function riskMetrics(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/market/risk-metrics/' . rawurlencode($ticker), $params);
    }

    /** Sector Performance */
    public function sectorPerformance(array $params = []): mixed
    {
        return $this->client->get('/market/sector-performance', $params);
    }

    /** Top Gainers & Losers */
    public function topMovers(array $params = []): mixed
    {
        return $this->client->get('/market/top-movers', $params);
    }

    /** Unusual Price Moves */
    public function unusualMove(array $params = []): mixed
    {
        return $this->client->get('/market/unusual-move', $params);
    }

    /** VIX Term Structure */
    public function vixTermStructure(array $params = []): mixed
    {
        return $this->client->get('/market/vix/term-structure', $params);
    }
}
