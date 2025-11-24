@extends('site.layouts.app')

@section('content')
@include('site.partials.breaking_news')

<div class="main_container">
    <div class="wealth_page_ttl">
        <h2 class="primary_title"><span>{{ucwords($category->category_name)}}</span></h2>
    </div>

    @if(isset($category->original_image))
    <div class="page_banner">
        <div class="banner_inner">
            <div class="image_block">
                <img src="{{asset($category->original_image)}}" alt=""> 
            </div>
        </div>
    </div>
    @endif
    {{--
        <!-- Main Banner Section -->
        <div class="main_banner_container">
            
            <div id="sync1" class="banner_carousel owl-carousel">

            @if(@count($featuredSliderPosts) > 0)
            
            @foreach($featuredSliderPosts as $rows)
                <div class="banner_block">
                    <div class="banner_image">
                        @if(isset($rows->post->bannerImage))
                            <img class="desk_image" height="350px" src="{{asset($rows->post->bannerImage->original_image)}}" alt="">
                        @else
                            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                        @endif

                        @if(isset($rows->post->respBannerImage))
                            <img class="resp_image" height="350px" src="{{asset($rows->post->respBannerImage->original_image)}}" alt="">
                        @else
                            @if(isset($rows->post->bannerImage))
                                <img class="resp_image" height="350px" src="{{asset($rows->post->bannerImage->original_image)}}" alt="">
                            @else
                                <img src="" alt="">
                            @endif
                        @endif
                    </div>
                    <div class="banner_inner_block">
                        <div class="main_container">
                            <div class="banner_contect">
                                <div class="banner_content_inner">
                                    <h1 class="title"> <a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}">{{ Str::limit($rows->post->title, 22) }} </a></h1>
                                    {{--
                                    <div class="view_secondary_btn">
                                        <a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                    </div>
                                    --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @endforeach
            @endif 
            
            </div>
        </div>

        @if(@count($featuredSliderPosts) > 0)

        <!-- Latest News Block -->
        <div class="latest_news_bg">
            <div class="main_container">
                <div class="latest_news_container">
                    
                    <div id="sync2" class="latest_news_carousel owl-carousel">
                        @foreach($featuredSliderPosts as $rows)
                            <div class="latest_news_block">
                                @if(isset($rows->post->bannerImage->original_image))
                                    <img src="{{asset($rows->post->bannerImage->original_image)}}" alt="">
                                @else
                                    <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                @endif
                                <div class="latest_news_content">
                                    <h2 class="title"><a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}"> {{ Str::limit($rows->post->title, 24) }}</a></h2>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif 
    --}}
</div>

<!-- News Blocks -->

<div class="main_container">
    <!-- Wealth news block -->
    @if(@count($otherPosts) > 0)

    <div id="wealth-news" class="news_container">
        <div class="news_inner">
            @foreach($otherPosts as $rows)
            <div class="news_block">
                <div class="image_block">
                    @if(isset($rows->post->image))
                        <img src="{{asset($rows->post->image->original_image)}}" alt="">
                    @else
                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                    @endif
                </div>
                <div class="news_content">
                    <div class="view_secondary_btn">
                        <a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                    </div>
                    <div class="news_content_inner">
                        <div class="news_dtl">
                            <h2 class="secondary_title"><a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}"> {{$rows->post->title}}</a></h2>
                                {{-- <span class="text">{!! trimContent($rows->post->content,300)  !!} </span> --}}
                            <div class="news_date">
                                <span class="date">{{date('F d, Y', strtotime($rows->post->created_at))}}</span>
                            </div>
                        </div>

                        <!-- <div class="news_date">
                            <span class="date">March 13, 2022</span>
                        </div> -->
                    </div>
                </div>
            </div>
            @endforeach
          
        </div>
        <div class="pagination">
                {!! $otherPosts->links('vendor.pagination.default') !!}
        </div>
    </div>
    
    @endif
</div>
@endsection
