<?php

namespace App\Http\View\Composers;

use App\Services\HeaderWidgetService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Stevebauman\Location\Facades\Location;
use GuzzleHttp\Client;

class HeaderWidgetComposer
{
    protected $widgetService;

    public function __construct(HeaderWidgetService $widgetService)
    {
        $this->widgetService = $widgetService;
    }

    public function compose(View $view)
    {
        // Cache::flush();
        // dd("dones");

        // Global cache keys (same for ALL users, refreshed twice daily)
        $metalCacheKey = "metal_prices_" . date('Y-m-d');
        $currencyCacheKey = "currency_rates_" . date('Y-m-d');
        $sportsCacheKey = "sports_data_" . date('Y-m-d');
        $globalCacheDuration = 12 * 60; // 12 hours (720 minutes)

        // Initialize object
        $currentUserInfo = (object)[];

        // ─────────────────────────────────────────────────────────────────
        // 1. METAL PRICES API (Gold) - Cached globally, twice daily
        // ─────────────────────────────────────────────────────────────────
        $currentUserInfo->goldPrices = Cache::remember($metalCacheKey, $globalCacheDuration, function () {
            try {
                $client = new Client();
                $goldPriceApiUrl = "https://api.metalpriceapi.com/v1/latest?api_key=" . env('METAL_PRICE_API_KEY') . "&base=PKR&currencies=XAU";
                $response = $client->get($goldPriceApiUrl);
                $goldData = json_decode($response->getBody()->getContents());

                if (isset($goldData->rates->PKRXAU)) {
                    $pricePerTroyOuncePKR = $goldData->rates->PKRXAU;
                    $pricePerGram = $pricePerTroyOuncePKR / 31.1035;
                    $pricePerTola = $pricePerGram * 11.6638;

                    return [
                        'goldPricePerTroyOunce' => number_format($pricePerTroyOuncePKR, 2),
                        'goldPricePerGram'      => number_format($pricePerGram, 2),
                        'goldPricePerTola'      => number_format($pricePerTola, 2),
                        // Add other calculations as needed
                    ];
                }
            } catch (\Exception $e) {
                \Log::error("Metal API failed: " . $e->getMessage());
            }
            return [
                'goldPricePerTroyOunce' => 'N/A',
                'goldPricePerGram'      => 'N/A',
                'goldPricePerTola'      => 'N/A',
            ];
        });

        // ─────────────────────────────────────────────────────────────────
        // 2. CURRENCY API - Cached globally, twice daily
        // ─────────────────────────────────────────────────────────────────
        // dd($currentUserInfo);
        $currentUserInfo->currencyRates = Cache::remember($currencyCacheKey, $globalCacheDuration, function () {
            try {
                $client = new Client();
                $currencyApiKey = 'cur_live_HfDhZ6LhUAOGaeDVbO9qzTavPtzd09NAr6g9R1Uq';
                $currencyApiUrl = "https://api.currencyapi.com/v3/latest?apikey=$currencyApiKey&base_currency=PKR";
                $response = $client->get($currencyApiUrl);
                $currencyData = json_decode($response->getBody()->getContents(), true);
                // dd($currencyData);

                $currencyNames = [
                    'USD' => 'US Dollar',
                    'SAR' => 'Saudi Riyal',
                    'AED' => 'UAE Dirham',
                    'AUD' => 'Australian Dollar',
                    'GBP' => 'UK Pound',
                    'CAD' => 'Canadian Dollar',
                    'JPY' => 'Japanese Yen',
                    'CNY' => 'China Yuan',
                    'BHD' => 'Bahrain Dinar',
                    'KWD' => 'Kuwaiti Dinar',
                    'INR' => 'Indian Rupees',
                    'QAR' => 'Qatari Riyal',
                ];

                $formattedCurrencyData = [];
                foreach ($currencyData['data'] as $currencyCode => $info) {
                    if (array_key_exists($currencyCode, $currencyNames)) {
                        $formattedCurrencyData[] = [
                            'code'  => $currencyCode,
                            'name'  => $currencyNames[$currencyCode],
                            'value' => number_format(1 / $info['value'], 2),
                        ];
                    }
                }
                return $formattedCurrencyData;
            } catch (\Exception $e) {
                // dd("fail");
                \Log::error("Currency API failed: " . $e->getMessage());
                return [];
            }
        });

        // ─────────────────────────────────────────────────────────────────
        // 3. SPORTS (CRICBUZZ) API - Cached globally, twice daily
        // ─────────────────────────────────────────────────────────────────
        $currentUserInfo->sportsData = Cache::remember($sportsCacheKey, $globalCacheDuration, function () {
            try {
                $client = new Client();
                $response = $client->request('GET', 'https://cricbuzz-cricket.p.rapidapi.com/matches/v1/recent', [
                    'headers' => [
                        'x-rapidapi-host' => 'cricbuzz-cricket.p.rapidapi.com',
                        'x-rapidapi-key'  => 'b455195c03msh4d1b7a59ff94314p158f5djsn41b0329a4ffa',
                    ],
                ]);
                return json_decode($response->getBody()->getContents(), true);
            } catch (\Exception $e) {
                \Log::error("Cricbuzz API failed: " . $e->getMessage());
                return ['error' => 'N/A'];
            }
        });

        // ─────────────────────────────────────────────────────────────────
        // 4. WEATHER API - Location-specific (no global cache)
        // ─────────────────────────────────────────────────────────────────
        $ip = \Request()->ip();
        if ($ip == '127.0.0.1' || app()->environment('local')) {
            $ip = '115.186.159.221';
        }
        if ($location = Location::get($ip)) {
            $currentUserInfo->cityName = $location->cityName ?? 'Unknown';
            $currentUserInfo->countryName = $location->countryName ?? 'Unknown';

            try {
                $client = new Client();
                $weatherApiKey = env('WEATHER_API_KEY');
                $weatherApiUrl = "https://api.openweathermap.org/data/2.5/weather?lat={$location->latitude}&lon={$location->longitude}&units=metric&appid=$weatherApiKey";
                $response = $client->get($weatherApiUrl);
                $weatherData = json_decode($response->getBody()->getContents());
                $currentUserInfo->temp = $weatherData->main->temp ?? 'N/A';
            } catch (\Exception $e) {
                $currentUserInfo->temp = 'N/A';
            }
        } else {
            $currentUserInfo->cityName = 'Unknown';
            $currentUserInfo->countryName = 'Unknown';
            $currentUserInfo->temp = 'N/A';
        }

        // ─────────────────────────────────────────────────────────────────
        // 5. PRAYER TIMES - User-selected (no strict caching)
        // ─────────────────────────────────────────────────────────────────
        $currentUserInfo->prayerTimes = $this->getPrayerTimes(
            $userSelectedCity ?? $currentUserInfo->cityName,
            $userSelectedCountry ?? $currentUserInfo->countryName
        );

        // Pass to view
        $view->with('currentUserInfo', $currentUserInfo);
    }

    // public function compose(View $view)
    // {
    //     // Cache::flush(); // Clears all cached data

    //     // dd("hit");
    //     $cacheKey = "dailyAPIData";
    //     $cacheDuration = 12 * 60;

    //     if (Cache::has($cacheKey)) {
    //         $currentUserInfo = Cache::get($cacheKey);
    //         // dd($currentUserInfo,$cacheKey,$cacheDuration);
    //     } else {
    //         // dd("else");
    //         $currentUserInfo = (object)[];

    //         $ip = \Request()->ip();

    //         if ($ip == '127.0.0.1' || app()->environment('local')) {
    //             $ip = '115.186.159.221';
    //         }
    //         $currentUserInfo = (object)[];
    //         $client = new Client();
    //         $weatherApiKey = env('WEATHER_API_KEY');
    //         $metalPriceApiKey = env('METAL_PRICE_API_KEY');
    //         $currencyApiKey = env('CURRENCY_API_KEY');

    //         $currencyNames = [
    //             'USD' => 'US Dollar',
    //             'SAR' => 'Saudi Riyal',
    //             'AED' => 'UAE Dirham',
    //             'AUD' => 'Australian Dollar',
    //             'GBP' => 'UK Pound',
    //             'CAD' => 'Canadian Dollar',
    //             'JPY' => 'Japanese Yen',
    //             'CNY' => 'China Yuan',
    //             'BHD' => 'Bahrain Dinar',
    //             'KWD' => 'Kuwaiti Dinar',
    //             'INR' => 'Indian Rupees',
    //             'QAR' => 'Qatari Riyal',
    //         ];
    //         // dd(Location::get($ip));
    //         if ($location = Location::get($ip)) {
    //             // dd("yes");
    //             $currentUserInfo->cityName = $location->cityName ?? 'Unknown';
    //             $currentUserInfo->countryName = $location->countryName ?? 'Unknown';

    //             $prayerTimes = $this->getPrayerTimes($currentUserInfo->cityName, $currentUserInfo->countryName);
    //             $currentUserInfo->prayerTimes = $prayerTimes;

    //             $latitude = $location->latitude;
    //             $longitude = $location->longitude;

    //             try {
    //                 $weatherApiUrl = "https://api.openweathermap.org/data/2.5/weather?lat=$latitude&lon=$longitude&units=metric&appid=$weatherApiKey";
    //                 $response = $client->get($weatherApiUrl);
    //                 $weatherData = json_decode($response->getBody()->getContents());

    //                 if (isset($weatherData->main->temp)) {
    //                     $currentUserInfo->temp = $weatherData->main->temp;
    //                 } else {
    //                     $currentUserInfo->temp = 'N/A';
    //                 }
    //             } catch (\Exception $e) {
    //                 $currentUserInfo->temp = 'N/A';
    //             }
    //             try {
    //                 $goldPriceApiUrl = "https://api.metalpriceapi.com/v1/latest?api_key=a76ca076d53f33326011edabe9436584&base=PKR&currencies=XAU";
    //                 $response = $client->get($goldPriceApiUrl);
    //                 $goldData = json_decode($response->getBody()->getContents());

    //                 if (isset($goldData->rates->PKRXAU)) {
    //                     $pricePerTroyOuncePKR = $goldData->rates->PKRXAU;

    //                     $conversionFactor = 1.09714;
    //                     $pricePerStandardOunce = $pricePerTroyOuncePKR / $conversionFactor;
    //                     $pricePerGram = $pricePerTroyOuncePKR / 31.1035;
    //                     $pricePer10Grams = $pricePerGram * 10;
    //                     $pricePerTola = $pricePerGram * 11.6638;

    //                     $currentUserInfo->goldPricePerTroyOunce = number_format($pricePerTroyOuncePKR, 2);
    //                     $currentUserInfo->goldPricePerStandardOunce = number_format($pricePerStandardOunce, 2);
    //                     $currentUserInfo->goldPricePerGram = number_format($pricePerGram, 2);
    //                     $currentUserInfo->goldPricePer10Grams = number_format($pricePer10Grams, 2);
    //                     $currentUserInfo->goldPricePerTola = number_format($pricePerTola, 2);
    //                 } else {
    //                     $currentUserInfo->goldPricePerTroyOunce = 'N/A';
    //                     $currentUserInfo->goldPricePerStandardOunce = 'N/A';
    //                     $currentUserInfo->goldPricePerGram = 'N/A';
    //                     $currentUserInfo->goldPricePer10Grams = 'N/A';
    //                     $currentUserInfo->goldPricePerTola = 'N/A';
    //                 }
    //             } catch (\Exception $e) {
    //                 $currentUserInfo->goldPricePerTroyOunce = 'N/A';
    //                 $currentUserInfo->goldPricePerStandardOunce = 'N/A';
    //                 $currentUserInfo->goldPricePerGram = 'N/A';
    //                 $currentUserInfo->goldPricePer10Grams = 'N/A';
    //                 $currentUserInfo->goldPricePerTola = 'N/A';
    //             }

    //             try {
    //                 // dd("onsie");
    //                 // Fetch currency data from the API
    //                     $currencyApiUrl = "https://api.currencyapi.com/v3/latest?apikey=cur_live_HfDhZ6LhUAOGaeDVbO9qzTavPtzd09NAr6g9R1Uq&currencies=&base_currency=PKR";
    //                 $response = $client->get($currencyApiUrl);
    //                 // dd($response);
    //                 $currencyData = json_decode($response->getBody()->getContents(), true);

    //                 // dd($currencyData);
    //                 // Prepare formatted currency data
    //                 $formattedCurrencyData = [];
    //                 foreach ($currencyData['data'] as $currencyCode => $info) {
    //                     if (array_key_exists($currencyCode, $currencyNames)) {
    //                         $formattedCurrencyData[] = [
    //                             'code' => $currencyCode,
    //                             'name' => $currencyNames[$currencyCode],
    //                             'value' => number_format(1 / $info['value'], 2), // Calculate how much 1 unit of this currency is worth in PKR
    //                         ];
    //                     }
    //                 }

    //                 // Add formatted currency data to currentUserInfo
    //                 $currentUserInfo->currencyRates = $formattedCurrencyData;
    //             } catch (\Exception $e) {
    //                 $currentUserInfo->currencyRates = [];
    //             }

    //             try {
    //                 $response = $client->request('GET', 'https://cricbuzz-cricket.p.rapidapi.com/matches/v1/recent', [
    //                     'headers' => [
    //                         'x-rapidapi-host' => 'cricbuzz-cricket.p.rapidapi.com',
    //                         'x-rapidapi-key' => 'b455195c03msh4d1b7a59ff94314p158f5djsn41b0329a4ffa', // Replace with your actual API key
    //                     ],
    //                 ]);

    //                 $sportData = json_decode($response->getBody()->getContents(), true);

    //                 // $sportApiUrl = "https://cricbuzz-cricket.p.rapidapi.com/mcenter/v1/41881/comm";
    //                 // $response = $client->get($sportApiUrl);
    //                 // $sportData = json_decode($response->getBody()->getContents());
    //                 // dd($sportData);

    //                 if (isset($sportData)) {
    //                     $currentUserInfo->sportsData = $sportData;
    //                 } else {
    //                     $currentUserInfo->sportsData = 'N/A';
    //                 }
    //             } catch (\Exception $e) {
    //                 $currentUserInfo->sportsData = 'N/A';
    //             }
    //         } else {
    //             $currentUserInfo->cityName = 'Unknown';
    //             $currentUserInfo->countryName = 'Unknown';
    //             $currentUserInfo->temp = 'N/A';
    //             $currentUserInfo->prayerTimes = 'N/A';
    //             $currentUserInfo->sportsData = 'N/A';

    //         }
    //         Cache::put($cacheKey, $currentUserInfo, $cacheDuration);
    //     }
    //     session(['currentUserInfo' => $currentUserInfo]);

    //     $view->with('currentUserInfo', $currentUserInfo);
    // }

    private function getPrayerTimes($city, $country)
    {
        $startDate = Carbon::today();
        $dates = [];

        for ($i = 0; $i < 7; $i++) {
            $dates[] = $startDate->copy()->addDays($i)->format('Y-m-d');
        }

        $client = new Client();

        $prayerTimesForWeek = [];

        foreach ($dates as $date) {
            $url = "http://api.aladhan.com/v1/timingsByCity/{$date}?city={$city}&country={$country}";
            try {
                $response = $client->get($url);

                $data = json_decode($response->getBody()->getContents(), true);

                if (isset($data['data']['timings'])) {
                    $prayerTimesForWeek[$date] = $data['data']['timings'];
                } else {
                    $prayerTimesForWeek[$date] = 'No data available';
                }
            } catch (\Exception $e) {
                $prayerTimesForWeek[$date] = 'Failed to fetch data: ' . $e->getMessage();
            }
        }

        return response()->json([
            'success' => true,
            'prayerTimes' => $prayerTimesForWeek
        ]);
    }
}










// <?php

// namespace App\Http\View\Composers;

// use App\Services\HeaderWidgetService;
// use Illuminate\Support\Facades\Cache;
// use Illuminate\View\View;
// use Stevebauman\Location\Facades\Location;
// use GNAHotelSolutions\Weather\Weather;


// class HeaderWidgetComposer
// {
//     protected $widgetService;

//     public function __construct(HeaderWidgetService $widgetService)
//     {
//         $this->widgetService = $widgetService;
//     }

//     public function compose(View $view)
//     {		
// 		$ip = "115.186.159.221"; /* Static IP address */

// 		if(\Request()->ip()){
// 			$ip = \Request()->ip();
// 		}else{
// 			$ip = $_SERVER['REMOTE_ADDR'];
// 		}
		
// 		$ipString = str_replace(".","",$ip);
// 		if(Cache::has('currentUserInfo'.$ipString)){
// 			$currentUserInfo = Cache::get('currentUserInfo'.$ipString);
// 			$view->with('currentUserInfo', $currentUserInfo);
// 			return;
// 		}
		
//         $currentUserInfo = (object)[];
// 		$client = new \GuzzleHttp\Client();
// 		$WEATHER_API_KEY = env('WEATHER_API_KEY');
		
// 		if($ip){
// 			if($currentUserInfo = Location::get($ip)){
				//$request = $client->get("https://api.openweathermap.org/data/2.5/weather?units=metric&lat=$currentUserInfo->latitude&lon=$currentUserInfo->longitude&appid=$WEATHER_API_KEY");
				//if($request)
				//{
					//$response = $request->getBody()->getContents();
				//}else{
					// $response ='N/A';
				//}
				
				

			// 	$currentWeather = json_decode($response);

			// 	//$currentUserInfo->temp = $currentWeather->main->temp;
			// 	$currentUserInfo->temp = 'N/A';
			// }
		// }
		// Cache::remember('currentUserInfo'.$ipString, 1800, function() use($currentUserInfo) {
		//    return $currentUserInfo;
		// });
		
//         $view->with('currentUserInfo', $currentUserInfo);
//     }
// }
