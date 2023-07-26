<?php

namespace App\Http\View\Composers;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Modules\Language\Entities\Language;
use Modules\Setting\Entities\Setting;
use LaravelLocalization;
use Session;

class LanguageComposer
{
    public function __construct()
    {

    }

    public function compose(View $view)
    {
		$session = Session::get('locale');
        if(Session::get('locale'))
        {
            $locale = Session::get('locale');

        }
        else{
             $locale = Setting::where('title', 'default_language')->first();
             $locale = $locale->lang;
        }

        $language =  Language::where('code',$locale)->first();

        // $language   = Cache::rememberForever('language', function (){
        //                 return Language::where('code', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
        //             });
                    // dd($language);

        $view->with('language', $language);
    }
}
