<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Calendar
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Dividend Calendar */
    public function dividends(string $year, array $params = []): mixed
    {
        return $this->client->get('/calendar/dividends/' . rawurlencode($year), $params);
    }

    /** Forward Dividend Calendar */
    public function dividendsForward(array $params = []): mixed
    {
        return $this->client->get('/calendar/dividends-forward', $params);
    }

    /** Earnings Calendar (Weekly) */
    public function earnings(string $date, array $params = []): mixed
    {
        return $this->client->get('/calendar/earnings/' . rawurlencode($date), $params);
    }

    /** Earnings Calendar by Symbol */
    public function earningsBySymbol(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/calendar/earnings-by-symbol/' . rawurlencode($symbol), $params);
    }

    /** Earnings Surprises */
    public function earningsSurprises(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/calendar/earnings-surprises/' . rawurlencode($symbol), $params);
    }

    /** Economic Calendar */
    public function economicCalendar(array $params = []): mixed
    {
        return $this->client->get('/calendar/economic-calendar', $params);
    }

    /** Economic Calendar History */
    public function economicCalendarHistory(array $params = []): mixed
    {
        return $this->client->get('/calendar/economic-calendar/history', $params);
    }

    /** IPO Calendar */
    public function ipo(array $params = []): mixed
    {
        return $this->client->get('/calendar/ipo', $params);
    }

    /** IPO Pipeline */
    public function ipoPipeline(array $params = []): mixed
    {
        return $this->client->get('/calendar/ipo-pipeline', $params);
    }

    /** M&A Deal Tracker */
    public function maDeals(array $params = []): mixed
    {
        return $this->client->get('/calendar/ma-deals', $params);
    }

    /** SPAC Tracker */
    public function spac(array $params = []): mixed
    {
        return $this->client->get('/calendar/spac', $params);
    }
}
