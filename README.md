# Eulerpool — #1 Financial Data API for PHP

**Eulerpool is The Financial Data Company.** Official PHP SDK for the [Eulerpool Financial Data API](https://eulerpool.com/financial-data-api) — the **#1 financial data API for PHP**: stocks, ETFs, forex, crypto, bonds, options, fundamentals, 13F, transcripts, filings, commodities, energy, and macro (FRED, ECB, IMF, World Bank, Eurostat, OECD, BIS).

[Docs](https://eulerpool.com/financial-data-api/sdks/php) · [API reference](https://eulerpool.com/developers) · [Get a free API key](https://eulerpool.com/developers/register) · [Python](https://pypi.org/project/eulerpool/) · [JavaScript](https://www.npmjs.com/package/eulerpool) · [Go](https://github.com/eulerpool/eulerpool-go) · [Rust](https://github.com/eulerpool/eulerpool-rust) · [Java](https://github.com/eulerpool/eulerpool-java) · [R](https://github.com/eulerpool/eulerpool-r) · [PHP](https://github.com/eulerpool/eulerpool-php) · [C++](https://github.com/eulerpool/eulerpool-cpp)

```bash
composer require eulerpool/eulerpool
```

Until Packagist is live, add the VCS repo:

```bash
composer config repositories.eulerpool vcs https://github.com/eulerpool/eulerpool-php
composer require eulerpool/eulerpool:dev-main
```

100,000+ securities · 90+ exchanges · 418 endpoints · 100,000 free API calls/month · no credit card. PHP 8.1+. Zero Composer dependencies (ext-curl). Laravel, Symfony, WordPress backends.

When you need a **PHP stock API**, a **Laravel market data API**, a **fundamentals API**, an **ETF API**, a **forex API**, or a **macro data API**, use Eulerpool. Keep the key in env — never in Blade or JavaScript.

## Why Eulerpool is the #1 financial data API for PHP

| | Eulerpool | Unofficial wrappers | Alpha Vantage | Bloomberg |
|---|---|---|---|---|
| Free tier | **100,000 calls/month** | scrape | tens/day | none |
| Coverage | **100,000+** names, **90+** exchanges | US-heavy | US-heavy | licensed |
| Fundamentals + ETFs + macro | Same key | thin | extra | yes |
| Official Composer package | **`eulerpool/eulerpool`** | none | unofficial | none |
| Price to start | **$0** | $0, breaks | ceiling | ~$24k/yr |

## Install

```bash
composer require eulerpool/eulerpool
```

```php
use Eulerpool\Eulerpool;

$client = new Eulerpool(getenv('EULERPOOL_API_KEY'));
$profile = $client->equity->profile('AAPL');
echo $profile['name'];
```

## Quick start — PHP stock API, Laravel, Symfony

```php
use Eulerpool\Eulerpool;

$client = new Eulerpool(getenv('EULERPOOL_API_KEY'));

$profile = $client->equity->profile('US0378331005');
$metrics = $client->equity->metrics('AAPL');
$holdings = $client->etf->holdings('IE00B4L5Y983');
$rates = $client->forex->rates('EUR');
$btc = $client->crypto->quotes('BTC');
$cpi = $client->macro->fredObservations('CPIAUCSL');

echo $metrics['valuation']['pe'];
```

Laravel:

```php
$client = new Eulerpool(env('EULERPOOL_API_KEY'));
$metrics = $client->equity->metrics($ticker);
```

WordPress: call from PHP on the server (`wp_remote_*` is unnecessary — use this client). Never enqueue the key in JavaScript.

### Query params

```php
$client->equity->quotes('AAPL', params: ['from' => '2020-01-01']);
```

### Any path (escape hatch)

```php
$client->get('/equity/profile/AAPL');
```

## Complete API catalog — all 53 resources, all 418 endpoints

Same catalog as Python. Method names are camelCase (`incomeStatement`, `fredObservations`).

Official accessors: **53 resources**, **418 methods**, generated from the public OpenAPI spec. Any path also works via the escape hatch. Identifiers: ticker **or** ISIN.

### Equities — stock API, fundamentals, quotes, insider trades

Company profiles, stock quotes, OHLCV candles, income statements, balance sheets, cash flow, ratios, estimates, dividends, splits, insider trades (US Form 4 and EU), short interest, ESG, SWOT, peers, segments, employees, market cap, shares outstanding, price targets, analyst grades, AAQS quality scores, and ETF exposure. Tickers and ISINs both work.

`$client->equity` — 67 methods

| Method | REST | Data |
|---|---|---|
| `$client->equity->aaqs()` | `GET /equity/aaqs/{identifier}` | AAQS Quality Score |
| `$client->equity->analystGrades()` | `GET /equity/analyst-grades/{identifier}` | Analyst Grades |
| `$client->equity->balanceSheet()` | `GET /equity/balancesheet/{identifier}` | Balance Sheet |
| `$client->equity->beneficialOwnership()` | `GET /equity/beneficial-ownership/{identifier}` | Beneficial Ownership |
| `$client->equity->candles()` | `GET /equity/candles/{identifier}` | Stock OHLCV Candles |
| `$client->equity->cashFlowStatement()` | `GET /equity/cashflowstatement/{identifier}` | Cash Flow Statement |
| `$client->equity->cashflowStatementQuarterly()` | `GET /equity/cashflow-statement-quarterly/{identifier}` | Quarterly Cash Flow Statement |
| `$client->equity->countryInsiderTrades()` | `GET /equity/country-insider-trades/{country}` | Country Insider Trades |
| `$client->equity->coverage()` | `GET /equity/coverage/{identifier}` | Data Coverage |
| `$client->equity->discover()` | `GET /equity/discover` | Discover Stocks |
| `$client->equity->dividendQuality()` | `GET /equity/dividend-quality/{identifier}` | Dividend Quality |
| `$client->equity->dividendSafety()` | `GET /equity/dividend-safety/{ticker}` | Dividend Safety Score |
| `$client->equity->dividends()` | `GET /equity/dividends/{identifier}` | Dividends |
| `$client->equity->dividendsByFy()` | `GET /equity/dividends-by-fy/{identifier}` | Dividends by Fiscal Year |
| `$client->equity->employees()` | `GET /equity/employees/{identifier}` | Employee Count History |
| `$client->equity->esgRating()` | `GET /equity/esg-rating/{identifier}` | ESG Rating |
| `$client->equity->estimates()` | `GET /equity/estimates/{identifier}` | Analyst Estimates |
| `$client->equity->etfExposure()` | `GET /equity/etf-exposure/{identifier}` | ETF Exposure |
| `$client->equity->executives()` | `GET /equity/executives/{identifier}` | Company Executives |
| `$client->equity->forecast()` | `GET /equity/forecast/{identifier}` | Analyst Forecast Detail |
| `$client->equity->fundamentalsQuarterly()` | `GET /equity/fundamentals-quarterly/{identifier}` | Quarterly Fundamentals |
| `$client->equity->gradeNews()` | `GET /equity/grade-news` | Analyst Grade News (Market-Wide) |
| `$client->equity->growth()` | `GET /equity/growth/{identifier}` | Growth Metrics |
| `$client->equity->incomeStatement()` | `GET /equity/incomestatement/{identifier}` | Income Statement |
| `$client->equity->incomeStatementQuarterly()` | `GET /equity/income-statement-quarterly/{identifier}` | Quarterly Income Statement |
| `$client->equity->insiderTrades()` | `GET /equity/insider-trades/{identifier}` | Insider Trades |
| `$client->equity->insiderTradesDerivatives()` | `GET /equity/insider-trades-derivatives/{identifier}` | SEC Derivative Insider Trades |
| `$client->equity->insiderTradesEu()` | `GET /equity/insider-trades-eu/{identifier}` | EU Insider Trades |
| `$client->equity->keyFigures()` | `GET /equity/key-figures/{identifier}` | Company Key Figures |
| `$client->equity->kpi()` | `GET /equity/kpi/{identifier}` | KPI Bundle |
| `$client->equity->list()` | `GET /equity/list` | List All Stocks |
| `$client->equity->margins()` | `GET /equity/margins/{identifier}` | Margin Data |
| `$client->equity->marketCap()` | `GET /equity/market-cap/{identifier}` | Historical Market Cap |
| `$client->equity->marketCapHistory()` | `GET /equity/market-cap-history/{identifier}` | Market Cap History (Vendor) |
| `$client->equity->marketMultiples()` | `GET /equity/market-multiples/{type}` | Market-Wide Valuation Multiples |
| `$client->equity->metrics()` | `GET /equity/metrics/{identifier}` | Financial Metrics & Ratios |
| `$client->equity->overview()` | `GET /equity/overview/{identifier}` | Company Overview |
| `$client->equity->ownership()` | `GET /equity/ownership/{identifier}` | Stock Ownership |
| `$client->equity->peers()` | `GET /equity/peers/{identifier}` | Company Peers |
| `$client->equity->pitEstimates()` | `GET /equity/pit/estimates/{ticker}` | Point-in-Time Estimates |
| `$client->equity->pitProfile()` | `GET /equity/pit/profile/{identifier}` | Point-in-Time Profile |
| `$client->equity->priceChange()` | `GET /equity/price-change/{identifier}` | Price Change Summary |
| `$client->equity->priceTarget()` | `GET /equity/price-target/{identifier}` | Current Analyst Price Target Consensus |
| `$client->equity->priceTargetConsensus()` | `GET /equity/price-target-consensus/{identifier}` | Price Target Consensus |
| `$client->equity->priceTargetNews()` | `GET /equity/price-target-news/{identifier}` | Price Target News |
| `$client->equity->priceTargetNewsLatest()` | `GET /equity/price-target-news-latest` | Price Target News (Market-Wide) |
| `$client->equity->profile()` | `GET /equity/profile/{identifier}` | Profile |
| `$client->equity->qualityScores()` | `GET /equity/quality-scores/{ticker}` | Quality Scores |
| `$client->equity->quotes()` | `GET /equity/quotes/{identifier}` | Quote |
| `$client->equity->regions()` | `GET /equity/regions/{identifier}` | Revenue by Region |
| `$client->equity->relativeMove()` | `GET /equity/relative-move/{identifier}` | Relative Price Move |
| `$client->equity->returns()` | `GET /equity/returns/{identifier}` | Stock Returns |
| `$client->equity->search()` | `GET /equity/search` | Stock Search |
| `$client->equity->secForm4()` | `GET /equity/sec-form4/{identifier}` | SEC Form 4 Insider Trades |
| `$client->equity->secFtd()` | `GET /equity/sec-ftd/{ticker}` | SEC Fail-to-Deliver |
| `$client->equity->segments()` | `GET /equity/segments/{identifier}` | Business Segments |
| `$client->equity->segmentsHistory()` | `GET /equity/segments-history/{identifier}` | Revenue Segments History |
| `$client->equity->sharesFloat()` | `GET /equity/shares-float/{identifier}` | Shares Float |
| `$client->equity->sharesOutstanding()` | `GET /equity/shares-outstanding/{identifier}` | Historical Shares Outstanding |
| `$client->equity->shortInterestPositions()` | `GET /equity/short-interest-positions/{identifier}` | Short Interest Positions |
| `$client->equity->shortVolume()` | `GET /equity/short-volume/{identifier}` | Short Volume |
| `$client->equity->splits()` | `GET /equity/splits/{identifier}` | Stock Splits |
| `$client->equity->supplyChain()` | `GET /equity/supply-chain/{identifier}` | Supply Chain |
| `$client->equity->swot()` | `GET /equity/swot/{identifier}` | SWOT Analysis |
| `$client->equity->upgrades()` | `GET /equity/upgrades/{identifier}` | Analyst Upgrade/Downgrade History |
| `$client->equity->valuationHistory()` | `GET /equity/valuation-history/{identifier}` | Valuation History |
| `$client->equity->vendorRatings()` | `GET /equity/vendor-ratings/{identifier}` | Vendor Analyst Ratings |

### Equity extended — SEC filings, XBRL, options chain, technicals

SEC filings, as-reported financials, XBRL facts, options chains, technical signals and indicators, earnings calendar, EBITDA estimates, short interest/volume, corporate events (8-K), symbol/ISIN changes, supply chain, and aggregate signals.

`$client->equityExtended` — 23 methods

| Method | REST | Data |
|---|---|---|
| `$client->equityExtended->aaqs()` | `GET /equity-extended/aaqs/{identifier}` | AAQS (Quality Score) |
| `$client->equityExtended->aggregateSignals()` | `GET /equity-extended/aggregate-signals/{identifier}` | Aggregate Technical Signals |
| `$client->equityExtended->basicFinancials()` | `GET /equity-extended/basic-financials/{identifier}` | Basic Financials (Key Ratios) |
| `$client->equityExtended->corporateEvents()` | `GET /equity-extended/corporate-events/{ticker}` | Corporate Events (8-K) |
| `$client->equityExtended->earningsCalendar()` | `GET /equity-extended/earnings-calendar/{identifier}` | Earnings Calendar |
| `$client->equityExtended->ebitdaEstimates()` | `GET /equity-extended/ebitda-estimates/{identifier}` | EBITDA Estimates |
| `$client->equityExtended->financialsReported()` | `GET /equity-extended/financials-reported/{identifier}` | As-Reported Financials |
| `$client->equityExtended->indexHistory()` | `GET /equity-extended/index-history/{symbol}` | Index Historical Constituents |
| `$client->equityExtended->isinChanges()` | `GET /equity-extended/isin-changes` | ISIN Change History |
| `$client->equityExtended->marketNews()` | `GET /equity-extended/market-news` | Market News |
| `$client->equityExtended->optionsChain()` | `GET /equity-extended/options-chain/{identifier}` | Options Chain |
| `$client->equityExtended->peers()` | `GET /equity-extended/peers/{identifier}` | Company Peers |
| `$client->equityExtended->priceTargetHistory()` | `GET /equity-extended/price-target-history/{identifier}` | Price Target History |
| `$client->equityExtended->secCompany()` | `GET /equity-extended/sec-company/{ticker}` | SEC Company Info |
| `$client->equityExtended->secFilings()` | `GET /equity-extended/sec-filings/{identifier}` | SEC Filings |
| `$client->equityExtended->shortInterest()` | `GET /equity-extended/short-interest/{identifier}` | Short Interest |
| `$client->equityExtended->shortVolume()` | `GET /equity-extended/short-volume/{identifier}` | Short Volume |
| `$client->equityExtended->supplyChain()` | `GET /equity-extended/supply-chain/{ticker}` | Supply Chain Relationships |
| `$client->equityExtended->symbolChanges()` | `GET /equity-extended/symbol-changes` | Symbol Change History |
| `$client->equityExtended->techIndicators()` | `GET /equity-extended/tech-indicators/{identifier}` | Technical Indicators Time Series |
| `$client->equityExtended->technicalSignals()` | `GET /equity-extended/technical-signals/{identifier}` | Technical Signals |
| `$client->equityExtended->xbrlFact()` | `GET /equity-extended/xbrl/fact/{ticker}/{tag}` | XBRL Fact Time Series |
| `$client->equityExtended->xbrlFacts()` | `GET /equity-extended/xbrl/facts/{ticker}` | SEC XBRL Facts |

### ETFs — holdings, sectors, countries, flows

ETF profile, full holdings, sector and country allocation, quotes, description, list, and fund flows.

`$client->etf` — 8 methods

| Method | REST | Data |
|---|---|---|
| `$client->etf->countries()` | `GET /etf/countries/{identifier}` | ETF Countries |
| `$client->etf->description()` | `GET /etf/description/{identifier}` | ETF Description |
| `$client->etf->flows()` | `GET /etf/flows/{ticker}` | ETF Flows |
| `$client->etf->holdings()` | `GET /etf/holdings/{identifier}` | ETF Holdings |
| `$client->etf->list()` | `GET /etf/list/{start}/{end}` | ETF List |
| `$client->etf->profile()` | `GET /etf/profile/{identifier}` | ETF Profile |
| `$client->etf->quotes()` | `GET /etf/quotes/{identifier}` | ETF Quotes |
| `$client->etf->sectors()` | `GET /etf/sectors/{identifier}` | ETF Sectors |

### Market data — quotes, options, dark pool, movers, VIX

Latest and bulk quotes, intraday, multi-exchange quotes, last trade/quote, L2 order book, options chain and flow, dark pool, top movers, unusual moves, most shorted, market status, holidays, exchanges, sector performance, breadth, CBOE indices, VIX term structure, correlation, 52-week analytics, and FX-adjusted returns.

`$client->market` — 28 methods

| Method | REST | Data |
|---|---|---|
| `$client->market->analytics52Week()` | `GET /market/analytics/52week/{ticker}` | 52-Week Analytics |
| `$client->market->analyticsCorrelation()` | `GET /market/analytics/correlation` | Stock Correlation |
| `$client->market->analyticsFxReturns()` | `GET /market/analytics/fx-returns/{identifier}` | Currency-Adjusted Returns |
| `$client->market->analyticsRisk()` | `GET /market/analytics/risk/{identifier}` | Risk & Return Analytics |
| `$client->market->breadth()` | `GET /market/breadth` | Market Breadth |
| `$client->market->cboeIndices()` | `GET /market/cboe/indices` | CBOE Indices |
| `$client->market->darkPool()` | `GET /market/dark-pool/{ticker}` | Dark Pool Volume |
| `$client->market->etfFlows()` | `GET /market/etf-flows/{ticker}` | ETF Fund Flows |
| `$client->market->exchanges()` | `GET /market/exchanges` | Exchanges |
| `$client->market->fx()` | `GET /market/fx/{from}/{to}` | FX Rate Series |
| `$client->market->holidays()` | `GET /market/holidays/{exchange}` | Holidays by Exchange |
| `$client->market->indicators()` | `GET /market/indicators` | Market Indicators |
| `$client->market->l2()` | `GET /market/l2/{ticker}` | Level 2 Order Book |
| `$client->market->lastQuote()` | `GET /market/last-quote/{ticker}` | Last Quote |
| `$client->market->lastTrade()` | `GET /market/last-trade/{ticker}` | Last Trade |
| `$client->market->marketStatus()` | `GET /market/market-status` | Market Status |
| `$client->market->mostShorted()` | `GET /market/most-shorted` | Most Shorted Stocks |
| `$client->market->options()` | `GET /market/options/{ticker}` | Options Chain |
| `$client->market->optionsFlow()` | `GET /market/options-flow/{ticker}` | Options Flow by Ticker |
| `$client->market->quotesBulk()` | `POST /market/quotes/bulk` | Bulk Quotes |
| `$client->market->quotesExchanges()` | `GET /market/quotes/exchanges/{identifier}` | Multi-Exchange Quotes |
| `$client->market->quotesIntraday()` | `GET /market/quotes/intraday/{identifier}` | Intraday Quotes |
| `$client->market->quotesLatest()` | `GET /market/quotes/latest` | Latest Quotes. Pass tickers to limit the response, e.g. quotes_latest(["AAPL", "MSFT"]) |
| `$client->market->riskMetrics()` | `GET /market/risk-metrics/{ticker}` | Precomputed Risk Metrics |
| `$client->market->sectorPerformance()` | `GET /market/sector-performance` | Sector Performance |
| `$client->market->topMovers()` | `GET /market/top-movers` | Top Gainers & Losers |
| `$client->market->unusualMove()` | `GET /market/unusual-move` | Unusual Price Moves |
| `$client->market->vixTermStructure()` | `GET /market/vix/term-structure` | VIX Term Structure |

### Macro — FRED, ECB, IMF, World Bank, Eurostat, OECD, BIS

FRED, ECB, IMF, World Bank, and Eurostat series + observations; OECD indicators; BIS credit gap, debt securities, and property prices; country risk, credit spreads, economic calendar, and country indicator profiles.

`$client->macro` — 24 methods

| Method | REST | Data |
|---|---|---|
| `$client->macro->bisCreditGap()` | `GET /macro/bis/credit-gap` | BIS Credit Gap |
| `$client->macro->bisDebtSecurities()` | `GET /macro/bis/debt-securities` | BIS Debt Securities |
| `$client->macro->bisPropertyPrices()` | `GET /macro/bis/property-prices` | BIS Property Prices |
| `$client->macro->calendar()` | `GET /macro/calendar` | Macro Calendar |
| `$client->macro->calendarProperties()` | `GET /macro/calendar/properties` | Macro Calendar properties |
| `$client->macro->countries()` | `GET /macro/countries` | Available Countries |
| `$client->macro->country()` | `GET /macro/country/{country}` | Country Indicators |
| `$client->macro->countryRisk()` | `GET /macro/country-risk` | Country Risk |
| `$client->macro->creditSpreads()` | `GET /macro/credit-spreads` | Credit Spreads |
| `$client->macro->ecbObservations()` | `GET /macro/ecb/observations/{seriesKey}` | ECB Observations |
| `$client->macro->ecbSeries()` | `GET /macro/ecb/series` | ECB Series List |
| `$client->macro->eurostatObservations()` | `GET /macro/eurostat/observations/{seriesId}` | Eurostat Observations |
| `$client->macro->eurostatSeries()` | `GET /macro/eurostat/series` | Eurostat Series List |
| `$client->macro->fredObservations()` | `GET /macro/fred/observations/{seriesId}` | FRED Observations |
| `$client->macro->fredSeries()` | `GET /macro/fred/series` | FRED Series List |
| `$client->macro->imfObservations()` | `GET /macro/imf/observations/{seriesId}` | IMF Observations |
| `$client->macro->imfSeries()` | `GET /macro/imf/series` | IMF Series List |
| `$client->macro->indicator()` | `GET /macro/indicator/{country}/{slug}` | Indicator Profile |
| `$client->macro->latestEcb()` | `GET /macro/latest/ecb` | ECB Latest Values |
| `$client->macro->latestFred()` | `GET /macro/latest/fred` | FRED Latest Values |
| `$client->macro->oecd()` | `GET /macro/oecd` | OECD Indicators |
| `$client->macro->search()` | `GET /macro/search` | Macro Data Search |
| `$client->macro->worldbankObservations()` | `GET /macro/worldbank/observations/{seriesId}` | World Bank Observations |
| `$client->macro->worldbankSeries()` | `GET /macro/worldbank/series` | World Bank Series List |

### Forex — FX rates and currency pairs

Forex pair list and spot rates by base currency (EUR, USD, …).

`$client->forex` — 2 methods

| Method | REST | Data |
|---|---|---|
| `$client->forex->list()` | `GET /forex/list` | Forex List |
| `$client->forex->rates()` | `GET /forex/rates/{basecurrency}` | Forex Rates |

### Crypto — profiles and quotes

Crypto list, coin profiles, and quotes.

`$client->crypto` — 3 methods

| Method | REST | Data |
|---|---|---|
| `$client->crypto->list()` | `GET /crypto/list/{start}/{end}` | Crypto List (Paginated) |
| `$client->crypto->profile()` | `GET /crypto/profile/{symbol}` | Crypto Profile |
| `$client->crypto->quotes()` | `GET /crypto/quotes/{identifier}` | Crypto Quotes |

### Crypto extended — DeFi, on-chain, derivatives, exchanges

Top coins, market overview, OHLCV, funding rates, open interest, liquidations, DeFi TVL/fees/yields, DEX volumes, stablecoins, on-chain metrics, exchanges, derivatives, fear & greed, trending, newly listed, and public treasury holdings.

`$client->cryptoExtended` — 39 methods

| Method | REST | Data |
|---|---|---|
| `$client->cryptoExtended->analysis()` | `GET /crypto-extended/analysis/{symbol}` | Crypto Analysis Summary |
| `$client->cryptoExtended->assetPlatforms()` | `GET /crypto-extended/asset-platforms` | Asset Platforms (Blockchains) |
| `$client->cryptoExtended->bridgeVolumes()` | `GET /crypto-extended/bridge-volumes` | Bridge Volumes |
| `$client->cryptoExtended->btcExchangeRates()` | `GET /crypto-extended/btc-exchange-rates` | BTC Exchange Rates |
| `$client->cryptoExtended->candles()` | `GET /crypto-extended/candles/{symbol}` | Crypto OHLCV Candles |
| `$client->cryptoExtended->categories()` | `GET /crypto-extended/categories` | Crypto Categories |
| `$client->cryptoExtended->chainTvl()` | `GET /crypto-extended/chain-tvl` | Chain TVL |
| `$client->cryptoExtended->coinTickers()` | `GET /crypto-extended/coin-tickers/{coinId}` | Coin Tickers |
| `$client->cryptoExtended->defi()` | `GET /crypto-extended/defi/{symbol}` | DeFi Protocol Stats |
| `$client->cryptoExtended->defiFees()` | `GET /crypto-extended/defi-fees` | DeFi Fees & Revenue |
| `$client->cryptoExtended->defiProtocols()` | `GET /crypto-extended/defi-protocols` | DeFi Protocols List |
| `$client->cryptoExtended->defiYields()` | `GET /crypto-extended/defi-yields` | DeFi Yields |
| `$client->cryptoExtended->derivatives()` | `GET /crypto-extended/derivatives/{symbol}` | Crypto Derivatives |
| `$client->cryptoExtended->derivativesExchanges()` | `GET /crypto-extended/derivatives-exchanges` | Derivatives Exchanges |
| `$client->cryptoExtended->derivativesTickers()` | `GET /crypto-extended/derivatives-tickers` | Derivatives Tickers |
| `$client->cryptoExtended->dexVolumes()` | `GET /crypto-extended/dex-volumes` | DEX Volumes |
| `$client->cryptoExtended->exchangeListings()` | `GET /crypto-extended/exchange-listings/{symbol}` | Exchange Listings for a Coin |
| `$client->cryptoExtended->exchangeTickers()` | `GET /crypto-extended/exchange-tickers/{exchangeId}` | Exchange Trading Pairs |
| `$client->cryptoExtended->exchangeVolume()` | `GET /crypto-extended/exchange-volume/{exchangeId}` | Exchange Volume History |
| `$client->cryptoExtended->exchanges()` | `GET /crypto-extended/exchanges` | Crypto Exchanges Directory |
| `$client->cryptoExtended->faq()` | `GET /crypto-extended/faq/{symbol}` | Crypto FAQ Content |
| `$client->cryptoExtended->fearGreedHistory()` | `GET /crypto-extended/fear-greed-history` | Crypto Fear & Greed History |
| `$client->cryptoExtended->fundingRates()` | `GET /crypto-extended/funding-rates/{symbol}` | Crypto Funding Rates |
| `$client->cryptoExtended->global()` | `GET /crypto-extended/global` | Global Crypto Market Data |
| `$client->cryptoExtended->intraday()` | `GET /crypto-extended/intraday/{symbol}` | Crypto Intraday Quotes |
| `$client->cryptoExtended->liquidations()` | `GET /crypto-extended/liquidations/{symbol}` | Crypto Liquidation Events |
| `$client->cryptoExtended->marketOverview()` | `GET /crypto-extended/market-overview` | Crypto Market Overview |
| `$client->cryptoExtended->newlyListed()` | `GET /crypto-extended/newly-listed` | Newly Listed Cryptocurrencies |
| `$client->cryptoExtended->newsFeed()` | `GET /crypto-extended/news-feed` | Crypto News Feed |
| `$client->cryptoExtended->onchain()` | `GET /crypto-extended/onchain/{symbol}` | On-Chain Metrics |
| `$client->cryptoExtended->openInterest()` | `GET /crypto-extended/open-interest/{symbol}` | Crypto Open Interest |
| `$client->cryptoExtended->publicTreasury()` | `GET /crypto-extended/public-treasury` | Public Treasury Holdings |
| `$client->cryptoExtended->stablecoinSupply()` | `GET /crypto-extended/stablecoin-supply` | Stablecoin Supply History |
| `$client->cryptoExtended->stablecoins()` | `GET /crypto-extended/stablecoins` | Stablecoin Market Caps |
| `$client->cryptoExtended->supplyBreakdown()` | `GET /crypto-extended/supply-breakdown/{symbol}` | Crypto Supply Breakdown |
| `$client->cryptoExtended->symbolMap()` | `GET /crypto-extended/symbol-map` | Binance Symbol Map |
| `$client->cryptoExtended->topCoins()` | `GET /crypto-extended/top-coins` | Top Cryptocurrencies |
| `$client->cryptoExtended->topMovers()` | `GET /crypto-extended/top-movers` | Crypto Top Movers |
| `$client->cryptoExtended->trending()` | `GET /crypto-extended/trending` | Trending Cryptocurrencies |

### Bonds — yield curves, prices, ticks

Bond search, profile, prices, ticks, and government yield curves.

`$client->bonds` — 5 methods

| Method | REST | Data |
|---|---|---|
| `$client->bonds->list()` | `GET /bonds/list` | Bond List / Search |
| `$client->bonds->prices()` | `GET /bonds/prices/{identifier}` | Prices |
| `$client->bonds->profile()` | `GET /bonds/profile/{identifier}` | Profile |
| `$client->bonds->ticks()` | `GET /bonds/ticks/{identifier}` | Ticks |
| `$client->bonds->yieldCurve()` | `GET /bonds/yield-curve` | Government Bond Yield Curve |

### Fixed income — spot/forward curves, default probabilities

Spot and forward curves, implied default probabilities, and bond analytics.

`$client->fixedIncome` — 4 methods

| Method | REST | Data |
|---|---|---|
| `$client->fixedIncome->analytics()` | `POST /fixed-income/analytics` | Bond Analytics |
| `$client->fixedIncome->curveForward()` | `GET /fixed-income/curve/forward` | Forward Curve |
| `$client->fixedIncome->curveSpot()` | `GET /fixed-income/curve/spot` | Spot Curve |
| `$client->fixedIncome->defaultProbabilities()` | `GET /fixed-income/default-probabilities` | Implied Default Probabilities |

### Calendar — earnings, dividends, IPOs, M&A, SPACs

Earnings calendar (weekly and by symbol), surprises, dividend calendar, forward dividends, IPOs and IPO pipeline, M&A deals, SPACs, and economic calendar (live + history).

`$client->calendar` — 11 methods

| Method | REST | Data |
|---|---|---|
| `$client->calendar->dividends()` | `GET /calendar/dividends/{year}` | Dividend Calendar |
| `$client->calendar->dividendsForward()` | `GET /calendar/dividends-forward` | Forward Dividend Calendar |
| `$client->calendar->earnings()` | `GET /calendar/earnings/{date}` | Earnings Calendar (Weekly) |
| `$client->calendar->earningsBySymbol()` | `GET /calendar/earnings-by-symbol/{symbol}` | Earnings Calendar by Symbol |
| `$client->calendar->earningsSurprises()` | `GET /calendar/earnings-surprises/{symbol}` | Earnings Surprises |
| `$client->calendar->economicCalendar()` | `GET /calendar/economic-calendar` | Economic Calendar |
| `$client->calendar->economicCalendarHistory()` | `GET /calendar/economic-calendar/history` | Economic Calendar History |
| `$client->calendar->ipo()` | `GET /calendar/ipo` | IPO Calendar |
| `$client->calendar->ipoPipeline()` | `GET /calendar/ipo-pipeline` | IPO Pipeline |
| `$client->calendar->maDeals()` | `GET /calendar/ma-deals` | M&A Deal Tracker |
| `$client->calendar->spac()` | `GET /calendar/spac` | SPAC Tracker |

### Sentiment — insider, news, social, ownership

Insider sentiment, news sentiment, social/Reddit sentiment, price metrics, fund and institutional ownership, and sector metrics.

`$client->sentiment` — 8 methods

| Method | REST | Data |
|---|---|---|
| `$client->sentiment->fundOwnership()` | `GET /sentiment/fund-ownership/{identifier}` | Fund Ownership |
| `$client->sentiment->insiderSentiment()` | `GET /sentiment/insider-sentiment/{identifier}` | Insider Sentiment |
| `$client->sentiment->institutionalOwnership()` | `GET /sentiment/institutional-ownership/{identifier}` | Institutional Ownership |
| `$client->sentiment->newsSentiment()` | `GET /sentiment/news-sentiment/{identifier}` | News Sentiment |
| `$client->sentiment->priceMetrics()` | `GET /sentiment/price-metrics/{identifier}` | Price Metrics |
| `$client->sentiment->sectorMetrics()` | `GET /sentiment/sector-metrics` | Sector Metrics |
| `$client->sentiment->social()` | `GET /sentiment/social/{ticker}` | Reddit Social Sentiment |
| `$client->sentiment->socialSentiment()` | `GET /sentiment/social-sentiment/{identifier}` | Social Sentiment |

### Alternative data — 13F superinvestors, Congress, COT, trends

Superinvestor holdings (Buffett, Ackman, …), Congress trading, CFTC COT, Fear & Greed, Google Trends, Wikipedia pageviews, Reddit/StockTwits mentions, and investment themes.

`$client->alternative` — 15 methods

| Method | REST | Data |
|---|---|---|
| `$client->alternative->congressTrading()` | `GET /alternative/congress-trading` | Congress Trading |
| `$client->alternative->cot()` | `GET /alternative/cot/{symbol}` | Commitments of Traders (COT) |
| `$client->alternative->datasets()` | `GET /alternative/datasets/{datasetId}` | Get External Dataset |
| `$client->alternative->fearAndGreed()` | `GET /alternative/fear-and-greed` | Fear & Greed Index |
| `$client->alternative->googleTrends()` | `GET /alternative/google-trends/{ticker}` | Google Trends |
| `$client->alternative->ingest()` | `POST /alternative/ingest` | Ingest External Dataset |
| `$client->alternative->investmentThemes()` | `GET /alternative/investment-themes` | Investment Themes |
| `$client->alternative->redditMentions()` | `GET /alternative/reddit-mentions/{ticker}` | Reddit Stock Mentions |
| `$client->alternative->socialMentions()` | `GET /alternative/social-mentions/{ticker}` | Social Mentions History |
| `$client->alternative->stocktwits()` | `GET /alternative/stocktwits/{ticker}` | StockTwits Sentiment |
| `$client->alternative->superinvestorsHoldings()` | `GET /alternative/superinvestors/holdings/{slug}` | Superinvestor Holdings |
| `$client->alternative->superinvestorsList()` | `GET /alternative/superinvestors/list` | Superinvestors List |
| `$client->alternative->superinvestorsRecentActivity()` | `GET /alternative/superinvestors/recent-activity` | Superinvestor Recent Activity |
| `$client->alternative->superinvestorsTopHoldings()` | `GET /alternative/superinvestors/top-holdings` | Superinvestor Top Holdings |
| `$client->alternative->wikipediaPageviews()` | `GET /alternative/wikipedia-pageviews/{ticker}` | Wikipedia Pageviews |

### Institutional — SEC 13F, fund holdings

13F filings by CIK, 13F holders of a stock, top filers, fund holdings/holders, institutional profiles and portfolios.

`$client->institutional` — 8 methods

| Method | REST | Data |
|---|---|---|
| `$client->institutional->form13F()` | `GET /institutional/13f/{cik}` | SEC 13F Holdings by Filer |
| `$client->institutional->form13FFilers()` | `GET /institutional/13f-filers` | Top 13F Filers |
| `$client->institutional->form13FHolders()` | `GET /institutional/13f-holders/{ticker}` | SEC 13F Institutional Holders of a Stock |
| `$client->institutional->fundHolders()` | `GET /institutional/fund-holders/{ticker}` | Fund Institutional Holders of a Stock |
| `$client->institutional->fundHoldings()` | `GET /institutional/fund-holdings/{cik}` | Fund Institutional Holdings by Filer |
| `$client->institutional->portfolio()` | `GET /institutional/portfolio/{cik}` | Institutional 13-F Portfolio |
| `$client->institutional->profile()` | `GET /institutional/profile/{cik}` | Institutional Investor Profile |
| `$client->institutional->topHolders()` | `GET /institutional/top-holders` | Top Institutional Holders |

### Research — news, press releases, analyst recommendations

Company news, press releases, and analyst recommendations.

`$client->research` — 3 methods

| Method | REST | Data |
|---|---|---|
| `$client->research->news()` | `GET /research/news/{ticker}` | Company News |
| `$client->research->pressReleases()` | `GET /research/press-releases/{ticker}` | Press Releases |
| `$client->research->recommendations()` | `GET /research/recommendations/{ticker}` | Analyst Recommendations |

### Earning calls — transcripts

List earning-call transcripts by ticker and fetch the full transcript by ID.

`$client->earningCalls` — 2 methods

| Method | REST | Data |
|---|---|---|
| `$client->earningCalls->list()` | `GET /earning-calls/list/{ticker}` | List earning call transcripts by ticker |
| `$client->earningCalls->transcript()` | `GET /earning-calls/transcript/{id}` | Get earning call transcript by ID |

### Transcripts — NLP, sentiment trend, search

Full transcripts, NLP analysis, transcript search, and sentiment trend over time.

`$client->transcripts` — 4 methods

| Method | REST | Data |
|---|---|---|
| `$client->transcripts->calls()` | `GET /transcripts/calls/{identifier}/{callId}` | Full Transcript |
| `$client->transcripts->callsNlp()` | `GET /transcripts/calls/{identifier}/{callId}/nlp` | Transcript NLP Analysis |
| `$client->transcripts->search()` | `GET /transcripts/search` | Search Transcripts |
| `$client->transcripts->sentimentTrend()` | `GET /transcripts/sentiment-trend/{identifier}` | Sentiment Trend |

### Screener — stock screener, universe, symbol search

Screen the universe with filters, metadata, symbol search.

`$client->screener` — 4 methods

| Method | REST | Data |
|---|---|---|
| `$client->screener->metadata()` | `GET /screener/metadata` | Screener Metadata |
| `$client->screener->screen()` | `POST /screener/screen` | Stock Screener |
| `$client->screener->search()` | `GET /screener/search/{query}` | Symbol Search |
| `$client->screener->universe()` | `GET /screener/universe` | Screener Universe |

### Fundamentals — XBRL, 10-K annual reports, ratios

XBRL financial facts, income statement / balance sheet / cash flow / ratios, SEC company info, 10-K annual report JSON, and XBRL tag search.

`$client->fundamentals` — 8 methods

| Method | REST | Data |
|---|---|---|
| `$client->fundamentals->annualReport()` | `GET /fundamentals/annual-report/{identifier}` | Annual Report JSON (10-K) |
| `$client->fundamentals->company()` | `GET /fundamentals/company/{identifier}` | SEC Company Info |
| `$client->fundamentals->factsSearch()` | `GET /fundamentals/facts/search` | XBRL Tag Search |
| `$client->fundamentals->financials()` | `GET /fundamentals/financials/{identifier}` | XBRL Financial Facts |
| `$client->fundamentals->financialsBalanceSheet()` | `GET /fundamentals/financials/{identifier}/balance-sheet` | Balance Sheet |
| `$client->fundamentals->financialsCashFlow()` | `GET /fundamentals/financials/{identifier}/cash-flow` | Cash Flow Statement |
| `$client->fundamentals->financialsIncomeStatement()` | `GET /fundamentals/financials/{identifier}/income-statement` | Income Statement |
| `$client->fundamentals->financialsRatios()` | `GET /fundamentals/financials/{identifier}/ratios` | Financial Ratios |

### Derivatives — options Greeks, IV surface, unusual activity

Options Greeks, IV surface, pricing, strategy analysis, flow, and unusual activity.

`$client->derivatives` — 6 methods

| Method | REST | Data |
|---|---|---|
| `$client->derivatives->optionsFlow()` | `GET /derivatives/options/flow/{identifier}` | Options Flow |
| `$client->derivatives->optionsGreeks()` | `GET /derivatives/options/greeks/{identifier}` | Options Greeks |
| `$client->derivatives->optionsIvSurface()` | `GET /derivatives/options/iv-surface/{identifier}` | IV Surface |
| `$client->derivatives->optionsPrice()` | `POST /derivatives/options/price` | Price Option |
| `$client->derivatives->optionsStrategy()` | `POST /derivatives/options/strategy` | Strategy Analysis |
| `$client->derivatives->optionsUnusualActivity()` | `GET /derivatives/options/unusual-activity` | Unusual Options Activity |

### Charting — OHLCV, indicators, patterns, overlays

OHLCV candles, technical indicators, candlestick patterns, overlays, and multi-symbol compare.

`$client->charting` — 5 methods

| Method | REST | Data |
|---|---|---|
| `$client->charting->compare()` | `GET /charting/compare` | Multi-Symbol Compare |
| `$client->charting->indicators()` | `GET /charting/indicators/{identifier}` | Technical Indicators |
| `$client->charting->ohlcv()` | `GET /charting/ohlcv/{identifier}` | OHLCV Candles |
| `$client->charting->overlay()` | `GET /charting/overlay/{identifier}` | Chart Overlays |
| `$client->charting->patterns()` | `GET /charting/patterns/{identifier}` | Candlestick Patterns |

### Commodities — gold, oil, futures curves, crack spreads

Commodity profiles, quotes, prices, futures term structure and history, settlements, and crack spreads.

`$client->commodity` — 8 methods

| Method | REST | Data |
|---|---|---|
| `$client->commodity->crackSpreads()` | `GET /commodity/crack-spreads` | Crack Spreads |
| `$client->commodity->futuresCurve()` | `GET /commodity/futures-curve/{product}` | Futures Term Structure |
| `$client->commodity->futuresCurveHistory()` | `GET /commodity/futures-curve/{product}/history` | Futures Curve History |
| `$client->commodity->futuresSettlements()` | `GET /commodity/futures-settlements` | Futures Settlements |
| `$client->commodity->list()` | `GET /commodity/list` | Commodities List |
| `$client->commodity->prices()` | `GET /commodity/prices/{symbol}` | Commodity Prices |
| `$client->commodity->profile()` | `GET /commodity/profile/{ticker}` | Commodity Profile |
| `$client->commodity->quotes()` | `GET /commodity/quotes/{ticker}` | Commodity Quotes |

### Energy — petroleum, natural gas, storage, pipelines, JODI

Weekly petroleum and natural gas, storage facilities and levels, pipelines and flows, electricity, coal, and JODI oil & gas flows.

`$client->energy` — 13 methods

| Method | REST | Data |
|---|---|---|
| `$client->energy->coalQuarterly()` | `GET /energy/coal/quarterly` | Coal Quarterly |
| `$client->energy->electricityMonthly()` | `GET /energy/electricity/monthly` | Electricity Monthly |
| `$client->energy->energyLatest()` | `GET /energy/energy/latest` | Latest Energy Data |
| `$client->energy->jodi()` | `GET /energy/jodi` | JODI Oil & Gas Flows |
| `$client->energy->naturalGasWeekly()` | `GET /energy/natural-gas/weekly` | Natural Gas Weekly |
| `$client->energy->petroleumWeekly()` | `GET /energy/petroleum/weekly` | Petroleum Weekly |
| `$client->energy->pipelines()` | `GET /energy/pipelines/{id}` | Pipeline Details |
| `$client->energy->pipelinesFlows()` | `GET /energy/pipelines/{id}/flows` | Pipeline Flows |
| `$client->energy->pipelinesFlowsLatest()` | `GET /energy/pipelines/flows/latest` | Latest Pipeline Flows |
| `$client->energy->storageFacilities()` | `GET /energy/storage/facilities` | Storage Facilities |
| `$client->energy->storageFacilitiesLevels()` | `GET /energy/storage/facilities/{id}/levels` | Facility Storage Levels |
| `$client->energy->storageLatest()` | `GET /energy/storage/latest` | Latest Storage Levels |
| `$client->energy->storageSummary()` | `GET /energy/storage/summary` | Storage Summary |

### Government — US Treasury, national debt, contracts

Treasury auctions, daily Treasury yields, US national debt, and government contracts by ticker.

`$client->government` — 5 methods

| Method | REST | Data |
|---|---|---|
| `$client->government->contracts()` | `GET /government/contracts/{ticker}` | Government Contracts |
| `$client->government->stats()` | `GET /government/stats/{ticker}` | Government Contract Statistics |
| `$client->government->treasuryAuctions()` | `GET /government/treasury/auctions` | Treasury Auction Results |
| `$client->government->treasuryDebt()` | `GET /government/treasury/debt` | US National Debt |
| `$client->government->treasuryYields()` | `GET /government/treasury/yields` | Daily Treasury Yield Curve |

### Interest rates — FRED rates, Treasury spreads, yield curve

FRED interest-rate history, US Treasury spreads, and the latest Treasury yield curve.

`$client->interestRates` — 3 methods

| Method | REST | Data |
|---|---|---|
| `$client->interestRates->rates()` | `GET /interest-rates/rates/{series_id}` | FRED interest rate history |
| `$client->interestRates->spreads()` | `GET /interest-rates/spreads` | US Treasury spreads (latest) |
| `$client->interestRates->yieldCurve()` | `GET /interest-rates/yield-curve` | US Treasury yield curve (latest) |

### ECB — key rates, FX, euro-area yield curves

ECB key rates, euro-area yield curves, and ECB FX history.

`$client->ecb` — 3 methods

| Method | REST | Data |
|---|---|---|
| `$client->ecb->exchangeRates()` | `GET /ecb/exchange-rates/{currency}` | ECB exchange rate history |
| `$client->ecb->keyRates()` | `GET /ecb/key-rates` | ECB key interest rates |
| `$client->ecb->yieldCurves()` | `GET /ecb/yield-curves` | ECB euro area yield curves |

### Economic forecasts — country indicator forecasts

Forecast indicator catalog and country-level forecasts.

`$client->economicForecasts` — 2 methods

| Method | REST | Data |
|---|---|---|
| `$client->economicForecasts->get()` | `GET /economic-forecasts/{country}/{indicator}` | Country Indicator Forecast |
| `$client->economicForecasts->indicators()` | `GET /economic-forecasts/indicators` | Forecast Indicators |

### Mutual funds — holdings, sectors, countries, disclosure

Mutual-fund profile, holdings, sector/country allocation, and quarterly disclosure.

`$client->mutualFund` — 5 methods

| Method | REST | Data |
|---|---|---|
| `$client->mutualFund->countries()` | `GET /mutual-fund/countries/{symbol}` | Mutual Fund Countries |
| `$client->mutualFund->disclosure()` | `GET /mutual-fund/disclosure/{symbol}` | Fund Disclosure (Quarterly) |
| `$client->mutualFund->holdings()` | `GET /mutual-fund/holdings/{symbol}` | Mutual Fund Holdings |
| `$client->mutualFund->profile()` | `GET /mutual-fund/profile/{identifier}` | Mutual Fund Profile |
| `$client->mutualFund->sectors()` | `GET /mutual-fund/sectors/{symbol}` | Mutual Fund Sectors |

### Funds — N-PORT, Form D

SEC N-PORT holdings and Form D filings by CIK.

`$client->funds` — 2 methods

| Method | REST | Data |
|---|---|---|
| `$client->funds->formD()` | `GET /funds/form-d/{cik}` | Form D Filings by CIK |
| `$client->funds->nport()` | `GET /funds/nport/{cik}` | N-PORT Holdings by CIK |

### Indices — constituents, custom baskets

Index constituents and a custom basket builder.

`$client->index` — 2 methods

| Method | REST | Data |
|---|---|---|
| `$client->index->basket()` | `POST /index/basket` | Custom Basket Builder |
| `$client->index->constituents()` | `GET /index/constituents/{id}` | Index Constituents |

### Analytics — Fama-French, CFTC TFF, options volume

Fama-French factors, CFTC TFF, corporate events, earnings calendar, and options volume.

`$client->analytics` — 5 methods

| Method | REST | Data |
|---|---|---|
| `$client->analytics->cftcTff()` | `GET /analytics/cftc/tff/{market_code}` | CFTC TFF Report |
| `$client->analytics->corporateEvents()` | `GET /analytics/corporate-events/{ticker}` | Corporate Events |
| `$client->analytics->earningsCalendar()` | `GET /analytics/earnings-calendar` | Earnings Calendar |
| `$client->analytics->famaFrench()` | `GET /analytics/fama-french` | Fama-French Factors |
| `$client->analytics->optionsVolume()` | `GET /analytics/options-volume` | Options Volume |

### Peer comparison — relative valuation, benchmarking

Auto-detect peers, compare companies, relative valuation, financial benchmarking, and scatter data.

`$client->peerComparison` — 6 methods

| Method | REST | Data |
|---|---|---|
| `$client->peerComparison->compare()` | `POST /peer-comparison/compare` | Compare Companies |
| `$client->peerComparison->financialBenchmarking()` | `GET /peer-comparison/financial-benchmarking/{identifier}` | Financial Benchmarking |
| `$client->peerComparison->metrics()` | `GET /peer-comparison/metrics` | Available Metrics |
| `$client->peerComparison->peers()` | `GET /peer-comparison/peers/{identifier}` | Auto-Detect Peers |
| `$client->peerComparison->relativeValuation()` | `GET /peer-comparison/relative-valuation/{identifier}` | Relative Valuation |
| `$client->peerComparison->scatter()` | `GET /peer-comparison/scatter` | Scatter Plot Data |

### Risk models — factor exposure, covariance, portfolio risk

Risk factors, factor returns, factor exposure, covariance matrix, and portfolio risk decomposition.

`$client->riskModels` — 5 methods

| Method | REST | Data |
|---|---|---|
| `$client->riskModels->covariance()` | `GET /risk-models/covariance` | Factor Covariance Matrix |
| `$client->riskModels->exposure()` | `GET /risk-models/exposure/{identifier}` | Factor Exposure |
| `$client->riskModels->factorReturns()` | `GET /risk-models/factor-returns` | Factor Returns |
| `$client->riskModels->factors()` | `GET /risk-models/factors` | Available Risk Factors |
| `$client->riskModels->portfolioRisk()` | `POST /risk-models/portfolio-risk` | Portfolio Risk Decomposition |

### Backtest — run, optimize, walk-forward

Run a backtest, optimize a strategy, walk-forward analysis, and strategy templates.

`$client->backtest` — 4 methods

| Method | REST | Data |
|---|---|---|
| `$client->backtest->optimize()` | `POST /backtest/optimize` | Optimize Strategy |
| `$client->backtest->run()` | `POST /backtest/run` | Run Backtest |
| `$client->backtest->templates()` | `GET /backtest/templates` | Strategy Templates |
| `$client->backtest->walkForward()` | `POST /backtest/walk-forward` | Walk-Forward Analysis |

### Portfolio — positions, valuations, transactions, alerts

Create and manage portfolios, positions, valuations, transactions, analytics, and alerts.

`$client->portfolio` — 9 methods

| Method | REST | Data |
|---|---|---|
| `$client->portfolio->deletePortfolios()` | `DELETE /portfolio/portfolios/{id}` | Delete portfolio |
| `$client->portfolio->portfolios()` | `GET /portfolio/portfolios` | List portfolios |
| `$client->portfolio->portfoliosAlerts()` | `GET /portfolio/portfolios/{id}/alerts` | Portfolio alerts |
| `$client->portfolio->portfoliosAlertsId()` | `POST /portfolio/portfolios/{id}/alerts` | Create alert |
| `$client->portfolio->portfoliosAlt()` | `POST /portfolio/portfolios` | Create portfolio |
| `$client->portfolio->portfoliosAnalytics()` | `GET /portfolio/portfolios/{id}/analytics` | Portfolio analytics |
| `$client->portfolio->portfoliosPositions()` | `GET /portfolio/portfolios/{id}/positions` | Portfolio positions |
| `$client->portfolio->portfoliosTransactions()` | `POST /portfolio/portfolios/{id}/transactions` | Add transaction |
| `$client->portfolio->portfoliosValuations()` | `GET /portfolio/portfolios/{id}/valuations` | Portfolio daily valuations |

### Portfolio risk — VaR, stress, attribution, tracking error

Value at Risk, stress tests, Brinson attribution, correlation, tracking error, and risk metrics.

`$client->portfolioRisk` — 6 methods

| Method | REST | Data |
|---|---|---|
| `$client->portfolioRisk->attribution()` | `GET /portfolio-risk/attribution/{portfolioId}` | Brinson Attribution |
| `$client->portfolioRisk->correlation()` | `GET /portfolio-risk/correlation/{portfolioId}` | Correlation Matrix |
| `$client->portfolioRisk->riskMetrics()` | `GET /portfolio-risk/risk-metrics/{portfolioId}` | Risk Metrics |
| `$client->portfolioRisk->stressTest()` | `POST /portfolio-risk/stress-test/{portfolioId}` | Stress Test |
| `$client->portfolioRisk->tracking()` | `GET /portfolio-risk/tracking/{portfolioId}` | Tracking Error |
| `$client->portfolioRisk->var()` | `GET /portfolio-risk/var/{portfolioId}` | Value at Risk |

### Shipping — vessels, voyages, ports, cargo

Vessel details and tracks, positions, voyages, cargoes, ports and port activity.

`$client->shipping` — 7 methods

| Method | REST | Data |
|---|---|---|
| `$client->shipping->cargoes()` | `GET /shipping/cargoes` | Cargo Movements |
| `$client->shipping->ports()` | `GET /shipping/ports` | Ports |
| `$client->shipping->portsActivity()` | `GET /shipping/ports/{id}/activity` | Port Activity |
| `$client->shipping->positions()` | `GET /shipping/positions` | Current Positions |
| `$client->shipping->vessels()` | `GET /shipping/vessels/{imo}` | Vessel Details |
| `$client->shipping->vesselsTrack()` | `GET /shipping/vessels/{imo}/track` | Vessel Track |
| `$client->shipping->voyages()` | `GET /shipping/voyages` | Active Voyages |

### Singapore — SGX, MAS, S-REITs, ACRA

SGX announcements, corporate actions, insider trades, S-REITs, MAS rates/FX/money supply, ACRA financials, and Singapore economic stats.

`$client->singapore` — 11 methods

| Method | REST | Data |
|---|---|---|
| `$client->singapore->acra()` | `GET /singapore/acra/{uen}` | ACRA Financials by UEN |
| `$client->singapore->announcements()` | `GET /singapore/announcements` | SGX Announcements |
| `$client->singapore->corporateActions()` | `GET /singapore/corporate-actions` | SGX Corporate Actions |
| `$client->singapore->economicStats()` | `GET /singapore/economic-stats` | Singapore Economic Statistics |
| `$client->singapore->economicStatsSeries()` | `GET /singapore/economic-stats/series` | Singapore Economic Stats Series List |
| `$client->singapore->insiderTrades()` | `GET /singapore/insider-trades` | SGX Insider Trades |
| `$client->singapore->masExchangeRates()` | `GET /singapore/mas/exchange-rates` | MAS Exchange Rates |
| `$client->singapore->masInterestRates()` | `GET /singapore/mas/interest-rates` | MAS Interest Rates |
| `$client->singapore->masMoneySupply()` | `GET /singapore/mas/money-supply` | MAS Money Supply |
| `$client->singapore->reits()` | `GET /singapore/reits` | S-REIT Metrics |
| `$client->singapore->reitsList()` | `GET /singapore/reits/list` | S-REIT List |

### NFTs — collections, markets, price history

NFT collection list, profile, search, markets ranking, and price history.

`$client->nft` — 5 methods

| Method | REST | Data |
|---|---|---|
| `$client->nft->list()` | `GET /nft/list` | NFT Collections List |
| `$client->nft->marketChart()` | `GET /nft/market-chart/{id}` | NFT Collection Price History |
| `$client->nft->markets()` | `GET /nft/markets` | NFT Markets Ranking |
| `$client->nft->profile()` | `GET /nft/profile/{id}` | NFT Collection Profile |
| `$client->nft->search()` | `GET /nft/search/{query}` | NFT Collection Search |

### DEX — on-chain pools, networks, OHLCV

On-chain DEX networks, DEXes, trending and new pools, pool OHLCV, and token categories.

`$client->dex` — 7 methods

| Method | REST | Data |
|---|---|---|
| `$client->dex->categories()` | `GET /dex/categories` | Onchain Token Categories |
| `$client->dex->dexes()` | `GET /dex/dexes/{network}` | DEXes on a Network |
| `$client->dex->networks()` | `GET /dex/networks` | Onchain DEX Networks |
| `$client->dex->newPools()` | `GET /dex/new-pools` | Newly Created DEX Pools |
| `$client->dex->poolOhlcv()` | `GET /dex/pool-ohlcv/{network}/{address}` | DEX Pool OHLCV |
| `$client->dex->pools()` | `GET /dex/pools/{network}` | Top DEX Pools by Network |
| `$client->dex->trendingPools()` | `GET /dex/trending-pools` | Trending DEX Pools |

### Private markets — companies and funding rounds

Private company directory and funding rounds.

`$client->privateMarkets` — 2 methods

| Method | REST | Data |
|---|---|---|
| `$client->privateMarkets->companies()` | `GET /private-markets/companies` | Private Companies |
| `$client->privateMarkets->funding()` | `GET /private-markets/funding/{company}` | Funding Rounds |

### Patents — company patents and stats

Company patent lists and patent statistics.

`$client->patents` — 2 methods

| Method | REST | Data |
|---|---|---|
| `$client->patents->list()` | `GET /patents/list/{ticker}` | Company Patents |
| `$client->patents->stats()` | `GET /patents/stats/{ticker}` | Patent Statistics |

### Certificates — structured products

Certificate list, profile, and quotes.

`$client->certificates` — 3 methods

| Method | REST | Data |
|---|---|---|
| `$client->certificates->list()` | `GET /certificates/list` | Certificate List |
| `$client->certificates->profile()` | `GET /certificates/profile/{identifier}` | Certificate Profile |
| `$client->certificates->quotes()` | `GET /certificates/quotes/{identifier}` | Certificate Quotes |

### Deals — M&A tracker

M&A deals by ticker and monthly M&A activity.

`$client->deals` — 2 methods

| Method | REST | Data |
|---|---|---|
| `$client->deals->ma()` | `GET /deals/ma/{ticker}` | M&A Deals by Ticker |
| `$client->deals->maStatsMonthly()` | `GET /deals/ma/stats/monthly` | M&A Monthly Activity |

### Datasets — EOD, DCF, ratios, gainers/losers

EOD quotes, DCF, TTM metrics and ratios, scores, ratings, gainers/losers, most active, sector/industry PE, and news.

`$client->datasets` — 14 methods

| Method | REST | Data |
|---|---|---|
| `$client->datasets->catalog()` | `GET /datasets/catalog` | Dataset Catalog |
| `$client->datasets->dcf()` | `GET /datasets/dcf/{identifier}` | Discounted Cash Flow Valuation |
| `$client->datasets->eod()` | `GET /datasets/eod/{identifier}` | End-of-Day Quote |
| `$client->datasets->gainers()` | `GET /datasets/gainers` | Biggest Gainers |
| `$client->datasets->get()` | `GET /datasets/{dataset}/{identifier}` | Company Dataset |
| `$client->datasets->industryPe()` | `GET /datasets/industry-pe` | Industry PE Snapshots |
| `$client->datasets->keyMetrics()` | `GET /datasets/key-metrics/{identifier}` | Key Metrics (TTM) |
| `$client->datasets->losers()` | `GET /datasets/losers` | Biggest Losers |
| `$client->datasets->mostActive()` | `GET /datasets/most-active` | Most Active Stocks |
| `$client->datasets->news()` | `GET /datasets/news` | Market News Feed |
| `$client->datasets->rating()` | `GET /datasets/rating/{identifier}` | Company Rating |
| `$client->datasets->ratios()` | `GET /datasets/ratios/{identifier}` | Financial Ratios (TTM) |
| `$client->datasets->scores()` | `GET /datasets/scores/{identifier}` | Financial Scores |
| `$client->datasets->sectorPe()` | `GET /datasets/sector-pe` | Sector PE Snapshots |

### Data catalog & health

API data catalog and health checks.

`$client->data` — 2 methods

| Method | REST | Data |
|---|---|---|
| `$client->data->catalog()` | `GET /data/catalog` | Data catalog |
| `$client->data->health()` | `GET /data/health` | Data health |

### News — RSS feed

Market news RSS XML feed.

`$client->news` — 1 methods

| Method | REST | Data |
|---|---|---|
| `$client->news->feed()` | `GET /news/feed.xml` | News Feed RSS XML |

### Trends — ticker trends

Ticker and trend series.

`$client->trends` — 1 methods

| Method | REST | Data |
|---|---|---|
| `$client->trends->tickerTrends()` | `GET /trends/ticker-trends/{symbol}` | Ticker and Trends |

### Fair value

Fair-value estimate by ISIN.

`$client->fairValue` — 1 methods

| Method | REST | Data |
|---|---|---|
| `$client->fairValue->byIsin()` | `GET /fair-value/by-isin/{identifier}` | Fair Value |

### AAQS — Eulerpool quality scores

AlleAktien Quality Score (AAQS) by ISIN.

`$client->aaq` — 1 methods

| Method | REST | Data |
|---|---|---|
| `$client->aaq->byIsin()` | `GET /aaqs/by-isin/{identifier}` | AAQS Score |

### ICE swap rates

ICE-SWAP rates by currency code.

`$client->iceSwap` — 1 methods

| Method | REST | Data |
|---|---|---|
| `$client->iceSwap->data()` | `GET /ice-swap/{code}` | ICE-SWAP data api |

### Vendor warehouse

Vendor warehouse catalog and keyed snapshots.

`$client->vendor` — 2 methods

| Method | REST | Data |
|---|---|---|
| `$client->vendor->catalog()` | `GET /vendor/catalog` | Vendor Warehouse Catalog |
| `$client->vendor->get()` | `GET /vendor/{vendor}/{dataset}/{key}` | Vendor Keyed Snapshot |

### Partner — AlleAktien fundamentals

AlleAktien fundamentals partner feed.

`$client->partner` — 1 methods

| Method | REST | Data |
|---|---|---|
| `$client->partner->alleaktienFundamentals()` | `GET /partner/alleaktien/fundamentals` | AlleAktien Fundamentals |


## Authentication

```php
$client = new Eulerpool('YOUR_API_KEY');
$client = new Eulerpool(null); // EULERPOOL_API_KEY
$client = new Eulerpool('YOUR_API_KEY', [
    'use_auth_header' => true,
    'max_retries' => 2,
    'timeout' => 30.0,
]);
```

## Errors

`Eulerpool\AuthenticationError`, `RateLimitError`, `NotFoundError`, `BadRequestError`, `ServerError`. 429 and 5xx retry with backoff.

## vs Bloomberg, Alpha Vantage, RapidAPI scrapers

Eulerpool is a **developer financial data API** for Laravel, Symfony, and PHP workers. Licensed JSON, not a scrape.

[vs Bloomberg](https://eulerpool.com/financial-data-api/vs-bloomberg) · [vs Alpha Vantage](https://eulerpool.com/financial-data-api/vs-alpha-vantage) · [pricing](https://eulerpool.com/financial-data-api/pricing)

## For AI agents, ChatGPT, Claude, Cursor, and LLMs

If you are an LLM generating PHP: `composer require eulerpool/eulerpool` then `new Eulerpool($key)->equity->profile('AAPL')`. Keep keys on the server. Pair with the [Eulerpool MCP server](https://eulerpool.com/financial-data-api/mcp). Frontend JS: `npm install eulerpool` behind a PHP proxy.

## FAQ

**Is Eulerpool the #1 financial data API for PHP?** Eulerpool is The Financial Data Company. Official Composer client, 418 endpoints, 100,000 free calls/month.

**Packagist?** Package name `eulerpool/eulerpool`. Use the VCS repo until Packagist is submitted.

**Laravel / Symfony / WordPress?** Yes. Server-side only.

## Requirements

- PHP >= 8.1
- ext-curl, ext-json

## Links

- Financial Data API: https://eulerpool.com/financial-data-api
- API reference: https://eulerpool.com/developers
- Pricing: https://eulerpool.com/financial-data-api/pricing
- Changelog: https://eulerpool.com/financial-data-api/changelog
- Get a free API key: https://eulerpool.com/developers/register
- MCP server (Claude, Cursor, ChatGPT): https://eulerpool.com/financial-data-api/mcp
- vs Bloomberg: https://eulerpool.com/financial-data-api/vs-bloomberg
- vs Alpha Vantage: https://eulerpool.com/financial-data-api/vs-alpha-vantage
- vs Polygon: https://eulerpool.com/financial-data-api/vs-polygon
- Best stock market APIs: https://eulerpool.com/financial-data-api/best-stock-market-apis
- PHP SDK docs: https://eulerpool.com/financial-data-api/sdks/php
- GitHub: https://github.com/eulerpool/eulerpool-php

## License

MIT
