@extends('site.layouts.app')

@section('content')
    @include('site.partials.breaking_news')

    @if(@count($featuredSliderPosts) > 0)
    <div class="main_banner_container">
        <div id="sync1" class="banner_carousel owl-carousel">
           
            @foreach($featuredSliderPosts as $post)
            <div class="banner_block">
                <div class="banner_image">
                    @if(isset($post->bannerImage->original_image))
                        <img class="desk_image" height="350px" src="{{asset($post->bannerImage->original_image)}}" alt="">
                    @endif
                    @if(isset($post->respBannerImage))
                        <img class="resp_image" height="350px" src="{{asset($post->respBannerImage->original_image)}}" alt="">
                    @else
                        <img class="resp_image" height="350px" src="{{asset($post->bannerImage->original_image)}}" alt="">
                    @endif
                </div>
                <div class="banner_inner_block">
                    
                    <div class="main_container">
                        <div class="banner_contect">
                            <div class="banner_content_inner">
                                <h1 class="title"> <a href="{{ route('news.detail',['category' => $post->category->slug,'slug'=> $post->slug]) }}"> {{ Str::limit($post->title, 22) }} </a></h1><br>
                                {{--
                                <div class="view_secondary_btn">
                                    <a href="{{ route('news.detail',['category' => $post->category->slug,'slug'=> $post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                </div>
                                --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
         
        </div>
    </div>
    @endif


    @if(@count($featuredSliderPosts) > 0)
    <!-- Latest News Block -->
    <div class="latest_news_bg">
        <div class="main_container">
            <div class="latest_news_container">
                <h2 class="primary_title"><span class="small_i">i</span> {{ __('news') }} {{ __('stories') }}</h2>
                
                <div id="sync2" class="latest_news_carousel owl-carousel">
                    @foreach($featuredSliderPosts as $post)
                    
                    <div class="latest_news_block">
                        <div class="img_block">
                            @if(isset($post->bannerImage->original_image))
                                <img src="{{asset($post->bannerImage->original_image)}}" alt="">
                            @endif
                        </div>
                        <div class="latest_news_content">
                            <h3 class="title"> <a href="{{ route('news.detail',['category' => $post->category->slug,'slug'=> $post->slug]) }}"> {{ Str::limit($post->title, 24) }} </a></h3>

                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    
    <div class="main_container">

        @foreach($featuredSubCategories as $sub_category_rows)
            @if(!empty($sub_category_rows->post[0]))

                <div id="{{strtolower($sub_category_rows->sub_category_name)}}-news" class="news_container">
                    <h2 class="primary_title"><span>{{strtoupper($sub_category_rows->category->category_name)}}</span> NEWS {{strtoupper($sub_category_rows->sub_category_name)}}</h2>
                    <div class="view_all_btn">
                        <a href="{{route('site.sub-category', ['category' => $sub_category_rows->post[0]->category->slug,'slug'=> $sub_category_rows->slug])}}" class="view_primary_cta">{{ __('view_page') }}</a>
                    </div>
                    <div class="news_inner">
                        @if(!empty($sub_category_rows->post[0]))
                        <div class="left_col">
                            <div class="news_block">
                                <div class="image_block">
                                    <a href="{{ route('news.detail',['category' => $sub_category_rows->post[0]->category->slug,'slug'=> $sub_category_rows->post[0]->slug]) }}">
                                        @if(isset($sub_category_rows->post[0]->image))
                                            <img src="{{asset($sub_category_rows->post[0]->image->original_image)}}" alt="">
                                        @else
                                            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                        @endif
                                    </a>
                                </div>
                                <div class="news_content">
                                    <div class="view_secondary_btn">
                                        <a href="{{ route('news.detail',['category' => $sub_category_rows->post[0]->category->slug,'slug'=> $sub_category_rows->post[0]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                    </div>
                                    <div class="news_content_inner">
                                        <div class="news_dtl">
                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $sub_category_rows->post[0]->category->slug,'slug'=> $sub_category_rows->post[0]->slug]) }}">{{$sub_category_rows->post[0]->title}} </a></h2>
                                            <span class="text">{!! trimContent($sub_category_rows->post[0]->content,550)  !!} </span>
                                        </div>

                                        <div class="news_date">
                                            <span class="date">{{date('F d, Y', strtotime($sub_category_rows->post[0]->created_at))}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="right_col">
                            @if(!empty($sub_category_rows->post[1]))

                            <div class="news_block">
                                <div class="image_block">
                                    <a href="{{ route('news.detail',['category' => $sub_category_rows->post[1]->category->slug,'slug'=> $sub_category_rows->post[1]->slug]) }}">
                                    @if(isset($sub_category_rows->post[1]->image->original_image))
                                        <img src="{{asset($sub_category_rows->post[1]->image->original_image)}}" alt=""></a>
                                    @else
                                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                    @endif
                                </div>
                                <div class="news_content">
                                    <div class="view_secondary_btn">
                                        <a href="{{ route('news.detail',['category' => $sub_category_rows->post[1]->category->slug,'slug'=> $sub_category_rows->post[1]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                    </div>
                                    <div class="news_content_inner">
                                        <div class="news_dtl">
                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $sub_category_rows->post[1]->category->slug,'slug'=> $sub_category_rows->post[1]->slug]) }}">{{$sub_category_rows->post[1]->title}}</a></h2>
                                            {{--  <span class="text">{!! trimContent($sub_category_rows->post[1]->content,100)  !!} </span> --}}
                                        </div>

                                        <div class="news_date">
                                            <span class="date">{{date('F d, Y', strtotime($sub_category_rows->post[1]->created_at))}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if(!empty($sub_category_rows->post[2]))

                            <div class="news_block">
                                <div class="image_block">
                                    <a href="{{ route('news.detail',['category' => $sub_category_rows->post[2]->category->slug,'slug'=> $sub_category_rows->post[2]->slug]) }}">
                                    @if(isset($sub_category_rows->post[2]->image->original_image))
                                         <img src="{{asset($sub_category_rows->post[2]->image->original_image)}}">
                                    @else
                                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                    @endif
                                    </a>
                                </div>
                                <div class="news_content">
                                    <div class="view_secondary_btn">
                                        <a href="{{ route('news.detail',['category' => $sub_category_rows->post[2]->category->slug,'slug'=> $sub_category_rows->post[2]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                    </div>
                                    <div class="news_content_inner">
                                        <div class="news_dtl">
                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $sub_category_rows->post[2]->category->slug,'slug'=> $sub_category_rows->post[2]->slug]) }}">{{$sub_category_rows->post[2]->title}}</a></h2>
                                            {{--   <span class="text">{!! trimContent($sub_category_rows->post[2]->content,100)  !!}</span> --}}
                                        </div>

                                        <div class="news_date">
                                            <span class="date">{{date('F d, Y', strtotime($sub_category_rows->post[2]->created_at))}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                </div>
            @endif
        @endforeach

        @if(@count($galleryVideos) > 0)
        
        @php($curr_category = Modules\Post\Entities\Category::where('slug', 'like', '%' . "gallery" . '%')->first())

        <div class="video_container">
            <h2 class="primary_title"><span class="small_i">i</span> {{ __('news') }} {{ __('videos') }}</h2>
            <div class="news_video_btn">
                <a href="{{route('site.category', ['slug' => 'videos'])}}" class="view_primary_cta">{{ __('view_all') }}</a>
            </div>  

            <div class="news_video_inner">
                <div class="news_video_carousel owl-carousel">
                    @include('site.partials.components.gallery_videos')
                </div>
            </div>

        </div>
        @endif
    </div>
@endsection

