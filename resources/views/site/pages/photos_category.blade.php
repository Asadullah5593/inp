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
 
 </style>
@endsection

@section('content')
{{-- {{ dd($galleryImage->name) }} --}}
<div class="general" >
    <div class="top_area">
        @if (isset($galleryImage) && $galleryImage->name !== NULL)
            <h1 style="font-weight:bolder;font-size: 20px;" class="h_red">{{ ucwords($galleryImage->name) }}</h1>
        @else
            <h1 style="font-weight:bolder;font-size: 20px;" class="h_red">{{ ucwords($galleryImage) }}</h1>
        @endif
    </div>
    
    @if(isset($galleryImage->video) || isset($galleryImage->original_image))
        @if(isset($galleryImage->video) && $galleryImage->is_video==1)
        <video class="embed-responsive-item embedded-video embedded-video-style" width="100%" loop="true" autoplay="autoplay" controls="false" muted>
            <source src="{{asset($galleryImage->video->original)}}"/>
        </video>
        @else
        <img class="top_img"  src="{{asset('images/20221110170155_galleryImage_big10.jpg')}}" alt=""> 
        @endif
    @endif
</div>


<div class="videos_section">
    <div class="top_area">
            {{-- {{dd($galleryImage)}} --}}
            @if (isset($galleryImage) && $galleryImage->name !== NULL)
            <h2 style="font-weight:bolder;font-size: 20px;" class="h_black_caps">{{ucwords($galleryImage->name)}}/ <span style="font-weight:bolder" class="h_red">photos/ </span><span class="h_red">{{ucwords($galleryImage->name)}}</span></h2>
            @else
            <h2 style="font-weight:bolder;font-size: 20px; justify-content:center;" class="h_black_caps">No Data Avaiable In Album</span></h2>
            @endif
            {{-- <button class="top_btn">view page</button> --}}
        </div>
        <div class="custom_all">
            @foreach ($galleryImages as $item)
            <a href="{{ route('image.detail', $item->id) }}">
                <div class="custom_content">
                    <img src="{{ asset($item->original_image) }}" alt="{{ $item->title }}" class="video_section_img">
                    <h2 style="font-size: 20px;" class="h_black">{{ $item->title }}</h2>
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