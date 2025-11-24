@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
<style>

@font-face {
  font-family: 'avenir'; 
  src: url('../fonts/AVENIRLTSTD-BLACK.otf') format('opentype');
}

body {
  font-family: 'avenir', 'AVENIRLTSTD-BLACK' ;
}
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
<div class="general">
    <div class="top_area">
        <h1 style="font-weight:bolder;font-size: 20px;" class="h_red">{{ucwords($category->category_name)}}</h1>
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

{{-- vids.... --}}
<div class="general" >
    <div class="top_area">
        <h2 style="font-weight:bolder;font-size: 20px;" class="h_black_caps" ><a class="h_black_caps" href="{{ route('site.category', ['slug' => 'inp-wealthpk']) }}">
            {{ __(ucwords($category->category_name)) }}/
            <span style="font-weight:bolder;" class="h_red">{{ __('videos') }}</span>
            </a>
      </h2>
        <!--<h2 style="font-weight:bolder;font-size: 20px; margin-bottom:10px;" class="h_black_caps" >inp-wealthpk/ <span style="font-weight:bolder;" class="h_red">videos</span></h2>-->
    </div>
    <div class="team custom_all">
        
            @foreach($galleryVideos as $item)
          <a href="{{ route('video.detail',[$item->video_id, "videos_wpk"]) }}">
              {{-- {{ dd($item) }} --}}
              <div class="custom_content">
                <img src="{{ asset($item->og_image) }}" alt="{{ $item->title }}" class="video_section_img">
                <div style="display: flex;">
                    <p style="padding-top: 7px; font-weight:600 !important; width:81%;" class="h_black">{{ $item->title }}</p>
                    <!--<p class="h_black" style="padding-top: 10px;">{{ $item->description }}</p>-->
                    <span class="date videos_date" style="padding-top: 10px; font-size:11px; width: 17.5%; margin-right:-3px; color: gray;">{{ date('M d, y', strtotime($item->created_at)) }}</span>
                </div>

            </div>   
          </a>
           
            @endforeach
       
    </div>

</div>
@endsection

@section('script')




@endsection




