<?php

namespace Eulerpool\Resources;

use Eulerpool\HttpClient;

class CryptoExtended
{
    public function __construct(private HttpClient $client)
    {
    }

    /** Crypto Analysis Summary API */
    public function analysis(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/analysis/' . rawurlencode($symbol), $params);
    }

    /** Asset Platforms (Blockchains) API */
    public function assetPlatforms(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/asset-platforms', $params);
    }

    /** Bridge Volumes API */
    public function bridgeVolumes(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/bridge-volumes', $params);
    }

    /** BTC Exchange Rates API */
    public function btcExchangeRates(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/btc-exchange-rates', $params);
    }

    /** Crypto OHLCV Candles API */
    public function candles(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/candles/' . rawurlencode($symbol), $params);
    }

    /** Crypto Categories API */
    public function categories(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/categories', $params);
    }

    /** Chain TVL API */
    public function chainTvl(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/chain-tvl', $params);
    }

    /** Coin Tickers API */
    public function coinTickers(string $coinId, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/coin-tickers/' . rawurlencode($coinId), $params);
    }

    /** DeFi Protocol Stats API */
    public function defi(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/defi/' . rawurlencode($symbol), $params);
    }

    /** DeFi Fees & Revenue API */
    public function defiFees(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/defi-fees', $params);
    }

    /** DeFi Protocols List API */
    public function defiProtocols(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/defi-protocols', $params);
    }

    /** DeFi Yields API */
    public function defiYields(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/defi-yields', $params);
    }

    /** Crypto Derivatives API */
    public function derivatives(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/derivatives/' . rawurlencode($symbol), $params);
    }

    /** Derivatives Exchanges API */
    public function derivativesExchanges(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/derivatives-exchanges', $params);
    }

    /** Derivatives Tickers API */
    public function derivativesTickers(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/derivatives-tickers', $params);
    }

    /** DEX Volumes API */
    public function dexVolumes(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/dex-volumes', $params);
    }

    /** Exchange Listings for a Coin */
    public function exchangeListings(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/exchange-listings/' . rawurlencode($symbol), $params);
    }

    /** Exchange Trading Pairs */
    public function exchangeTickers(string $exchangeId, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/exchange-tickers/' . rawurlencode($exchangeId), $params);
    }

    /** Exchange Volume History API */
    public function exchangeVolume(string $exchangeId, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/exchange-volume/' . rawurlencode($exchangeId), $params);
    }

    /** Crypto Exchanges Directory */
    public function exchanges(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/exchanges', $params);
    }

    /** Crypto FAQ Content */
    public function faq(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/faq/' . rawurlencode($symbol), $params);
    }

    /** Crypto Fear & Greed History API */
    public function fearGreedHistory(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/fear-greed-history', $params);
    }

    /** Crypto Funding Rates API */
    public function fundingRates(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/funding-rates/' . rawurlencode($symbol), $params);
    }

    /** Global Crypto Market Data API */
    public function global_(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/global', $params);
    }

    /** Crypto Intraday Quotes API */
    public function intraday(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/intraday/' . rawurlencode($symbol), $params);
    }

    /** Crypto Liquidation Events */
    public function liquidations(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/liquidations/' . rawurlencode($symbol), $params);
    }

    /** Crypto Market Overview API */
    public function marketOverview(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/market-overview', $params);
    }

    /** Newly Listed Cryptocurrencies API */
    public function newlyListed(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/newly-listed', $params);
    }

    /** Crypto News Feed */
    public function newsFeed(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/news-feed', $params);
    }

    /** On-Chain Metrics API */
    public function onchain(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/onchain/' . rawurlencode($symbol), $params);
    }

    /** Crypto Open Interest API */
    public function openInterest(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/open-interest/' . rawurlencode($symbol), $params);
    }

    /** Public Treasury Holdings API */
    public function publicTreasury(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/public-treasury', $params);
    }

    /** Stablecoin Supply History API */
    public function stablecoinSupply(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/stablecoin-supply', $params);
    }

    /** Stablecoin Market Caps API */
    public function stablecoins(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/stablecoins', $params);
    }

    /** Crypto Supply Breakdown */
    public function supplyBreakdown(string $symbol, array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/supply-breakdown/' . rawurlencode($symbol), $params);
    }

    /** Binance Symbol Map API */
    public function symbolMap(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/symbol-map', $params);
    }

    /** Top Cryptocurrencies API */
    public function topCoins(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/top-coins', $params);
    }

    /** Crypto Top Movers API */
    public function topMovers(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/top-movers', $params);
    }

    /** Trending Cryptocurrencies API */
    public function trending(array $params = []): mixed
    {
        return $this->client->get('/crypto-extended/trending', $params);
    }
}
