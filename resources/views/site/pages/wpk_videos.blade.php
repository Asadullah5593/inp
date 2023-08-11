@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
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

{{-- vids.... --}}
<div class="videos_section" style="margin-top: 3rem">
    <div class="top_area">
        <h2 class="h_black_caps" style="font-size: 1.5rem">inp-wealthpk/ <span class="h_red">videos</span></h2>
    </div>
    <div class="team custom_all">
        <ul class="auto-grid" role="list">
            @foreach($galleryVideos as $item)
            <li class="custom_content">
                @if(!empty($item->video))
                <a data-fancybox="video-gallery" href="{{asset($item->original)}}"  id="openPopUp" class="profile pop">
                @else
                <a href="#popUp" data-title="{{$item->title}}" data-video-url="" id="openPopUp" class="profile pop">
                @endif 
                <p>{{$item->title}}</p>
                    @if(isset($item->original_image))
                    <img alt="" src="{{asset($item->original_image)}}" />
                    <img alt="" class="customestyle" src="{{asset('images/video_playicon.png')}}"/>
                    @else
                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                    @endif
                </a>
            </li>
            @endforeach
        </ul>
    </div>

</div>
@endsection

@section('script')


@endsection





