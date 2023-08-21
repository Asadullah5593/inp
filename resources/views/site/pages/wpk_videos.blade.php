@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
<style>

@font-face {
  font-family: 'avenir-custom-font'; 
  src: url('../fonts/AVENIRLTSTD-BLACK.otf') format('opentype');
}

body {
  font-family: 'avenir-custom-font', 'AVENIRLTSTD-BLACK' ;
}
    .custom_all{
        display: grid;
     grid-template-columns: 1fr 1fr 1fr; 
     row-gap: 1vw;
     column-gap: 1vw;
    }
 
    .custom_content{
     width:30%;
     padding:1vw;
 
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
<div class="general">
    <div class="top_area">
        <h1 style="font-weight:800%;font-size:xx-large;" class="h_red">{{ucwords($category->category_name)}}</h1>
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
<div class="videos_section" >
    <div class="top_area">
        <h2 style="font-weight:800%;font-size:xx-large;" class="h_black_caps" >inp-wealthpk/ <span style="font-weight:bolder;" class="h_red">videos</span></h2>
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





