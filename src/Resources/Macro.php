<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Macro
{
    public function __construct(private HttpClient $client)
    {
    }

    /** BIS Credit Gap API */
    public function bisCreditGap(array $params = []): mixed
    {
        return $this->client->get('/macro/bis/credit-gap', $params);
    }

    /** BIS Debt Securities API */
    public function bisDebtSecurities(array $params = []): mixed
    {
        return $this->client->get('/macro/bis/debt-securities', $params);
    }

    /** BIS Property Prices API */
    public function bisPropertyPrices(array $params = []): mixed
    {
        return $this->client->get('/macro/bis/property-prices', $params);
    }

    /** Macro Calendar API */
    public function calendar(array $params = []): mixed
    {
        return $this->client->get('/macro/calendar', $params);
    }

    /** Macro Calendar properties API */
    public function calendarProperties(array $params = []): mixed
    {
        return $this->client->get('/macro/calendar/properties', $params);
    }

    /** Available Countries API */
    public function countries(array $params = []): mixed
    {
        return $this->client->get('/macro/countries', $params);
    }

    /** Country Indicators API */
    public function country(string $country, array $params = []): mixed
    {
        return $this->client->get('/macro/country/' . rawurlencode($country), $params);
    }

    /** Country Risk API */
    public function countryRisk(array $params = []): mixed
    {
        return $this->client->get('/macro/country-risk', $params);
    }

    /** Credit Spreads API */
    public function creditSpreads(array $params = []): mixed
    {
        return $this->client->get('/macro/credit-spreads', $params);
    }

    /** ECB Observations API */
    public function ecbObservations(string $seriesKey, array $params = []): mixed
    {
        return $this->client->get('/macro/ecb/observations/' . rawurlencode($seriesKey), $params);
    }

    /** ECB Series List API */
    public function ecbSeries(array $params = []): mixed
    {
        return $this->client->get('/macro/ecb/series', $params);
    }

    /** Eurostat Observations API */
    public function eurostatObservations(string $seriesId, array $params = []): mixed
    {
        return $this->client->get('/macro/eurostat/observations/' . rawurlencode($seriesId), $params);
    }

    /** Eurostat Series List API */
    public function eurostatSeries(array $params = []): mixed
    {
        return $this->client->get('/macro/eurostat/series', $params);
    }

    /** FRED Observations API */
    public function fredObservations(string $seriesId, array $params = []): mixed
    {
        return $this->client->get('/macro/fred/observations/' . rawurlencode($seriesId), $params);
    }

    /** FRED Series List API */
    public function fredSeries(array $params = []): mixed
    {
        return $this->client->get('/macro/fred/series', $params);
    }

    /** IMF Observations API */
    public function imfObservations(string $seriesId, array $params = []): mixed
    {
        return $this->client->get('/macro/imf/observations/' . rawurlencode($seriesId), $params);
    }

    /** IMF Series List API */
    public function imfSeries(array $params = []): mixed
    {
        return $this->client->get('/macro/imf/series', $params);
    }

    /** Indicator Profile API */
    public function indicator(string $country, string $slug, array $params = []): mixed
    {
        return $this->client->get('/macro/indicator/' . rawurlencode($country) . '/' . rawurlencode($slug), $params);
    }

    /** ECB Latest Values API */
    public function latestEcb(array $params = []): mixed
    {
        return $this->client->get('/macro/latest/ecb', $params);
    }

    /** FRED Latest Values API */
    public function latestFred(array $params = []): mixed
    {
        return $this->client->get('/macro/latest/fred', $params);
    }

    /** OECD Indicators API */
    public function oecd(array $params = []): mixed
    {
        return $this->client->get('/macro/oecd', $params);
    }

    /** Macro Data Search API */
    public function search(array $params = []): mixed
    {
        return $this->client->get('/macro/search', $params);
    }

    /** World Bank Observations API */
    public function worldbankObservations(string $seriesId, array $params = []): mixed
    {
        return $this->client->get('/macro/worldbank/observations/' . rawurlencode($seriesId), $params);
    }

    /** World Bank Series List API */
    public function worldbankSeries(array $params = []): mixed
    {
        return $this->client->get('/macro/worldbank/series', $params);
    }
}
