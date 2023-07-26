@extends('site.layouts.app')
@section('content')
<div class="main_container">
    <div class="news_container">
        <h2 class="primary_title custom-title">{{ __('app_full_name')}} ({{ __('app_name') }}) - {{ __('since_1996') }}</h2>
        <div class="page_banner">
            <div class="banner_inner">
                <div class="image_block">
                    <img src="{{asset('images/aboutus_banner.jpg')}}" alt="">
                </div>

                
            </div>
        </div>
        <div class="aboutus_content">
            
            @if(isset($aboutUs->para1)) 
                <p class="text">{{$aboutUs->para1}}</p>
            @endif

            {{--
                <div class="aboutus_img2"><img src="{{asset('images/aboutus_img1.jpg')}}" alt=""></div>
            --}}            
            @if(isset($aboutUs->para2))
                <p class="text">{{$aboutUs->para2}}</p>
            @endif
            
            {{--
                <div class="aboutus_img1"><img src="{{asset('images/aboutus_img2.jpg')}}" alt=""></div>
            --}}
            @if(isset($aboutUs->para3))
                <p class="text">{{$aboutUs->para3}}</p>
            @endif
        
           
        </div>

    </div>
</div>

@endsection