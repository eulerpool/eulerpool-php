<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Alternative
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Congress Trading API */
    public function congressTrading(array $params = []): mixed
    {
        return $this->client->get('/alternative/congress-trading', $params);
    }

    /** Commitments of Traders (COT) API */
    public function cot(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/alternative/cot/' . rawurlencode($symbol), $params);
    }

    /** Get External Dataset */
    public function datasets(?string $datasetId = null, array $params = []): mixed
    {
        if ($datasetId !== null) {
            return $this->client->get('/alternative/datasets/' . rawurlencode($datasetId), $params);
        }
        return $this->client->get('/alternative/datasets', $params);
    }

    /** Fear & Greed Index API */
    public function fearAndGreed(array $params = []): mixed
    {
        return $this->client->get('/alternative/fear-and-greed', $params);
    }

    /** Google Trends API */
    public function googleTrends(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/alternative/google-trends/' . rawurlencode($ticker), $params);
    }

    /** Ingest External Dataset */
    public function ingest(mixed $body = null, array $params = []): mixed
    {
        return $this->client->post('/alternative/ingest', $body, $params);
    }

    /** Investment Themes API */
    public function investmentThemes(array $params = []): mixed
    {
        return $this->client->get('/alternative/investment-themes', $params);
    }

    /** Reddit Stock Mentions API */
    public function redditMentions(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/alternative/reddit-mentions/' . rawurlencode($ticker), $params);
    }

    /** Social Mentions History */
    public function socialMentions(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/alternative/social-mentions/' . rawurlencode($ticker), $params);
    }

    /** StockTwits Sentiment API */
    public function stocktwits(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/alternative/stocktwits/' . rawurlencode($ticker), $params);
    }

    /** Superinvestor Holdings API */
    public function superinvestorsHoldings(string $slug, array $params = []): mixed
    {
        return $this->client->get('/alternative/superinvestors/holdings/' . rawurlencode($slug), $params);
    }

    /** Superinvestors List API */
    public function superinvestorsList(array $params = []): mixed
    {
        return $this->client->get('/alternative/superinvestors/list', $params);
    }

    /** Superinvestor Recent Activity API */
    public function superinvestorsRecentActivity(array $params = []): mixed
    {
        return $this->client->get('/alternative/superinvestors/recent-activity', $params);
    }

    /** Superinvestor Top Holdings API */
    public function superinvestorsTopHoldings(array $params = []): mixed
    {
        return $this->client->get('/alternative/superinvestors/top-holdings', $params);
    }

    /** Wikipedia Pageviews API */
    public function wikipediaPageviews(string $ticker, array $params = []): mixed
    {
        return $this->client->get('/alternative/wikipedia-pageviews/' . rawurlencode($ticker), $params);
    }
}
