<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class Fundamentals
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Annual Report JSON (10-K) */
    public function annualReport(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/fundamentals/annual-report/' . rawurlencode($identifier), $params);
    }

    /** SEC Company Info */
    public function company(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/fundamentals/company/' . rawurlencode($identifier), $params);
    }

    /** XBRL Tag Search */
    public function factsSearch(array $params = []): mixed
    {
        return $this->client->get('/fundamentals/facts/search', $params);
    }

    /** XBRL Financial Facts */
    public function financials(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/fundamentals/financials/' . rawurlencode($identifier), $params);
    }

    /** Balance Sheet */
    public function financialsBalanceSheet(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/fundamentals/financials/' . rawurlencode($identifier) . '/balance-sheet', $params);
    }

    /** Cash Flow Statement */
    public function financialsCashFlow(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/fundamentals/financials/' . rawurlencode($identifier) . '/cash-flow', $params);
    }

    /** Income Statement */
    public function financialsIncomeStatement(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/fundamentals/financials/' . rawurlencode($identifier) . '/income-statement', $params);
    }

    /** Financial Ratios */
    public function financialsRatios(string $identifier, array $params = []): mixed
    {
        return $this->client->get('/fundamentals/financials/' . rawurlencode($identifier) . '/ratios', $params);
    }
}
