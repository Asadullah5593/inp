@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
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
        <button class="top_btn">view page</button>
    </div>
    <div class="videos_row">
        <div class="video_element">
            <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
            <h4 class="h_black">what is generative AI?</h4>
            <p class="p_grey">As I walk through the valley of the shadow of death
                I take a look at my life and realize there</p>
        </div>
        <div class="video_element">
            <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
            <h4 class="h_black">what is generative AI?</h4>
            <p class="p_grey">As I walk through the valley of the shadow of death
                I take a look at my life and realize there's nothin' left</p>
        </div>
        <div class="video_element">
            <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
            <h4 class="h_black">what is generative AI?</h4>
            <p class="p_grey">As I walk through the valley of the shadow of death
                I take a look at my life and realize there's nothin' left</p>
        </div>
    </div>

    {{-- <div class="videos_row">
        <div class="video_element">
            <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
            <h4 class="h_black">what is generative AI?</h4>
            <p class="p_grey">As I walk through the valley of the shadow of death
                I take a look at my life and realize there's nothin' left</p>
        </div>
        <div class="video_element">
            <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
            <h4 class="h_black">what is generative AI?</h4>
            <p class="p_grey">As I walk through the valley of the shadow of death
                I take a look at my life and realize there's nothin' left</p>
        </div>
        <div class="video_element">
            <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
            <h4 class="h_black">what is generative AI?</h4>
            <p class="p_grey">As I walk through the valley of the shadow of death
                I take a look at my life and realize there's nothin' left</p>
        </div>
    </div> --}}

</div>
@endsection

@section('script')


@endsection





