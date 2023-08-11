@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
<style>
    .custom_all{
     display: flex;
     flex-wrap: wrap
    }
 
    .custom_content{
     width:30%;
     padding:1vw;
 
    }
 
    @media (max-width: 768px) {
   .custom_all{
     flex-direction: column
   }
   .custom_content{
     width: 90%;
     margin: auto;
     
 }
 }
 
 </style>
@endsection

@section('content')
<div class="general" style="margin-top: 1rem">
    <div class="top_area">
        <h1 class="h_red" style="font-size: 1.5rem">{{ucwords($category->category_name)}}</h1>
    </div>
    @if(isset($category->video) || isset($category->original_image))
        @if(isset($category->video) && $category->is_video==1)
        <video class="embed-responsive-item embedded-video embedded-video-style" width="100%" loop="true" autoplay="autoplay" controls="false" muted>
            <source src="{{asset($category->video->original)}}"/>
        </video>
        @else
        <img class="top_img"  src="{{asset('images/20221110170155_galleryImage_big10.jpg')}}" alt=""> 
        @endif
    @endif
</div>



    <div class="videos_section" style="margin-top: 3rem">
        <div class="top_area">
            <h2 class="h_black_caps" style="font-size: 1.5rem">inp-wealthpk/ <span class="h_red">photos</span></h2>
            <button class="top_btn">view page</button>
        </div>
        <div class="custom_all">
            @foreach ($galleryImages as $item)
            <div class="custom_content">
                <a href="{{ asset($item->original_image) }}" data-fancybox="gallery-images" data-caption="{{ $item->title }}">
                    <img src="{{ asset($item->original_image) }}" alt="{{ $item->title }}" class="video_section_img">
                </a>
                <h4 class="h_black">{{ $item->title }}</h4>
            </div>   
            @endforeach
        </div>

    </div>

@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
@endsection