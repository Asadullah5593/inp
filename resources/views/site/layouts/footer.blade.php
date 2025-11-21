@if(data_get(activeTheme(), 'options.footer_style') == 'footer_1')
@php
$xhinu=Modules\Post\Entities\Category::whereIn('id', [8,22])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
$xhinusubCategories = Modules\Post\Entities\SubCategory::whereIn('category_id', [8,22])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();

$wpk=Modules\Post\Entities\Category::whereIn('id', [9,33])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
$wpksubCategories = Modules\Post\Entities\SubCategory::whereIn('category_id', [9,33])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->take(4)->get();

// $photos_and_videos=Modules\Post\Entities\Category::whereIn('id', [27,28])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

@endphp
{{-- {{ dd($wpksubCategories, $wpk) }} --}}
    @include('site.layouts.footer.style_1',['xhinu',$xhinu,'wpk',$wpk])
@elseif(data_get(activeTheme(), 'options.footer_style') == 'footer_2')
    @include('site.layouts.footer.style_2')
@elseif(data_get(activeTheme(), 'options.footer_style') == 'footer_3')
    @include('site.layouts.footer.style_3')
@endif