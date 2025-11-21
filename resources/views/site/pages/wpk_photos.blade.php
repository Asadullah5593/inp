@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
<style>
    .custom_all{
        display: grid;
     grid-template-columns: 1fr 1fr 1fr 1fr; 
     row-gap: 1vw;
     column-gap: 1vw;
    }
    .custom_content {
        position: relative;
    }
    .badge-album {
        position: absolute;
        top: 10px;
        float: right;
        /* left: 10px; */
        right: 10px;
        background-color: #ff5a5a;
        color: white;
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: bold;
        z-index: 1;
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


{{-- {{dd($subCategory)}} --}}
{{-- {{ dd($subClass) }} --}}
    <div class="videos_section">
        <div class="top_area">
            {{-- <h2 style="font-weight:bolder;font-size: 20px;" class="h_black_caps">inp-wealthpk/ <span style="font-weight:bolder" class="h_red">photos</span></h2> --}}
            <h2 style="font-weight:bolder;font-size: 20px;" class="h_black_caps">{{ $category->category_name }}/ <span style="font-weight:bolder" class="h_red">@if ($language == "en" || $language->code == "en")photos/@elseتصاویر/@endif {{ $subCategory->sub_category_name }}@if (isset($subClassName))/ {{ $subClassName->sub_class_name }}@endif</span></h2>

            {{-- <button class="top_btn">view page</button> --}}
        </div>
        <div class="custom_all">
            @if (isset($subClass))
            @foreach ($subClass as $item)
            {{-- {{ dd($item) }} --}}
            <a href="{{ route('site.class-name-detail', ['category_id' => $item->category_id, 'slug' => $item->slug, 'sub_category_id' => $item->sub_category_id, 'sub_class_id' => $item->id]) }}">

            {{-- <a href="{{ route('image.detail', $item->id) }}"> --}}
                <div class="custom_content">
                    <span class="badge badge-album">Album</span>
                    <img src="{{ asset($item->original_image) }}" alt="{{ $item->title }}" class="video_section_img ">
                    <div style="display: flex;">
                        @if($language == "en")
                        <h2 style="font-size:14px; margin-right: 10px; width:75%;" class="h_black">{{ $item->title }}</h2>
                        <span style="font-size: 11px; margin-top:5px; color:gray;" class="date">{{ date('M d, y', strtotime($item->created_at)) }}</span>
                        @else
                        <h2 style="font-size:14px;" class="h_black">{{ $item->title }}</h2>
                        <span style="font-size: 11px; margin-top:5px; color:gray; width:75%;" class="date">{{ date('M d, y', strtotime($item->created_at)) }}</span>
                        @endif
                    
                    </div>
                </div>   
            </a>
            @endforeach
                
            @endif
            @foreach ($galleryImages as $item)
                <a href="{{ route('image.detail', $item->id) }}">
                    <div class="custom_content">
                        <img src="{{ asset($item->original_image) }}" alt="{{ $item->title }}" class="video_section_img ">
                        <div style="display: flex;">
                            @if($language == "en")
                            <h2 style="font-size:14px; margin-right: 10px; width:75%;" class="h_black">{{ $item->title }}</h2>
                            <span style="font-size: 11px; margin-top:5px; color:gray;" class="date">{{ date('M d, y', strtotime($item->created_at)) }}</span>
                            @else
                            <h2 style="font-size:14px;" class="h_black">{{ $item->title }}</h2>
                            <span style="font-size: 11px; margin-top:5px; color:gray; width:75%;" class="date">{{ date('M d, y', strtotime($item->created_at)) }}</span>
                            @endif
                        
                        </div>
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