<?php

namespace App\Http\View\Composers;

use App\Services\HeaderWidgetService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Stevebauman\Location\Facades\Location;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use App\ApiTracker as ModelsApiTracker;
use App\TwiceDailyApiData;

class HeaderWidgetComposer
{
    protected $widgetService;

    public function __construct(HeaderWidgetService $widgetService)
    {
        $this->widgetService = $widgetService;
    }

    public function compose(View $view)
    {
        $ip = \Request()->ip();


        $dailyCacheKey = "dailyAPIData";
        $dailyCacheDuration = 12 * 60; // 12 hours

        // First try to get data from session to avoid repeated cache checks
        if (session()->has('currentUserInfo')) {
            $currentUserInfo = session('currentUserInfo');
            \Log::info("Retrieved user info from session at: " . now()->toDateTimeString());
            $view->with('currentUserInfo', $currentUserInfo);
            return;
        }

        // Daily data (weather, prayer times)
        if (Cache::has($dailyCacheKey)) {
            $currentUserInfo = Cache::get($dailyCacheKey);
            \Log::info("Retrieved '$dailyCacheKey' from cache at: " . now()->toDateTimeString());
        } else {
            \Log::info("Cache miss for '$dailyCacheKey' at: " . now()->toDateTimeString());
            $ip = \Request()->ip();

            // Default values
            $currentUserInfo = (object)[
                'cityName' => 'Unknown',
                'countryName' => 'Unknown',
                'temp' => 'N/A',
                'prayerTimes' => 'N/A'
            ];

            // Only make API calls if we have a valid IP and location service is available
            if ($ip && $ip !== '127.0.0.1') {
                try {
                    $client = new Client();
                    $weatherApiKey = 'cc89c400dcaae6f9e7bdbd297ab5f17a';

                    if ($location = Location::get($ip)) {
                        $currentUserInfo->cityName = $location->cityName ?? 'Unknown';
                        $currentUserInfo->countryName = $location->countryName ?? 'Unknown';
                        $currentUserInfo->prayerTimes = $this->getPrayerTimes($currentUserInfo->cityName, $currentUserInfo->countryName);

                        $latitude = $location->latitude;
                        $longitude = $location->longitude;

                        // Weather API with timeout to prevent hanging
                        try {
                            $weatherApiUrl = "https://api.openweathermap.org/data/2.5/weather?lat=$latitude&lon=$longitude&units=metric&appid=$weatherApiKey";
                            $response = $client->get($weatherApiUrl, ['timeout' => 3]);
                            $weatherData = json_decode($response->getBody()->getContents());
                            $currentUserInfo->temp = $weatherData->main->temp ?? 'N/A';
                        } catch (\Exception $e) {
                            \Log::error("Weather API error: " . $e->getMessage());
                        }
                    }
                } catch (\Exception $e) {
                    \Log::error("Location service error: " . $e->getMessage());
                }
            }

            Cache::put($dailyCacheKey, $currentUserInfo, $dailyCacheDuration);
            \Log::info("Stored '$dailyCacheKey' in cache at: " . now()->toDateTimeString() . " for $dailyCacheDuration minutes");
        }

        // Twice-daily data - this will handle its own caching
        // $twiceDailyData = $this->getOrUpdateTwiceDailyData();
        // $currentUserInfo = (object)array_merge((array)$currentUserInfo, (array)$twiceDailyData);

        // Store in session to prevent repeated processing
        session(['currentUserInfo' => $currentUserInfo]);
        $view->with('currentUserInfo', $currentUserInfo);
    }

    // public function manualUpdateTwiceDailyData()
    // {
    //     try {
    //         DB::transaction(function () {
    //             $tracker = ModelsApiTracker::lockForUpdate()->firstOrCreate(
    //                 ['id' => 1],
    //                 ['last_hits' => [], 'hit_count' => 0]
    //             );

    //             $twiceDailyData = $this->fetchLatestApiData();

    //             // Store in database
    //             TwiceDailyApiData::create([
    //                 'gold_data' => [
    //                     'goldPricePerTroyOunce' => $twiceDailyData->goldPricePerTroyOunce,
    //                     'goldPricePerStandardOunce' => $twiceDailyData->goldPricePerStandardOunce,
    //                     'goldPricePerGram' => $twiceDailyData->goldPricePerGram,
    //                     'goldPricePer10Grams' => $twiceDailyData->goldPricePer10Grams,
    //                     'goldPricePerTola' => $twiceDailyData->goldPricePerTola,
    //                 ],
    //                 'currency_data' => $twiceDailyData->currencyRates,
    //                 'sports_data' => $twiceDailyData->sportsData,
    //             ]);

    //             \Log::info("Manual API update completed at: " . now()->toDateTimeString());
    //         });
    //         return true;
    //     } catch (\Exception $e) {
    //         \Log::error("Manual update failed: " . $e->getMessage());
    //         return false;
    //     }
    // }

    // protected function getOrUpdateTwiceDailyData()
    // {
    //     $now = now()->setTimezone('Asia/Karachi');
    //     $todayStart = $now->copy()->startOfDay();
    //     $allowedTimes = [
    //         $todayStart->copy()->setHour(0)->setMinute(0), // 00:00 Asia/Karachi
    //         $todayStart->copy()->setHour(12)->setMinute(0), // 12:00 Asia/Karachi
    //     ];

    //     $twiceDailyData = (object)[
    //         'goldPricePerTroyOunce' => 'N/A',
    //         'goldPricePerStandardOunce' => 'N/A',
    //         'goldPricePerGram' => 'N/A',
    //         'goldPricePer10Grams' => 'N/A',
    //         'goldPricePerTola' => 'N/A',
    //         'currencyRates' => [],
    //         'sportsData' => 'N/A'
    //     ];

    //     // First, retrieve the latest data without any locking
    //     $latestEntry = TwiceDailyApiData::orderBy('created_at', 'desc')->first();
    //     if ($latestEntry) {
    //         $twiceDailyData->goldPricePerTroyOunce = $latestEntry->gold_data['goldPricePerTroyOunce'] ?? 'N/A';
    //         $twiceDailyData->goldPricePerStandardOunce = $latestEntry->gold_data['goldPricePerStandardOunce'] ?? 'N/A';
    //         $twiceDailyData->goldPricePerGram = $latestEntry->gold_data['goldPricePerGram'] ?? 'N/A';
    //         $twiceDailyData->goldPricePer10Grams = $latestEntry->gold_data['goldPricePer10Grams'] ?? 'N/A';
    //         $twiceDailyData->goldPricePerTola = $latestEntry->gold_data['goldPricePerTola'] ?? 'N/A';
    //         $twiceDailyData->currencyRates = $latestEntry->currency_data ?? [];
    //         $twiceDailyData->sportsData = $latestEntry->sports_data ?? 'N/A';
    //         \Log::info("Retrieved twice-daily data from database at: " . $now->toDateTimeString() . " (created_at: " . $latestEntry->created_at . ")");
    //     }

    //     // Check if we're within 2 seconds of the allowed time
    //     $shouldCheckForApiHit = false;
    //     foreach ($allowedTimes as $allowedTime) {
    //         if (abs($now->diffInSeconds($allowedTime)) <= 2) {
    //             $shouldCheckForApiHit = true;
    //             break;
    //         }
    //     }

    //     if (!$shouldCheckForApiHit) {
    //         return $twiceDailyData;
    //     }

    //     try {
    //         DB::transaction(function () use ($now, $allowedTimes, &$twiceDailyData, $todayStart) {
    //             $tracker = ModelsApiTracker::lockForUpdate()->firstOrCreate(
    //                 ['id' => 1],
    //                 ['last_hits' => [], 'hit_count' => 0]
    //             );

    //             $lastHits = $tracker->last_hits ?: [];
    //             $hitCount = $tracker->hit_count;

    //             // Reset tracker if it's a new day
    //             $lastHitDate = !empty($lastHits) ? Carbon::parse(end($lastHits))->startOfDay() : $todayStart->copy()->subDay();
    //             if ($lastHitDate->lt($todayStart)) {
    //                 \Log::info("Resetting tracker for new day at: " . $now->toDateTimeString());
    //                 $tracker->last_hits = [];
    //                 $tracker->hit_count = 0;
    //                 $tracker->save();
    //                 $lastHits = [];
    //                 $hitCount = 0;
    //             }

    //             // Check if we should hit APIs
    //             $shouldHitApis = false;
    //             $targetTime = null;

    //             foreach ($allowedTimes as $allowedTime) {
    //                 if (
    //                     abs($now->diffInSeconds($allowedTime)) <= 2 &&
    //                     !in_array($allowedTime->toDateTimeString(), $lastHits) &&
    //                     $hitCount < 2
    //                 ) {
    //                     $shouldHitApis = true;
    //                     $targetTime = $allowedTime;
    //                     break;
    //                 }
    //             }

    //             if ($shouldHitApis) {
    //                 $twiceDailyData = $this->fetchLatestApiData();

    //                 // Store in database
    //                 TwiceDailyApiData::create([
    //                     'gold_data' => [
    //                         'goldPricePerTroyOunce' => $twiceDailyData->goldPricePerTroyOunce,
    //                         'goldPricePerStandardOunce' => $twiceDailyData->goldPricePerStandardOunce,
    //                         'goldPricePerGram' => $twiceDailyData->goldPricePerGram,
    //                         'goldPricePer10Grams' => $twiceDailyData->goldPricePer10Grams,
    //                         'goldPricePerTola' => $twiceDailyData->goldPricePerTola,
    //                     ],
    //                     'currency_data' => $twiceDailyData->currencyRates,
    //                     'sports_data' => $twiceDailyData->sportsData,
    //                 ]);

    //                 // Update tracker
    //                 $lastHits[] = $targetTime->toDateTimeString();
    //                 $tracker->last_hits = $lastHits;
    //                 $tracker->hit_count = $hitCount + 1;
    //                 $tracker->save();

    //                 \Log::info("Successfully updated twice-daily data at: " . $now->toDateTimeString());
    //             }
    //         });
    //     } catch (\Exception $e) {
    //         \Log::error("Transaction failed: " . $e->getMessage());
    //     }

    //     return $twiceDailyData;
    // }

    // protected function fetchLatestApiData()
    // {
    //     $twiceDailyData = (object)[
    //         'goldPricePerTroyOunce' => 'N/A',
    //         'goldPricePerStandardOunce' => 'N/A',
    //         'goldPricePerGram' => 'N/A',
    //         'goldPricePer10Grams' => 'N/A',
    //         'goldPricePerTola' => 'N/A',
    //         'currencyRates' => [],
    //         'sportsData' => 'N/A'
    //     ];

    //     $client = new Client();
    //     // $metalPriceApiKey = '859d2c57130769677e9849df2ae73517';
    //     $currencyApiKey = env('CURRENCY_API_KEY');

    //     $currencyNames = [
    //         'USD' => 'US Dollar',
    //         'SAR' => 'Saudi Riyal',
    //         'AED' => 'UAE Dirham',
    //         'AUD' => 'Australian Dollar',
    //         'GBP' => 'UK Pound',
    //         'CAD' => 'Canadian Dollar',
    //         'JPY' => 'Japanese Yen',
    //         'CNY' => 'China Yuan',
    //         'BHD' => 'Bahrain Dinar',
    //         'KWD' => 'Kuwaiti Dinar',
    //         'INR' => 'Indian Rupees',
    //         'QAR' => 'Qatari Riyal',
    //     ];

    //     // Gold API
    //     try {
    //         $goldPriceApiUrl = "https://api.metalpriceapi.com/v1/latest?api_key=$metalPriceApiKey&base=PKR&currencies=XAU";
    //         $response = $client->get($goldPriceApiUrl);
    //         $goldData = json_decode($response->getBody()->getContents());
    //         if (isset($goldData->rates->PKRXAU)) {
    //             $pricePerTroyOuncePKR = $goldData->rates->PKRXAU;
    //             $conversionFactor = 1.09714;
    //             $pricePerStandardOunce = $pricePerTroyOuncePKR / $conversionFactor;
    //             $pricePerGram = $pricePerTroyOuncePKR / 31.1035;
    //             $pricePer10Grams = $pricePerGram * 10;
    //             $pricePerTola = $pricePerGram * 11.6638;

    //             $twiceDailyData->goldPricePerTroyOunce = number_format($pricePerTroyOuncePKR, 2);
    //             $twiceDailyData->goldPricePerStandardOunce = number_format($pricePerStandardOunce, 2);
    //             $twiceDailyData->goldPricePerGram = number_format($pricePerGram, 2);
    //             $twiceDailyData->goldPricePer10Grams = number_format($pricePer10Grams, 2);
    //             $twiceDailyData->goldPricePerTola = number_format($pricePerTola, 2);
    //         }
    //     } catch (\Exception $e) {
    //         \Log::error("Gold API error: " . $e->getMessage());
    //     }

    //     // Currency API
    //     try {
    //         $currencyApiUrl = "https://api.currencyapi.com/v3/latest?apikey=cur_live_PS907MVvVjCohNYnAPLyI5as1STO2DpjZqCctDQP??&currencies=&base_currency=PKR";
    //         $response = $client->get($currencyApiUrl);
    //         $currencyData = json_decode($response->getBody()->getContents(), true);
    //         $formattedCurrencyData = [];
    //         foreach ($currencyData['data'] as $currencyCode => $info) {
    //             if (array_key_exists($currencyCode, $currencyNames)) {
    //                 $formattedCurrencyData[] = [
    //                     'code' => $currencyCode,
    //                     'name' => $currencyNames[$currencyCode],
    //                     'value' => number_format(1 / $info['value'], 2),
    //                 ];
    //             }
    //         }
    //         $twiceDailyData->currencyRates = $formattedCurrencyData;
    //     } catch (\Exception $e) {
    //         \Log::error("Currency API error: " . $e->getMessage());
    //     }

    //     // Sports API
    //     try {
    //         $response = $client->request('GET', 'https://cricbuzz-cricket.p.rapidapi.com/matches/v1/recent', [
    //             'headers' => [
    //                 'x-rapidapi-host' => 'cricbuzz-cricket.p.rapidapi.com',
    //                 // 'x-rapidapi-key' => 'd14f6a7addmshabd6735b07c931dp14c66ajsnd2fc575ee520',
    //             ],
    //         ]);
    //         $sportData = json_decode($response->getBody()->getContents(), true);
    //         $twiceDailyData->sportsData = $sportData ?? 'N/A';
    //     } catch (\Exception $e) {
    //         \Log::error("Cricbuzz API error: " . $e->getMessage());
    //     }

    //     return $twiceDailyData;
    // }

    // private function getPrayerTimes($city, $country)
    // {
    //     $startDate = Carbon::today();
    //     $dates = [];

    //     for ($i = 0; $i < 7; $i++) {
    //         $dates[] = $startDate->copy()->addDays($i)->format('Y-m-d');
    //     }

    //     $client = new Client();

    //     $prayerTimesForWeek = [];

    //     foreach ($dates as $date) {
    //         $url = "http://api.aladhan.com/v1/timingsByCity/{$date}?city={$city}&country={$country}";
    //         try {
    //             $response = $client->get($url);

    //             $data = json_decode($response->getBody()->getContents(), true);

    //             if (isset($data['data']['timings'])) {
    //                 $prayerTimesForWeek[$date] = $data['data']['timings'];
    //             } else {
    //                 $prayerTimesForWeek[$date] = 'No data available';
    //             }
    //         } catch (\Exception $e) {
    //             $prayerTimesForWeek[$date] = 'Failed to fetch data: ' . $e->getMessage();
    //         }
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'prayerTimes' => $prayerTimesForWeek
    //     ]);
    // }
}
