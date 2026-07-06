<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Scheb\YahooFinanceApi\ApiClientFactory;

class YahooFinanceController extends Controller
{
    private $yahooFinanceApiClient;

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->yahooFinanceApiClient = ApiClientFactory::createApiClient();
    }

    /**
     * Display the specified resource.
     */
    public function show() 
    {
        $stocks = Stock::where('sector', 'Information Technology')->take(10)->get();
        foreach ($stocks as $stock) {
            echo __('The stock :symbol quote is: ', ['symbol' => $stock->symbol]) . json_encode($this->yahooFinanceApiClient->getQuote($stock->symbol)) . PHP_EOL;
		}
    }
}
