<?php

namespace App\Http\View\Composers;

use App\Services\HeaderWidgetService;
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
        // Determine IP (use actual request IP or fallback to static IP)
        // $ip = \Request()->ip() ?: "115.186.159.221";
		$ip = \Request()->ip();

		// Check if you're in a local environment or using localhost
		if ($ip == '127.0.0.1' || app()->environment('local')) {
			$ip = '115.186.159.221'; // Use a static public IP for testing in development.
		}
		// dd($ip);
        // Create a unique cache key based on the IP address
        // $ipString = str_replace(".", "", $ip);
        // $cacheKey = 'currentUserInfo_' . $ipString;

		// dd($cacheKey,$ipString);
        // Check if data is already cached
        // if (Cache::has($cacheKey)) {
		// 	// dd("?");
        //     $currentUserInfo = Cache::get($cacheKey);
        //     $view->with('currentUserInfo', $currentUserInfo);
        //     return;
        // }

        // If not cached, fetch location and weather data
        $currentUserInfo = (object)[];
        $client = new Client(); // Guzzle HTTP Client
        // $weatherApiKey = env('WEATHER_API_KEY'); // Ensure this is set in .env
		$weatherApiKey = env('WEATHER_API_KEY');
		// dd($weatherApiKey);

        // Get location info based on IP
		// dd(Location::get($ip),"?");
        if ($location = Location::get($ip)) {
			// dd($location);
            $currentUserInfo->cityName = $location->cityName ?? 'Unknown';
            $currentUserInfo->countryName = $location->countryName ?? 'Unknown';
            $latitude = $location->latitude;
            $longitude = $location->longitude;

            try {
				// dd($weatherApiKey);
                // Fetch weather data from OpenWeatherMap API
                $weatherApiUrl = "https://api.openweathermap.org/data/2.5/weather?lat=$latitude&lon=$longitude&units=metric&appid=$weatherApiKey";
                $response = $client->get($weatherApiUrl);
				// dd($response);
                $weatherData = json_decode($response->getBody()->getContents());

				// dd($weatherData);
                // Extract temperature if available
                if (isset($weatherData->main->temp)) {
                    $currentUserInfo->temp = $weatherData->main->temp;
                } else {
                    $currentUserInfo->temp = 'N/A';
                }
            } catch (\Exception $e) {
                // In case of error fetching weather data, set to N/A
                $currentUserInfo->temp = 'N/A';
            }
        } else {
            // Default values if location fetching fails
            $currentUserInfo->cityName = 'Unknown';
            $currentUserInfo->countryName = 'Unknown';
            $currentUserInfo->temp = 'N/A';
        }

        // Cache the location and weather info for 30 minutes
        // Cache::put($cacheKey, $currentUserInfo, 1800);

        // Pass the data to the view
        $view->with('currentUserInfo', $currentUserInfo);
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
