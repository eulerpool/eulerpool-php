<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Equity
{
    public function __construct(private HttpClient $client)
    {
    }

    /** AAQS Quality Score API */
    public function aaqs(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/aaqs/' . rawurlencode($identifier), $params);
    }

    /** Analyst Grades API */
    public function analystGrades(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/analyst-grades/' . rawurlencode($identifier), $params);
    }

    /** Balance Sheet API */
    public function balanceSheet(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/balancesheet/' . rawurlencode($identifier), $params);
    }

    /** Beneficial Ownership API */
    public function beneficialOwnership(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/beneficial-ownership/' . rawurlencode($identifier), $params);
    }

    /** Stock OHLCV Candles API */
    public function candles(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/candles/' . rawurlencode($identifier), $params);
    }

    /** Cash Flow Statement API */
    public function cashFlowStatement(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/cashflowstatement/' . rawurlencode($identifier), $params);
    }

    /** Quarterly Cash Flow Statement API */
    public function cashflowStatementQuarterly(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/cashflow-statement-quarterly/' . rawurlencode($identifier), $params);
    }

    /** Country Insider Trades API */
    public function countryInsiderTrades(string $country, array $params = []): mixed
    {
        return $this->client->get('/equity/country-insider-trades/' . rawurlencode($country), $params);
    }

    /** Data Coverage API */
    public function coverage(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/coverage/' . rawurlencode($identifier), $params);
    }

    /** Discover Stocks API */
    public function discover(array $params = []): mixed
    {
        return $this->client->get('/equity/discover', $params);
    }

    /** Dividend Quality API */
    public function dividendQuality(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/dividend-quality/' . rawurlencode($identifier), $params);
    }

    /** Dividend Safety Score API */
    public function dividendSafety(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/equity/dividend-safety/' . rawurlencode($ticker), $params);
    }

    /** Dividends API */
    public function dividends(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/dividends/' . rawurlencode($identifier), $params);
    }

    /** Dividends by Fiscal Year API */
    public function dividendsByFy(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/dividends-by-fy/' . rawurlencode($identifier), $params);
    }

    /** Employee Count History API */
    public function employees(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/employees/' . rawurlencode($identifier), $params);
    }

    /** ESG Rating API */
    public function esgRating(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/esg-rating/' . rawurlencode($identifier), $params);
    }

    /** Analyst Estimates API */
    public function estimates(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/estimates/' . rawurlencode($identifier), $params);
    }

    /** ETF Exposure */
    public function etfExposure(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/etf-exposure/' . rawurlencode($identifier), $params);
    }

    /** Company Executives API */
    public function executives(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/executives/' . rawurlencode($identifier), $params);
    }

    /** Analyst Forecast Detail */
    public function forecast(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/forecast/' . rawurlencode($identifier), $params);
    }

    /** Quarterly Fundamentals API */
    public function fundamentalsQuarterly(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/fundamentals-quarterly/' . rawurlencode($identifier), $params);
    }

    /** Analyst Grade News (Market-Wide) */
    public function gradeNews(array $params = []): mixed
    {
        return $this->client->get('/equity/grade-news', $params);
    }

    /** Growth Metrics API */
    public function growth(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/growth/' . rawurlencode($identifier), $params);
    }

    /** Income Statement API */
    public function incomeStatement(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/incomestatement/' . rawurlencode($identifier), $params);
    }

    /** Quarterly Income Statement API */
    public function incomeStatementQuarterly(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/income-statement-quarterly/' . rawurlencode($identifier), $params);
    }

    /** Insider Trades API */
    public function insiderTrades(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/insider-trades/' . rawurlencode($identifier), $params);
    }

    /** SEC Derivative Insider Trades API */
    public function insiderTradesDerivatives(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/insider-trades-derivatives/' . rawurlencode($identifier), $params);
    }

    /** EU Insider Trades API */
    public function insiderTradesEu(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/insider-trades-eu/' . rawurlencode($identifier), $params);
    }

    /** Company Key Figures */
    public function keyFigures(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/key-figures/' . rawurlencode($identifier), $params);
    }

    /** KPI Bundle API */
    public function kpi(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/kpi/' . rawurlencode($identifier), $params);
    }

    /** List All Stocks API */
    public function list_(array $params = []): mixed
    {
        return $this->client->get('/equity/list', $params);
    }

    /** Margin Data API */
    public function margins(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/margins/' . rawurlencode($identifier), $params);
    }

    /** Historical Market Cap API */
    public function marketCap(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/market-cap/' . rawurlencode($identifier), $params);
    }

    /** Market Cap History (Vendor) */
    public function marketCapHistory(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/market-cap-history/' . rawurlencode($identifier), $params);
    }

    /** Market-Wide Valuation Multiples */
    public function marketMultiples(string $type, array $params = []): mixed
    {
        return $this->client->get('/equity/market-multiples/' . rawurlencode($type), $params);
    }

    /** Financial Metrics & Ratios API */
    public function metrics(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/metrics/' . rawurlencode($identifier), $params);
    }

    /** Company Overview API */
    public function overview(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/overview/' . rawurlencode($identifier), $params);
    }

    /** Stock Ownership API */
    public function ownership(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/ownership/' . rawurlencode($identifier), $params);
    }

    /** Company Peers API */
    public function peers(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/peers/' . rawurlencode($identifier), $params);
    }

    /** Point-in-Time Estimates API */
    public function pitEstimates(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/equity/pit/estimates/' . rawurlencode($ticker), $params);
    }

    /** Point-in-Time Profile API */
    public function pitProfile(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/pit/profile/' . rawurlencode($identifier), $params);
    }

    /** Price Change Summary */
    public function priceChange(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/price-change/' . rawurlencode($identifier), $params);
    }

    /** Current Analyst Price Target Consensus */
    public function priceTarget(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/price-target/' . rawurlencode($identifier), $params);
    }

    /** Price Target Consensus API */
    public function priceTargetConsensus(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/price-target-consensus/' . rawurlencode($identifier), $params);
    }

    /** Price Target News */
    public function priceTargetNews(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/price-target-news/' . rawurlencode($identifier), $params);
    }

    /** Price Target News (Market-Wide) */
    public function priceTargetNewsLatest(array $params = []): mixed
    {
        return $this->client->get('/equity/price-target-news-latest', $params);
    }

    /** Profile API */
    public function profile(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/profile/' . rawurlencode($identifier), $params);
    }

    /** Quality Scores API */
    public function qualityScores(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/equity/quality-scores/' . rawurlencode($ticker), $params);
    }

    /** Quote API */
    public function quotes(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/quotes/' . rawurlencode($identifier), $params);
    }

    /** Revenue by Region API */
    public function regions(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/regions/' . rawurlencode($identifier), $params);
    }

    /** Relative Price Move */
    public function relativeMove(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/relative-move/' . rawurlencode($identifier), $params);
    }

    /** Stock Returns API */
    public function returns(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/returns/' . rawurlencode($identifier), $params);
    }

    /** Stock Search API */
    public function search(array $params = []): mixed
    {
        return $this->client->get('/equity/search', $params);
    }

    /** SEC Form 4 Insider Trades API */
    public function secForm4(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/sec-form4/' . rawurlencode($identifier), $params);
    }

    /** SEC Fail-to-Deliver API */
    public function secFtd(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/equity/sec-ftd/' . rawurlencode($ticker), $params);
    }

    /** Business Segments API */
    public function segments(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/segments/' . rawurlencode($identifier), $params);
    }

    /** Revenue Segments History API */
    public function segmentsHistory(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/segments-history/' . rawurlencode($identifier), $params);
    }

    /** Shares Float API */
    public function sharesFloat(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/shares-float/' . rawurlencode($identifier), $params);
    }

    /** Historical Shares Outstanding API */
    public function sharesOutstanding(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/shares-outstanding/' . rawurlencode($identifier), $params);
    }

    /** Short Interest Positions API */
    public function shortInterestPositions(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/short-interest-positions/' . rawurlencode($identifier), $params);
    }

    /** Short Volume API */
    public function shortVolume(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/short-volume/' . rawurlencode($identifier), $params);
    }

    /** Stock Splits API */
    public function splits(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/splits/' . rawurlencode($identifier), $params);
    }

    /** Supply Chain API */
    public function supplyChain(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/supply-chain/' . rawurlencode($identifier), $params);
    }

    /** SWOT Analysis API */
    public function swot(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/swot/' . rawurlencode($identifier), $params);
    }

    /** Analyst Upgrade/Downgrade History API */
    public function upgrades(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/upgrades/' . rawurlencode($identifier), $params);
    }

    /** Valuation History API */
    public function valuationHistory(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/valuation-history/' . rawurlencode($identifier), $params);
    }

    /** Vendor Analyst Ratings */
    public function vendorRatings(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/equity/vendor-ratings/' . rawurlencode($identifier), $params);
    }
}
