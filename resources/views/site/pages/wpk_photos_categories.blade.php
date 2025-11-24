@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
<style>
    .custom_all{
        display: grid;
     grid-template-columns: 1fr 1fr 1fr; 
     row-gap: 1vw;
     column-gap: 1vw;
    }
 
   
    @media (max-width: 768px) {
   .custom_all{
    display: flex; 
    flex-direction: column;
   }
   .custom_content{
     width: 100%;
     margin: auto;
     
 }
 }
 .hov:hover {
    transform: scale(1.1);
    transition: transform 0.3s; 
}
 

 </style>
@endsection

@section('content')
<div class="general" >
    <div class="top_area">
        <h1 style="font-weight:bolder;font-size:x-large;" class="h_red">{{ucwords($category->category_name)}}</h1>
    </div>
    @if(isset($category->video) || isset($category->original_image))
        @if(isset($category->video) && $category->is_video==1)
        <video class="embed-responsive-item embedded-video embedded-video-style" width="100%" loop="true" autoplay="autoplay" controls="false" muted>
            <source src="{{asset($category->video->original)}}"/>
        </video>
        {{-- @else
        <img class="top_img"  src="{{asset('images/20221110170155_galleryImage_big10.jpg')}}" alt="">  --}}
        @endif
    @endif
</div>


{{-- {{dd($galleryImages)}} --}}
    <div class="videos_section">
        <div class="top_area">
            <h2 style="font-weight:bolder;font-size: 20px;" class="h_black_caps" ><a class="h_black_caps" href="{{ route('site.category', ['slug' => 'inp-wealthpk']) }}">
                {{ __(ucwords($category->category_name)) }}/
                <span style="font-weight:bolder;" class="h_red">{{ __('photos') }}</span>
                </a>
            </h2>
            {{-- <h2 style="font-weight:bolder;font-size: 20px;" class="h_black_caps">inp-wealthpk/ <span style="font-weight:bolder" class="h_red">photos</span></h2> --}}
            <!--<h2 style="font-weight:bolder;font-size: 20px;" class="h_black_caps">inp-wealthpk/ <span style="font-weight:bolder" class="h_red">photos </span></h2>-->

            {{-- <button class="top_btn">view page</button> --}}
        </div>
        <div class="custom_all">

            {{-- {{ dd($galleryImages) }} --}}
            @foreach ($galleryImages as $item)
            <a href="{{ route('site.sub_category_name_photos_wpk', ['category' => $item->category_id, 'slug' => $item->slug]) }}">
                <div class="custom_content">
                    <img src="{{ asset($item->original_image) }}" alt="{{ $item->sub_category_name }}" class="video_section_img">
                                    @if($language == "en")
                <h2 style="font-size: larger" class="h_black">{{ $item->sub_category_name }}</h2>
                @else
                <h2 style="font-size: larger; float:right;" class="h_black">{{ $item->sub_category_name }}</h2>

                @endif
                    <!--<h2 style="font-size: larger" class="h_black">{{ $item->sub_category_name }}</h2>-->
                </div>   
            </a>
            @endforeach
        </div>

    </div>

@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
@endsection