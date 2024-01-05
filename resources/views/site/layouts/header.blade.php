
@php($category_slug = '')
<script src="{{static_asset('js/jquery.js') }}">
    
</script>

@if(str_contains(currentUrl(), 'sub-category'))
    @php($string = (explode("/",currentUrl())))
    @if($language->text_direction == "LTR")
        @php($category = \Modules\Post\Entities\Category::where('slug',$string[4])->first() )
        @php($category_slug = $category->slug)
    @else
        @php($category = \Modules\Post\Entities\Category::where('slug',unicode_urldecode($string[5]))->first() )
        @php($category_slug = $category->slug)
    @endif 
@endif

@if(str_contains(currentUrl(), 'xinhua') || str_contains($category_slug, 'xinhua') || str_contains($category_slug, 'XINHUA')  || str_contains(unicode_urldecode(currentUrl()),"شِنہوا") || str_contains(unicode_urldecode(currentUrl()),"شنہوا"))

    @include('site.layouts.header.style_2')
    <script style="text/javascript">
        $(document).ready(function(){
                $('body').addClass('china_version')
        });
    </script>

@elseif(str_contains(currentUrl(), 'saudi') || str_contains($category_slug, 'Pak-saudi Service') || str_contains(unicode_urldecode(currentUrl()),"سعودی"))

@include('site.layouts.header.style_3')

    <script style="text/javascript">
        $(document).ready(function(){
                $('body').addClass('saudi_version')
        });
    </script>
    

@elseif(str_contains(currentUrl(), 'wealth') || str_contains($category_slug, 'Wealth') || str_contains(unicode_urldecode(currentUrl()),"دولت") || str_contains(unicode_urldecode(currentUrl()),"ویلتھ") || str_contains(currentUrl(), 'sub_category_name_photos_wpk') || str_contains(currentUrl(), 'video-detail'))

    @include('site.layouts.header.style_1')

    <script style="text/javascript">
        $(document).ready(function(){
                $('body').addClass('inp_wealth')
        });
    </script>
@else
    @include('site.layouts.header.style_1')

@endif

{{--
@if(data_get(activeTheme(), 'options.header_style') == 'header_1')
    @include('site.layouts.header.style_1')
@elseif(data_get(activeTheme(), 'options.header_style') == 'header_2')
    @include('site.layouts.header.style_2')
@elseif(data_get(activeTheme(), 'options.header_style') == 'header_3')
    @include('site.layouts.header.style_3')
@elseif(data_get(activeTheme(), 'options.header_style') == 'header_4')
    @include('site.layouts.header.style_4')
@elseif(data_get(activeTheme(), 'options.header_style') == 'header_5')
    @include('site.layouts.header.style_5')
@elseif(data_get(activeTheme(), 'options.header_style') == 'header_6')
    @include('site.layouts.header.style_6')
@endif

@if(data_get(activeTheme(), 'options.header_style') != 'header_1')
<div class="container">
    <div class="row">
        <div class="col-12">
            @if(session('error'))
                <div id="error_m" class="alert alert-danger">
                    {{session('error')}}
                </div>
            @endif
            @if(session('success'))
                <div id="success_m" class="alert alert-success">
                    {{session('success')}}
                </div>
            @endif
            @if(isset($errors))
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                
                @endif
            @endif
        </div>
    </div>
--}}

@if(data_get(activeTheme(), 'options.header_style') != 'header_1')
<div class="container">
    <div class="row">
        <div class="col-12">
            @if(session('error'))
                <div id="error_m" class="alert alert-danger">
                    {{session('error')}}
                </div>
            @endif
            @if(session('success'))
                <div id="success_m" class="alert alert-success">
                    {{session('success')}}
                </div>
            @endif
            @if(isset($errors))
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endif






