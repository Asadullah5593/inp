@if(data_get(activeTheme(), 'options.footer_style') == 'footer_1')
@php
$xhinu=Modules\Post\Entities\Category::whereIn('id', [8,22])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
$xhinusubCategories = Modules\Post\Entities\SubCategory::whereIn('category_id', [8,22])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
@endphp
    @include('site.layouts.footer.style_1',['xhinu',$xhinu])
@elseif(data_get(activeTheme(), 'options.footer_style') == 'footer_2')
    @include('site.layouts.footer.style_2')
@elseif(data_get(activeTheme(), 'options.footer_style') == 'footer_3')
    @include('site.layouts.footer.style_3')
@endif