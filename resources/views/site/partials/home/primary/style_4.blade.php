@extends('site.layouts.app')
@push('style')
    <link rel="stylesheet" href="{{ asset('css/stylefinal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styleone.css') }}">
@endpush
@section('content')
@include('site.partials.breaking_news')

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
<div class="general" style="margin-top: 3rem">
    <div class="top_area">
        <h2 class="h_black_caps" style="font-size: 1.5rem">{{ucwords($category->category_name)}} <span class="h_red">/articles</span></h2>
        <button class="top_btn">view page</button>
    </div>
    @if(@count($otherPosts) > 0)
    <div class="general_news">
        <div class="articles_row">
            @foreach($otherPosts as $rows)
            @if($rows->post->visibility == 1)
            <div class="articles_row_element">
                <div class="articles_inner_top">
                    @if(isset($rows->post->image))
                        <img class="articles_img" src="{{asset($rows->post->image->original_image)}}" alt="">
                    @else
                        <img class="articles_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    @endif
                </div>
                <div class="article_inner_bottom">

                    <div style="justify-content: space-evenly;" class="flex">
                        <div class="article_lower_left">
                            <h3 class="h_black">{{$rows->post->title}}</h3>
                        </div>
                        <div class="article_lower_right">
                            <a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="custom-btn btn-5"><span>{{ __('view_more') }}</span></a>
                        </div>
                    </div>


                    <div style="justify-content: space-between;" class="flex">
                        <div class="article_lower_left">
                            <h6 class="h_black">{{$rows->post->title}}</h6>
                        </div>
                        <div class="article_lower_right">
                            <p class="h_black">{{date('M d, y', strtotime($rows->post->created_at))}}</p>
                        </div>
                    </div>
                </div>
            </div>

            @endif
            @endforeach
        </div>

    </div>
    @endif
</div> 

<!-- News Blocks -->

    <!-- section two vids start over here... -->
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

        <div class="videos_row">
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
        </div>

    </div>

    <!-- section two vids ends over here.... -->

    <!-- section two photos start over here... -->
    <div class="videos_section" style="margin-top: 3rem">
        <div class="top_area">
            <h2 class="h_black_caps" style="font-size: 1.5rem">inp-wealthpk/ <span class="h_red">photos</span></h2>
            <button class="top_btn">view page</button>
        </div>
        <div class="videos_row">
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
            </div>
        </div>

        <div class="videos_row">
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
            </div>
        </div>

    </div>

    <!-- section two photos ends over here.... -->

    <!-- section podcast starts over here... -->
    <div class="general" style="margin-top: 3rem">
        <div class="podcast_section">
            <div class="top_area">
                <h2 class="h_black_caps" style="font-size: 1.5rem">inp-wealthpk/ <span class="h_red">podcast</span></h2>
                <button class="top_btn">view page</button>
            </div>

            <div class="videos_row">
                <div class="podcast_element">
                    <img class="podcast_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    <div class="podcast_element_inner">
                        <h6 class="h_black">
                            the create fund: international winners of the unique content brief content
                        </h6>
                        <p style="font-size: x-small;" class="p_grey">
                            As I walk through the valley of the shadow of death
                            I take a look at my life and realize there's nothin' left
                        </p>
                    </div>
                </div>
                <div class="podcast_element">
                    <img class="podcast_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    <div class="podcast_element_inner">
                        <h6 class="h_black">
                            the create fund: international winners of the unique content brief content
                        </h6>
                        <p style="font-size: x-small;" class="p_grey">
                            As I walk through the valley of the shadow of death
                            I take a look at my life and realize there's nothin' left
                        </p>
                    </div>
                </div>
                <div class="podcast_element">
                    <img class="podcast_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    <div class="podcast_element_inner">
                        <h6 class="h_black">
                            the create fund: international winners of the unique content brief content
                        </h6>
                        <p style="font-size: x-small;" class="p_grey">
                            As I walk through the valley of the shadow of death
                            I take a look at my life and realize there's nothin' left
                        </p>
                    </div>
                </div>
                <div class="podcast_element">
                    <img class="podcast_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    <div class="podcast_element_inner">
                        <h6 class="h_black">
                            the create fund: international winners of the unique content brief content
                        </h6>
                        <p style="font-size: x-small;" class="p_grey">
                            As I walk through the valley of the shadow of death
                            I take a look at my life and realize there's nothin' left
                        </p>
                    </div>
                </div>
            </div>
            <div class="videos_row">
                <div class="podcast_element">
                    <img class="podcast_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    <div class="podcast_element_inner">
                        <h6 class="h_black">
                            the create fund: international winners of the unique content brief content
                        </h6>
                        <p style="font-size: x-small;" class="p_grey">
                            As I walk through the valley of the shadow of death
                            I take a look at my life and realize there's nothin' left
                        </p>
                    </div>
                </div>
                <div class="podcast_element">
                    <img class="podcast_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    <div class="podcast_element_inner">
                        <h6 class="h_black">
                            the create fund: international winners of the unique content brief content
                        </h6>
                        <p style="font-size: x-small;" class="p_grey">
                            As I walk through the valley of the shadow of death
                            I take a look at my life and realize there's nothin' left
                        </p>
                    </div>
                </div>
                <div class="podcast_element">
                    <img class="podcast_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    <div class="podcast_element_inner">
                        <h6 class="h_black">
                            the create fund: international winners of the unique content brief content
                        </h6>
                        <p style="font-size: x-small;" class="p_grey">
                            As I walk through the valley of the shadow of death
                            I take a look at my life and realize there's nothin' left
                        </p>
                    </div>
                </div>
                <div class="podcast_element">
                    <img class="podcast_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    <div class="podcast_element_inner">
                        <h6 class="h_black">
                            the create fund: international winners of the unique content brief content
                        </h6>
                        <p style="font-size: x-small;" class="p_grey">
                            As I walk through the valley of the shadow of death
                            I take a look at my life and realize there's nothin' left
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- section podcast ends over here..... -->

<div class="main_container" style="margin-top: 20px">
    <!-- Wealth news block -->
    {{-- @if(@count($otherPosts) > 0)

    <div id="wealth-news" class="news_container">
        <div class="pagination">
                {!! $otherPosts->links('vendor.pagination.default') !!}
        </div>
    </div>
    
    @endif --}}
</div>
@endsection
