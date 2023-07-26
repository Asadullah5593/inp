<?php

namespace App\Http\View\Composers;

use App\Services\HeaderWidgetService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Stevebauman\Location\Facades\Location;
use GNAHotelSolutions\Weather\Weather;


class HeaderWidgetComposer
{
    protected $widgetService;

    public function __construct(HeaderWidgetService $widgetService)
    {
        $this->widgetService = $widgetService;
    }

    public function compose(View $view)
    {		
		$ip = "115.186.159.221"; /* Static IP address */

		if(\Request()->ip()){
			$ip = \Request()->ip();
		}else{
			$ip = $_SERVER['REMOTE_ADDR'];
		}
		
		$ipString = str_replace(".","",$ip);
		if(Cache::has('currentUserInfo'.$ipString)){
			$currentUserInfo = Cache::get('currentUserInfo'.$ipString);
			$view->with('currentUserInfo', $currentUserInfo);
			return;
		}
		
        $currentUserInfo = (object)[];
		$client = new \GuzzleHttp\Client();
		$WEATHER_API_KEY = env('WEATHER_API_KEY');
		
		if($ip){
			if($currentUserInfo = Location::get($ip)){
				//$request = $client->get("https://api.openweathermap.org/data/2.5/weather?units=metric&lat=$currentUserInfo->latitude&lon=$currentUserInfo->longitude&appid=$WEATHER_API_KEY");
				//if($request)
				//{
					//$response = $request->getBody()->getContents();
				//}else{
					$response ='N/A';
				//}
				
				

				$currentWeather = json_decode($response);

				//$currentUserInfo->temp = $currentWeather->main->temp;
				$currentUserInfo->temp = 'N/A';
			}
		}
		Cache::remember('currentUserInfo'.$ipString, 1800, function() use($currentUserInfo) {
		   return $currentUserInfo;
		});
		
        $view->with('currentUserInfo', $currentUserInfo);
    }
}
