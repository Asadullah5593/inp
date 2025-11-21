@extends('site.layouts.app')

@section('content')
    @include('site.partials.breaking_news')

    @if(@count($featuredSliderPosts) > 0)
    <div class="main_banner_container">
        <div id="sync1" class="banner_carousel owl-carousel">

            @foreach($featuredSliderPosts as $rows)
            <div class="banner_block">
                <div class="banner_image">
                    {{-- {{ dd($rows->post) }} --}}
                    @if(isset($rows->post->bannerImage->original_image))
                        <img class="desk_image" height="350px" src="{{asset($rows->post->bannerImage->original_image)}}" alt="">
                    @endif
                    @if(isset($rows->post->respBannerImage))
                        <img class="resp_image" height="350px" src="{{asset($rows->post->respBannerImage->original_image)}}" alt="">
                    @else
                        <img class="resp_image" height="350px" src="{{asset($rows->post->bannerImage->original_image)}}" alt="">
                    @endif
                </div>
                <div class="banner_inner_block">

                    <div class="main_container">
                        <div class="banner_contect">
                            <div class="banner_content_inner">
                                <img src="/images/Terminated Banner-01.jpg" alt="Descriptive Alt Text" class="static-image" />
                                {{-- <h1 class="title"> <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}"> {{ Str::limit($rows->post->title, 40) }} </a><span class="sub_ttl">{{ __('breaking') }}</span></h1><br> --}}
                                {{--
                                <div class="view_secondary_btn">
                                    <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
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

    {{-- {{ dd($featuredSliderPosts) }} --}}
    <!-- Latest News Block -->
    <div class="latest_news_bg">
        <div class="main_container">
            <div class="latest_news_container">
                <h2 class="primary_title ">
                    {{--<span class="small_i">i</span> {{ __('news') }} --}}
                     {{ __('stories') }}</h2>

                <div id="sync2" class="latest_news_carousel owl-carousel">
                    @foreach($featuredSliderPosts as $rows)

                    <div class="latest_news_block">
                        <div class="img_block">
                            @if(isset($rows->post->bannerImage->original_image))
                                <img src="{{asset($rows->post->bannerImage->original_image)}}" alt="">
                            @endif
                        </div>
                        <div class="latest_news_content">
                          {{--  <h3 class="title"> <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}"> {{ Str::limit($rows->post->title, 24) }} </a></h3>
                          --}}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif


    <div class="main_container">
        <div class="news_container">

            @if(@count($featuredSubCategories) > 0)

                @foreach($featuredSubCategories as $sub_category_rows)


                    @php($subCategoryOtherPosts = $sub_category_rows->postCategory->whereNotIn('post_id',$featuredScheduledPostsIds)->sortByDesc('post_id')->values()->all())

                    @php($featuredScheduledPosts = $featuredScheduledPostsAll->where('sub_category_id',$sub_category_rows->id)->sortBy('order')->values())

                    @php($post_id_array = [])

                    @foreach($subCategoryOtherPosts as $key => $postCategory)

                        @if(!empty($postCategory->post))
                            @if($postCategory->post->visibility == 1 && $postCategory->post->featured == 1)

                            @php($post_id_array[$key] = $postCategory->post->id)

                            @endif
                        @endif
                    @endforeach

                    @php($subCategoryOtherPosts = $sub_category_rows->postCategory->whereIn('post_id',$post_id_array)->sortByDesc('post_id')->values()->all())


                    @php($indexCount = 0)
                    @php($indexDurationCount = 0)

                    @if(!empty($featuredScheduledPosts[$indexDurationCount]) || !empty($subCategoryOtherPosts[$indexCount]))

                        <div id="{{strtolower($sub_category_rows->sub_category_name)}}-news" class="category_container">
                            <h2 class="primary_title secondary_title">
                                {{--<span class="small_i">i</span>--}}
                                <a href="{{route('site.sub-category', ['category' => $sub_category_rows->category->slug,'slug'=> $sub_category_rows->slug])}}">  {{strtoupper($sub_category_rows->sub_category_name)}} </a></h2>
                            <div class="view_all_btn">
                                <a href="{{route('site.sub-category', ['category' => $sub_category_rows->category->slug,'slug'=> $sub_category_rows->slug])}}" class="view_primary_cta">{{ __('view_page') }}</a>
                            </div>
                            <div class="news_inner">
                                <!--LEFT BLOCK STARTED -->
                                <div class="left_col">
                                    @if(!empty($featuredScheduledPosts[$indexDurationCount]))
                                    <div class="news_block">
                                        <div class="image_block">
                                            <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}">
                                                @if(isset($featuredScheduledPosts[$indexDurationCount]->post->image))
                                                    <img src="{{asset($featuredScheduledPosts[$indexDurationCount]->post->image->original_image)}}" alt="">
                                                @else
                                                    <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                @endif
                                            </a>
                                        </div>
                                        <div class="news_content">
                                            <div class="view_secondary_btn">
                                                <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                            </div>
                                            <div class="news_content_inner">
                                                <div class="news_dtl">
                                                    <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}">{{$featuredScheduledPosts[$indexDurationCount]->post->title}} </a></h2>
                                                    {{--
                                                    <span class="text">{!! trimContent($featuredScheduledPosts[$indexDurationCount]->post->content,200)  !!}</span> --}}
                                                </div>

                                                <div class="news_date">
                                                    <span class="date">{{date('M d, y', strtotime($featuredScheduledPosts[$indexDurationCount]->post->created_at))}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @php($indexDurationCount = $indexDurationCount + 1)

                                    @else
                                        @if(!empty($subCategoryOtherPosts[$indexCount]))
                                        @if($subCategoryOtherPosts[$indexCount]->post->visibility != 1 || $subCategoryOtherPosts[$indexCount]->post->featured != 1)
                                            @php($indexCount = $indexCount + 1)
                                        @endif
                                        @if(!empty($subCategoryOtherPosts[$indexCount]))
                                            <div class="news_block">
                                                <div class="image_block">
                                                    <a href="{{ route('news.detail',['category' => $subCategoryOtherPosts[$indexCount]->category->slug,'slug'=> $subCategoryOtherPosts[$indexCount]->post->slug]) }}">
                                                        @if(isset($subCategoryOtherPosts[$indexCount]->post->image))
                                                            <img src="{{asset($subCategoryOtherPosts[$indexCount]->post->image->custom_medium_image)}}" alt="">
                                                        @else
                                                            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                        @endif
                                                    </a>
                                                </div>
                                                <div class="news_content">
                                                    <div class="view_secondary_btn">
                                                        <a href="{{ route('news.detail',['category' => $subCategoryOtherPosts[$indexCount]->category->slug,'slug'=> $subCategoryOtherPosts[$indexCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                    </div>
                                                    <div class="news_content_inner">
                                                        <div class="news_dtl">
                                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $subCategoryOtherPosts[$indexCount]->category->slug,'slug'=> $subCategoryOtherPosts[$indexCount]->post->slug]) }}">{{$subCategoryOtherPosts[$indexCount]->post->title}} </a></h2>
                                                            {{--
                                                            <span class="text">{!! trimContent($subCategoryOtherPosts[$indexCount]->post->content,200)  !!}</span>
                                                            --}}
                                                        </div>

                                                        <div class="news_date">
                                                            <span class="date">{{date('M d, y', strtotime($subCategoryOtherPosts[$indexCount]->post->created_at))}}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @php($indexCount = $indexCount + 1)
                                        @endif

                                        @endif
                                    @endif
                                </div>
                                <!--LEFT BLOCK ENDED  -->
                                <div class="right_col">
                                    @if(!empty($featuredScheduledPosts[$indexDurationCount]))

                                        <div class="news_block">
                                            <div class="image_block">
                                                <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}">
                                                    @if(isset($featuredScheduledPosts[$indexDurationCount]->post->image))
                                                        <img src="{{asset($featuredScheduledPosts[$indexDurationCount]->post->image->original_image)}}" alt="">
                                                    @else
                                                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                    @endif
                                                </a>
                                            </div>
                                            <div class="news_content">
                                                <div class="view_secondary_btn">
                                                    <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                </div>
                                                <div class="news_content_inner">
                                                    <div class="news_dtl">
                                                        <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}">{{$featuredScheduledPosts[$indexDurationCount]->post->title}} </a></h2>
                                                        {{--
                                                        <span class="text">{!! trimContent($featuredScheduledPosts[$indexDurationCount]->post->content,200)  !!}</span> --}}
                                                    </div>

                                                    <div class="news_date">
                                                        <span class="date">{{date('M d, y', strtotime($featuredScheduledPosts[$indexDurationCount]->post->created_at))}}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @php($indexDurationCount = $indexDurationCount + 1)

                                    @else
                                        @if(!empty($subCategoryOtherPosts[$indexCount]))
                                        @if($subCategoryOtherPosts[$indexCount]->post->visibility != 1 || $subCategoryOtherPosts[$indexCount]->post->featured != 1)
                                            @php($indexCount = $indexCount + 1)
                                        @endif

                                        @if(!empty($subCategoryOtherPosts[$indexCount]))
                                            <div class="news_block">
                                                <div class="image_block">
                                                    <a href="{{ route('news.detail',['category' => $subCategoryOtherPosts[$indexCount]->category->slug,'slug'=> $subCategoryOtherPosts[$indexCount]->post->slug]) }}">
                                                    @if(isset($subCategoryOtherPosts[$indexCount]->post->image))
                                                        <img src="{{asset($subCategoryOtherPosts[$indexCount]->post->image->custom_medium_image)}}" alt=""></a>
                                                    @else
                                                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                    @endif
                                                </div>
                                                <div class="news_content">
                                                    <div class="view_secondary_btn">
                                                        <a href="{{ route('news.detail',['category' => $subCategoryOtherPosts[$indexCount]->category->slug,'slug'=> $subCategoryOtherPosts[$indexCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                    </div>
                                                    <div class="news_content_inner">
                                                        <div class="news_dtl">
                                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $subCategoryOtherPosts[$indexCount]->category->slug,'slug'=> $subCategoryOtherPosts[$indexCount]->post->slug]) }}">{{$subCategoryOtherPosts[$indexCount]->post->title}}</a></h2>
                                                            {{--  <span class="text">{!! trimContent($subCategoryOtherPosts[$indexCount]->post->content,100)  !!} </span> --}}
                                                        </div>

                                                        <div class="news_date">
                                                            <span class="date">{{date('M d, y', strtotime($subCategoryOtherPosts[$indexCount]->post->created_at))}}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @php($indexCount = $indexCount + 1)
                                        @endif
                                        @endif
                                    @endif

                                    @if(!empty($featuredScheduledPosts[$indexDurationCount]))

                                        <div class="news_block">
                                            <div class="image_block">
                                                <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}">
                                                    @if(isset($featuredScheduledPosts[$indexDurationCount]->post->image))
                                                        <img src="{{asset($featuredScheduledPosts[$indexDurationCount]->post->image->original_image)}}" alt="">
                                                    @else
                                                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                    @endif
                                                </a>
                                            </div>
                                            <div class="news_content">
                                                <div class="view_secondary_btn">
                                                    <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                </div>
                                                <div class="news_content_inner">
                                                    <div class="news_dtl">
                                                        <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}">{{$featuredScheduledPosts[$indexDurationCount]->post->title}} </a></h2>
                                                       {{--
                                                        <span class="text">{!! trimContent($featuredScheduledPosts[$indexDurationCount]->post->content,200)  !!}</span>
                                                        --}}
                                                    </div>

                                                    <div class="news_date">
                                                        <span class="date">{{date('M d, y', strtotime($featuredScheduledPosts[$indexDurationCount]->post->created_at))}}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @php($indexDurationCount = $indexDurationCount + 1)

                                    @else
                                        @if(!empty($subCategoryOtherPosts[$indexCount]))

                                        @if($subCategoryOtherPosts[$indexCount]->post->visibility != 1 || $subCategoryOtherPosts[$indexCount]->post->featured != 1)
                                            @php($indexCount = $indexCount + 1)
                                        @endif

                                        @if(!empty($subCategoryOtherPosts[$indexCount]))

                                            <div class="news_block">
                                                <div class="image_block">
                                                    <a href="{{ route('news.detail',['category' => $subCategoryOtherPosts[$indexCount]->category->slug,'slug'=> $subCategoryOtherPosts[$indexCount]->post->slug]) }}">
                                                    @if(isset($subCategoryOtherPosts[$indexCount]->post->image))
                                                            <img src="{{asset($subCategoryOtherPosts[$indexCount]->post->image->custom_medium_image)}}">
                                                    @else
                                                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                    @endif
                                                    </a>
                                                </div>
                                                <div class="news_content">
                                                    <div class="view_secondary_btn">
                                                        <a href="{{ route('news.detail',['category' => $subCategoryOtherPosts[$indexCount]->category->slug,'slug'=> $subCategoryOtherPosts[$indexCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                    </div>
                                                    <div class="news_content_inner">
                                                        <div class="news_dtl">
                                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $subCategoryOtherPosts[$indexCount]->category->slug,'slug'=> $subCategoryOtherPosts[$indexCount]->post->slug]) }}">{{$subCategoryOtherPosts[$indexCount]->post->title}}</a></h2>
                                                            {{--  <span class="text">{!! trimContent($subCategoryOtherPosts[$indexCount]->post->content,100)  !!}</span> --}}
                                                        </div>

                                                        <div class="news_date">
                                                            <span class="date">{{date('M d, y', strtotime($subCategoryOtherPosts[$indexCount]->post->created_at))}}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @php($indexCount = $indexCount + 1)

                                        @endif
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            @endif

            {{--

            @if(@count($galleryImages) > 0)

                @if($language->text_direction == "LTR")
                    @php($category_slug = "xinhua-pakistan-service" )
                    @php($sub_category_slug = "xinhua-photo-bank")
                @else
                    @php($category_slug = "شِنہوا-پاکستان-سروس" )
                    @php($sub_category_slug = "شنہوا-فوٹو-بینک")

                @endif

                <div class="video_container">
                    <h2 class="primary_title secondary_title" >
                          <a href="{{route('site.sub-category', ['category' => $category_slug,'slug'=> $sub_category_slug])}}"> {{ __('photos') }} </a></h2>
                    <div class="news_video_btn">
                        <a href="{{route('site.sub-category', ['category' => $category_slug,'slug'=> $sub_category_slug])}}" class="view_primary_cta">{{ __('view_all') }}</a>
                    </div>
                    <div class="news_video_inner">
                        <div class="news_video_carousel owl-carousel">
                            @include('site.partials.components.gallery_images')
                        </div>
                    </div>
                </div>
            @endif

            @if(@count($galleryVideos) > 0)

                @if($language->text_direction == "LTR")
                    @php($category_slug      = "xinhua-pakistan-service" )
                    @php($sub_category_slug  = "xinhua-pakistan-video-service")
                @else
                    @php($category_slug     = "شِنہوا-پاکستان-سروس" )
                    @php($sub_category_slug = "شِنہواپاکستان-ویڈیوسروس" )
                @endif

                <div class="video_container">
                    <h2 class="primary_title secondary_title>
                          <a href="{{route('site.sub-category', ['category' => $category_slug,'slug'=> $sub_category_slug])}}" >{{ __('videos') }} </a></h2>
                    <div class="news_video_btn">
                        <a href="{{route('site.sub-category', ['category' => $category_slug,'slug'=> $sub_category_slug])}}" class="view_primary_cta">{{ __('view_all') }}</a>
                    </div>

                    <div class="news_video_inner">
                        <div class="news_video_carousel owl-carousel">
                            @include('site.partials.components.gallery_videos')
                        </div>
                    </div>

                </div>
            @endif
            --}}
        </div>
    </div>
@endsection
