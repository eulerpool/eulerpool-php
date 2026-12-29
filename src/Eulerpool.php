<?php

namespace Eulerpool;

use Eulerpool\Resources\Aaq;
use Eulerpool\Resources\Alternative;
use Eulerpool\Resources\Analytics;
use Eulerpool\Resources\Backtest;
use Eulerpool\Resources\Bonds;
use Eulerpool\Resources\Calendar;
use Eulerpool\Resources\Certificates;
use Eulerpool\Resources\Charting;
use Eulerpool\Resources\Commodity;
use Eulerpool\Resources\Crypto;
use Eulerpool\Resources\CryptoExtended;
use Eulerpool\Resources\Data;
use Eulerpool\Resources\Datasets;
use Eulerpool\Resources\Deals;
use Eulerpool\Resources\Derivatives;
use Eulerpool\Resources\Dex;
use Eulerpool\Resources\EarningCalls;
use Eulerpool\Resources\Ecb;
use Eulerpool\Resources\EconomicForecasts;
use Eulerpool\Resources\Energy;
use Eulerpool\Resources\Equity;
use Eulerpool\Resources\EquityExtended;
use Eulerpool\Resources\Etf;
use Eulerpool\Resources\FairValue;
use Eulerpool\Resources\FixedIncome;
use Eulerpool\Resources\Forex;
use Eulerpool\Resources\Fundamentals;
use Eulerpool\Resources\Funds;
use Eulerpool\Resources\Government;
use Eulerpool\Resources\IceSwap;
use Eulerpool\Resources\Identifiers;
use Eulerpool\Resources\Index;
use Eulerpool\Resources\Institutional;
use Eulerpool\Resources\InterestRates;
use Eulerpool\Resources\Macro;
use Eulerpool\Resources\Market;
use Eulerpool\Resources\MutualFund;
use Eulerpool\Resources\News;
use Eulerpool\Resources\Nft;
use Eulerpool\Resources\Partner;
use Eulerpool\Resources\Patents;
use Eulerpool\Resources\PeerComparison;
use Eulerpool\Resources\Portfolio;
use Eulerpool\Resources\PortfolioRisk;
use Eulerpool\Resources\PrivateMarkets;
use Eulerpool\Resources\Research;
use Eulerpool\Resources\RiskModels;
use Eulerpool\Resources\Screener;
use Eulerpool\Resources\Sentiment;
use Eulerpool\Resources\Shipping;
use Eulerpool\Resources\Singapore;
use Eulerpool\Resources\Transcripts;
use Eulerpool\Resources\Trends;
use Eulerpool\Resources\Vendor;

class Eulerpool
{
    private HttpClient $http;
    public Aaq $aaq;
    public Alternative $alternative;
    public Analytics $analytics;
    public Backtest $backtest;
    public Bonds $bonds;
    public Calendar $calendar;
    public Certificates $certificates;
    public Charting $charting;
    public Commodity $commodity;
    public Crypto $crypto;
    public CryptoExtended $cryptoExtended;
    public Data $data;
    public Datasets $datasets;
    public Deals $deals;
    public Derivatives $derivatives;
    public Dex $dex;
    public EarningCalls $earningCalls;
    public Ecb $ecb;
    public EconomicForecasts $economicForecasts;
    public Energy $energy;
    public Equity $equity;
    public EquityExtended $equityExtended;
    public Etf $etf;
    public FairValue $fairValue;
    public FixedIncome $fixedIncome;
    public Forex $forex;
    public Fundamentals $fundamentals;
    public Funds $funds;
    public Government $government;
    public IceSwap $iceSwap;
    public Identifiers $identifiers;
    public Index $index;
    public Institutional $institutional;
    public InterestRates $interestRates;
    public Macro $macro;
    public Market $market;
    public MutualFund $mutualFund;
    public News $news;
    public Nft $nft;
    public Partner $partner;
    public Patents $patents;
    public PeerComparison $peerComparison;
    public Portfolio $portfolio;
    public PortfolioRisk $portfolioRisk;
    public PrivateMarkets $privateMarkets;
    public Research $research;
    public RiskModels $riskModels;
    public Screener $screener;
    public Sentiment $sentiment;
    public Shipping $shipping;
    public Singapore $singapore;
    public Transcripts $transcripts;
    public Trends $trends;
    public Vendor $vendor;
    public Aaq $aaqs;

    public function __construct(?string $apiKey = null, array $options = [])
    {
        $key = $apiKey ?: getenv('EULERPOOL_API_KEY') ?: null;
        if (!$key) {
            throw new AuthenticationError(
                'Pass an API key or set EULERPOOL_API_KEY. Get a free key at https://eulerpool.com/developers/register'
            );
        }
        $http = new HttpClient($key, $options);
        $this->http = $http;
        $this->aaq = new Aaq($http);
        $this->alternative = new Alternative($http);
        $this->analytics = new Analytics($http);
        $this->backtest = new Backtest($http);
        $this->bonds = new Bonds($http);
        $this->calendar = new Calendar($http);
        $this->certificates = new Certificates($http);
        $this->charting = new Charting($http);
        $this->commodity = new Commodity($http);
        $this->crypto = new Crypto($http);
        $this->cryptoExtended = new CryptoExtended($http);
        $this->data = new Data($http);
        $this->datasets = new Datasets($http);
        $this->deals = new Deals($http);
        $this->derivatives = new Derivatives($http);
        $this->dex = new Dex($http);
        $this->earningCalls = new EarningCalls($http);
        $this->ecb = new Ecb($http);
        $this->economicForecasts = new EconomicForecasts($http);
        $this->energy = new Energy($http);
        $this->equity = new Equity($http);
        $this->equityExtended = new EquityExtended($http);
        $this->etf = new Etf($http);
        $this->fairValue = new FairValue($http);
        $this->fixedIncome = new FixedIncome($http);
        $this->forex = new Forex($http);
        $this->fundamentals = new Fundamentals($http);
        $this->funds = new Funds($http);
        $this->government = new Government($http);
        $this->iceSwap = new IceSwap($http);
        $this->identifiers = new Identifiers($http);
        $this->index = new Index($http);
        $this->institutional = new Institutional($http);
        $this->interestRates = new InterestRates($http);
        $this->macro = new Macro($http);
        $this->market = new Market($http);
        $this->mutualFund = new MutualFund($http);
        $this->news = new News($http);
        $this->nft = new Nft($http);
        $this->partner = new Partner($http);
        $this->patents = new Patents($http);
        $this->peerComparison = new PeerComparison($http);
        $this->portfolio = new Portfolio($http);
        $this->portfolioRisk = new PortfolioRisk($http);
        $this->privateMarkets = new PrivateMarkets($http);
        $this->research = new Research($http);
        $this->riskModels = new RiskModels($http);
        $this->screener = new Screener($http);
        $this->sentiment = new Sentiment($http);
        $this->shipping = new Shipping($http);
        $this->singapore = new Singapore($http);
        $this->transcripts = new Transcripts($http);
        $this->trends = new Trends($http);
        $this->vendor = new Vendor($http);
        $this->aaqs = $this->aaq;
    }

    public function get(string $path, array $params = []): mixed
    {
        if ($path === '' || $path[0] !== '/') {
            $path = '/' . $path;
        }
        return $this->http->get($path, $params);
    }
}
