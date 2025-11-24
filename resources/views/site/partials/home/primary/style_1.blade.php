<section>
    @push('style')
    <link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
    <style>

@font-face {
  font-family: 'avenir'; 
  src: url('../fonts/AVENIRLTSTD-BLACK.otf') format('opentype');
}

body {
  font-family: 'avenir', 'AVENIRLTSTD-BLACK';
}

        .articles_grid{
            display: grid;
            grid-template-columns: 1fr 1fr; 
            row-gap: 1vw;
            column-gap: 1vw;
        }

        .grid_all{
            display: grid;
            grid-template-columns: 1fr 1fr 1fr; 
            row-gap: 1vw;
            column-gap: 1vw;

        }

        .podcast_grid{
           display: grid;
           grid-template-columns: 1fr 1fr 1fr 1fr; 
           row-gap: 1vw;
           column-gap: 1vw;
     
    }
    .articles_date{
        padding-top: 7px;
        font-size:11px;
        width: 11.5%;
        margin-right:29px;
    }
    .articles_button{
        float: right;
        margin-bottom:5px;
        margin-right:29px;
    }
    .titles{
        margin-left:18px;
        width:100%;
        font-size:19px;
    }
    .videos_date{
        padding-top: 7px;
        font-size:11px;
        width: 17.5%;
        margin-right:-3px;
        color: gray;
    }

.h_left{
    width: 50%
}
.h_right{
    width: 50%
}

    @media (max-width: 768px) {
   .all_mobile{
     display: flex;
     flex-direction: column;
   } 
   .mobile_element{
     width: 100%;
     margin: auto;
   }
   .article_mobile{
    margin-bottom: 2vw;
   }

    .vm_btn{
        display: none;
    }
    .video_section_img{
        height: 100% !important;
    }
    .view_secondary_cta{
        font-size: 13px;
        padding: 0px 8px;
        line-height: 20px; 
        font-weight: 400; 
        color: #000; 
        background-color:#d1d2d4; 
        text-transform: uppercase; 
        letter-spacing: .5px; 
        border:1px solid #a9a9a9; 
        display: inline-block; 
        padding-top:0px; 
        box-sizing: border-box; 
        transition: .3s ease-in-out;
    }

    .articles_date{
        padding-top: 7px;
        font-size:11px;
        width: 23.5%;
        margin-right:10px;
        color: #000;
    }
    .articles_button{
        float: right;
        margin-bottom:5px;
        margin-right:10px;
        font-size: 9px;
        padding: 0px 2px;
    }
    .primary_title{
        font-weight:bolder;
        font-size: 15px;
        width: 100%;
    }
    .titles{
        margin-left:8px;
        width:100%;
        font-size:14px;
    }
    .videos_date{
        padding-top: 7px;
        font-size:11px;
        width: 23.5%;
        margin-right:5px;
        color: gray;
    }

}

    
        
    </style>
@endpush
    @include('site.partials.breaking_news')

    <div class="main_banner_container">
        <div id="sync1" class="banner_carousel owl-carousel">
        @if(@count($featuredSliderPosts) > 0)
            @foreach($featuredSliderPosts as $rows)
            <div class="banner_block">
                <div class="banner_image">
                    @if(isset($rows->post->bannerImage))
                        <img class="desk_image" height="350px" src="{{asset($rows->post->bannerImage->original_image)}}" alt="">
                    @endif
                    @if(isset($rows->post->respBannerImage))
                        <img class="resp_image"  src="{{asset($rows->post->respBannerImage->original_image)}}" alt="">
                    @else
                        <img class="resp_image"  src="{{asset($rows->post->bannerImage->original_image)}}" alt="">
                    @endif

                </div>
                <div class="banner_inner_block">
                    <div class="main_container">
                        <div class="banner_contect">
                            <div class="banner_content_inner">
                                <h1 class="title"> <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}"> {{$rows->post->title}} </a><span class="sub_ttl">{{ __('breaking') }}</span></h1>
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
        @endif 
        </div>
    </div>
    
    @if(@count($featuredSliderPosts) > 0)
    <div class="latest_news_bg">
        <div class="main_container">
            <div class="latest_news_container">
                <h2 class="primary_title"><span class="small_i">i</span> {{ __('news') }} {{ __('stories') }}</h2>
                
                <div id="sync2" class="latest_news_carousel owl-carousel">
                    @foreach($featuredSliderPosts as $rows)
                    
                    <div class="latest_news_block">
                        <div class="img_block">
                            @if(isset($rows->post->bannerImage->original_image))
                            <img src="{{asset($rows->post->bannerImage->original_image)}}" alt="">
                            @endif
                        </div>
                        <div class="latest_news_content">
                          {{--  <h3 class="title"> <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}"> {{ Str::limit($rows->title, 24) }} </a></h3>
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
            @if(@count($featuredCategories) > 0)

                @foreach($featuredCategories as $category_rows)

                {{--@php($categoryOtherPosts = $category_rows->postCategory->whereNotIn('post_id',$featuredScheduledPostsIds)->sortByDesc('post_id')->values()->all())--}}

                {{--@php($post_id_array = [])--}}

                {{--@foreach($categoryOtherPosts as $key => $postCategory)
                    
                    @if(!empty($postCategory->post))
                        @if($postCategory->post->visibility == 1 && $postCategory->post->featured == 1)
                            
                        @php($post_id_array[$key] = $postCategory->post->id)
                    
                        @endif
                    @endif
                @endforeach--}}

                {{--@php($categoryOtherPosts = $category_rows->postCategory->whereIn('post_id',['60817'])->sortByDesc('post_id')->values()->all())--}}

                @php($categoryOtherPosts = \Modules\Post\Entities\Post::select("posts.*")->distinct()
                ->join('post_category', function($join) use ($category_rows)
                {
                    $join->on("posts.id", "=","post_category.post_id")
                    ->where('post_category.category_id','=',$category_rows->id)
                    ->where('posts.visibility', 1)
                    ->where('posts.featured', 1);

                })->orderBy('id','DESC')->limit(12)->get())
			
                @php($featuredScheduledPosts = $featuredScheduledPostsAll->where('category_id',$category_rows->id)->sortBy('order')->values())
                @php($indexCount = 0)

                @php($indexDurationCount = 0)

                    @if(!empty($featuredScheduledPosts[$indexDurationCount]) || !empty($categoryOtherPosts[$indexCount]))

                    @if(isset($categoryOtherPosts[$indexCount]) || isset($featuredScheduledPosts[$indexDurationCount]->post))
                                    
                        <div style="margin-top: 3px;" id="{{strtolower($category_rows->category_name)}}-news" class="category_container">
                            <h2 class="primary_title"><a href="{{route('site.category', ['slug' => $category_rows->slug])}}" > 
                            @if(!str_contains($category_rows->slug, 'pak-saudi-service') && !str_contains($category_rows->slug, 'پاک-سعودی-سروس') && !str_contains($category_rows->slug, 'xinhua-pakistan-service') && !str_contains($category_rows->slug, 'شِنہوا-پاکستان-سروس'))
                                <span class="small_i">i</span> 
                            @endif
                            {{strtoupper($category_rows->category_name)}} </a></h2>
                            <div class="view_all_btn">
                                <a href="{{route('site.category', ['slug' => $category_rows->slug])}}" class="view_primary_cta">{{ __('view_page') }} </a>
                            </div>
                            <div class="news_inner">    
                                <!--LEFT BLOCK STARTED -->
                                <div class="left_col">
                                    @if(!empty($featuredScheduledPosts[$indexDurationCount]) )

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
                                            <!-- <div class="view_secondary_btn">
                                                <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                            </div> -->
                                            <div class="news_content_inner">
                                                <div class="news_dtl">
                                                    <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}">{{$featuredScheduledPosts[$indexDurationCount]->post->title}} </a></h2>
                                                    {{--
                                                    <span class="text">{!! trimContent($featuredScheduledPosts[$indexDurationCount]->post->content,200)  !!}</span> --}}
                                                </div>

                                                <div class="news_date">
                                                    <span class="date">{{date('M d, y', strtotime($featuredScheduledPosts[$indexDurationCount]->post->created_at))}}</span>
                                                </div>
                                                 <div class="view_secondary_btn">
                                                <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                    @php($indexDurationCount = $indexDurationCount + 1)

                                    @else
                                        @if(isset($categoryOtherPosts[$indexCount]) )
                                            
                                            @if(!empty($categoryOtherPosts[$indexCount]))
                                                @if($categoryOtherPosts[$indexCount]->visibility != 1 || $categoryOtherPosts[$indexCount]->featured != 1)
                                                    @php($indexCount = $indexCount + 1)
                                                @endif

                                                <div class="news_block">
                                                    <div class="image_block">
                                                        <a href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}">
                                                            @if(isset($categoryOtherPosts[$indexCount]->image))
                                                                <img src="{{asset($categoryOtherPosts[$indexCount]->image->custom_medium_image)}}" alt="">
                                                            @else
                                                                <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                            @endif
                                                        </a>
                                                    </div>
                                                    <div class="news_content">
                                                        <!-- <div class="view_secondary_btn">
                                                            <a href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                        </div> -->
                                                        <div class="news_content_inner">
                                                            <div class="news_dtl">
                                                                <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}">{{$categoryOtherPosts[$indexCount]->title}} </a></h2>
                                                                {{--
                                                                <span class="text">{!! trimContent($categoryOtherPosts[$indexCount]->content,200)  !!}</span>
                                                                --}}
                                                            </div>

                                                            <div class="news_date">
                                                                <span style="margin-right:25px;" class="date">{{date('M d, y', strtotime($categoryOtherPosts[$indexCount]->created_at))}}</span>
                                                            </div>
                                                             <div class="view_secondary_btn">
                                                            <a style="margin-right:44px;" href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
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
                                            <!-- <div class="view_secondary_btn">
                                                <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                            </div> -->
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
                                                  <div class="view_secondary_btn">
                                                <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                    @php($indexDurationCount = $indexDurationCount + 1)

                                    @else
                                        @if(isset($categoryOtherPosts[$indexCount]) )

                                            @if(!empty($categoryOtherPosts[$indexCount]))

                                            @if($categoryOtherPosts[$indexCount]->visibility != 1 || $categoryOtherPosts[$indexCount]->featured != 1)
                                                @php($indexCount = $indexCount + 1)
                                            @endif
                                            <div class="news_block">
                                                <div class="image_block">
                                                    <a href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}">
                                                    @if(isset($categoryOtherPosts[$indexCount]->image))
                                                        <img src="{{asset($categoryOtherPosts[$indexCount]->image->custom_medium_image)}}" alt="">
                                                    @else
                                                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                    @endif
													</a>
                                                </div>
                                                <div class="news_content">
                                                    <!-- <div class="view_secondary_btn">
                                                        <a href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                    </div> -->
                                                    <div class="news_content_inner">
                                                        <div class="news_dtl">
                                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}">{{$categoryOtherPosts[$indexCount]->title}} </a></h2>
                                                            {{--  <span class="text">{!! trimContent($categoryOtherPosts[$indexCount]->content,100)  !!} </span> --}}
                                                        </div>

                                                        <div class="news_date">
                                                            <span style="margin-right:5px;" class="date">{{date('M d, y', strtotime($categoryOtherPosts[$indexCount]->created_at))}}</span>
                                                        </div>
                                                         <div class="view_secondary_btn">
                                                        <a style="margin-right:25px;" href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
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
                                                  <div class="view_secondary_btn">
                                                <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                    @php($indexDurationCount = $indexDurationCount + 1)

                                    @else
                                        @if(isset($categoryOtherPosts[$indexCount]) )

                                            @if(!empty($categoryOtherPosts[$indexCount]) )
                                            @if($categoryOtherPosts[$indexCount]->visibility != 1 || $categoryOtherPosts[$indexCount]->featured != 1)
                                                @php($indexCount = $indexCount + 1)
                                            @endif

                                            @if(!empty($categoryOtherPosts[$indexCount]) )

                                            <div class="news_block">
                                                <div class="image_block">
                                                    <a href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}">
                                                    @if(isset($categoryOtherPosts[$indexCount]->image))
                                                            <img src="{{asset($categoryOtherPosts[$indexCount]->image->custom_medium_image)}}">
                                                    @else
                                                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                    @endif
                                                    </a>
                                                </div>
                                                <div class="news_content">
                                                    <!-- <div class="view_secondary_btn">
                                                        <a href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                    </div> -->
                                                    <div class="news_content_inner">
                                                        <div class="news_dtl">
                                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}">{{$categoryOtherPosts[$indexCount]->title}}</a></h2>
                                                            {{--  <span class="text">{!! trimContent($categoryOtherPosts[$indexCount]->content,100)  !!}</span> --}}
                                                        </div>

                                                        <div class="news_date">
                                                            <span style="margin-right: 5px;" class="date">{{date('M d, y', strtotime($categoryOtherPosts[$indexCount]->created_at))}}</span>
                                                        </div>
                                                          <div class="view_secondary_btn">
                                                        <a style="margin-right: 25px;" href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @php($indexCount = $indexCount + 1)

                                            @endif
                                            @endif
                                        @endif
                                    @endif
                                </div>  
                            </div>  
                        </div>  
                    @endif
                    @endif
                @endforeach
            @endif

            
            <!--@if(@count($galleryImages) > 0)-->

            <!--    @if($language->text_direction == "LTR")-->
            <!--        @php($slug = "photos")-->
            <!--    @else-->
            <!--        @php($slug = "تصاویر" )-->
            <!--    @endif-->
            <!--    <div class="social_media_container">-->

            <!--        <h2 class="primary_title" style="padding-top:10px;"><a href="{{route('site.category', ['slug' => $slug])}}" >  <span class="small_i">i</span> {{ __('news') }}  {{ __('photos') }} </a></h2>-->
            <!--        <div class="news_video_btn">-->
            <!--            <a href="{{route('site.category', ['slug' => $slug])}}" class="view_primary_cta">{{ __('view_all') }}</a>-->
            <!--        </div>-->
            <!--            @include('site.partials.components.gallery_images')-->
            <!--    </div>-->
            <!--@endif-->

            <!--@if(@count($galleryVideos) > 0)-->

            <!--@php($curr_category = Modules\Post\Entities\Category::where('slug', 'like', '%' . "gallery" . '%')->first())-->

            <!--    @if($language->text_direction == "LTR")-->
            <!--        @php($slug = "videos")-->
            <!--    @else-->
            <!--        @php($slug = "ویڈیوز" )-->
            <!--    @endif-->
            <!--        <h2 class="primary_title"><a href="{{route('site.category', ['slug' => $slug])}}"> <span class="small_i">i</span> {{ __('news') }}  {{ __('videos') }} </a></h2>-->
            <!--        <div class="news_video_btn">-->
            <!--            <a href="{{route('site.category', ['slug' => $slug])}}" class="view_primary_cta">{{ __('view_all') }}</a>-->
            <!--        </div>-->
            <!--            @include('site.partials.components.gallery_videos')-->
            <!--@endif-->

            {{-- <div class="general" > --}}
                <div class="top_area">
                    <div class="h_left" style="padding-bottom: 15px;">
                        <h2 class="primary_title h_black_caps">
                            <a class="h_black_caps" href="{{ route('site.sub-category', ['category' => 'inp-wealthpk', 'slug' => 'articles']) }}">
                                {{ __(ucwords($category->category_name)) }}/
                                <span style="font-weight:bolder;" class="h_red">{{ __('Articles') }}</span>
                            </a>
                        </h2>
                    </div>
                    <div class="view_all_btn h_right">
                        <a href="{{ route('site.sub-category', ['category' => 'inp-wealthpk', 'slug' => 'articles']) }}"> <button class="view_primary_cta top_btn">{{ __('view_page') }}</button> </a>
                    </div>
                </div>
            
            
                {{-- articles starts here.... --}}
            
                @if(@count($otherPosts) > 0)
                <div >
                    <div class="articles_grid all_mobile">
                        @foreach($otherPosts as $rows)
                        @if($rows->post->visibility == 1)
                        <div style="border: 1px solid #dedede;" class="mobile_element article_mobile">
                            <div class="articles_inner_top">
                                @if(isset($rows->post->image))
                                <a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}">
                                    <img style="max-width: 100%" class="articles_img" src="{{asset($rows->post->image->custom_medium_image)}}" alt="">
                                </a>
                                @else
                                    <img style="max-width: 100%" class="articles_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                                @endif
                            </div>
            
            
            
                            <div class="article_inner_bottom">
                                <div>
                                    <div style="display: flex; justify-content: space-between;" class="article_lower_left">
                                        <h2 class="secondary_title titles"><a style="display: -webkit-box; -webkit-line-clamp:3;-webkit-box-orient:vertical; width:85%;" href="{{ route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}">{{$rows->post->title}}</a></h2>
            
                                        {{-- <h2 style="margin-left:8px;" class="secondary_title"><a style="overflow: hidden; text-overflow:ellipsis; width:85%;">{{$rows->post->title}}</a></h2> --}}
                                        <span class="date articles_date">{{date('M d, y', strtotime($rows->post->duration ? $rows->post->duration : $rows->post->created_at ))}}</span>
                                    </div>
                                    <div class="view_secondary_btn">
                                        <a href="{{ route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="view_secondary_cta articles_button">{{ __('view_more') }}</a>
                                    </div> 
                                </div>
                            </div>
            
            
            
                            {{-- <div style="padding: 1vw;"  class="article_inner_bottom"> --}}
            
                                {{-- <div style="justify-content: space-evenly;" class="flex">
                                    <div class="article_lower_left">
                                        <h1 style="font-size: large;font-weight: 600;" class="secondary_title h_black">{{$rows->post->title}}</h1>
                                    </div>
                                    <div class="article_lower_right">
                                        <p style="padding-bottom: 10px; font-size: 14px;">{{date('M d, y', strtotime($rows->post->duration ? $rows->post->duration : $rows->post->created_at ))}}</p>
                                        <a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="view_secondary_cta_custom"><span>{{ __('view_more') }}</span></a>
            
                                    </div>
                                </div> --}}
            
            
                                {{-- <div style="justify-content: space-between;" class="flex">
                                    <div class="article_lower_left">
                                        <h6 class="p_grey">{{$rows->post->title}}</h6>
                                    </div>
                                    <div class="article_lower_right">
                                        <p class="h_black">{{date('M d, y', strtotime($rows->post->created_at))}}</p>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
            
                        @endif
                        @endforeach
                    </div>
            
                </div>
                @endif
            {{-- </div> --}}

            <!-- section two vids start over here... -->
    {{-- <div class="general" > --}}
        <div style="margin-top:2vw;" class="top_area">
            <div class="h_left" style="padding-bottom: 15px;">
                <h2 class="primary_title h_black_caps"><a class="h_black_caps" href="{{ route('site.sub-category', ['category' => 'inp-wealthpk', 'slug' => 'videos_wpk']) }}">{{__(ucwords($category->category_name))}}/ <span style="font-weight:bolder;" class="h_red">{{ __('Videos') }}</span></a></h2>

            </div>
            <div class="h_right">
                <a href="{{ route('site.sub-category', ['category' => 'inp-wealthpk', 'slug' => 'videos_wpk']) }}"> <button class="view_primary_cta top_btn">{{ __('view_page') }}</button> </a>
            </div>
        
        </div>
        <div class="grid_all all_mobile">
                @foreach($galleryVideosWpk as $item)
                
                {{-- <div class="mobile_element">
                    @if(!empty($item->video))
                    <a data-fancybox="video-gallery" href="{{asset($item->original)}}"  id="openPopUp" class="profile pop">
                    @else
                    <a href="#popUp" data-title="{{$item->title}}" data-video-url="" id="openPopUp" class="profile pop">
                    @endif 
                    @if(isset($item->og_image))
                    <img alt="" src="{{asset($item->og_image)}}"  class="video_section_img" />
                    <img alt="" class="customestyle" src="{{asset('images/video_playicon.png')}}"/>
                    @else
                    <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                    @endif
                </a>
                <h2 class="h_black" style="font-weight: 600;">{{ $item->title }}</h2>
                <p style="padding-top: 10px;">{{ $item->description }}</p>
                </div> --}}

                <a href="{{ route('video.detail',[$item->video_id,"videos_wpk"]) }}">
                    {{-- {{ dd($item) }} --}}
                    <div class="custom_content">
                      <img src="{{ asset($item->og_image) }}" alt="{{ $item->title }}" class="video_section_img">
                      <!--<img alt="" class="customestyle" src="{{asset('images/video_playicon.png')}}"/>-->
                      <div style="display: flex;">
                        <h2 class="h_black titles">{{ $item->title }}</h2>
                        <span class="date videos_date">{{ date('M d, y', strtotime($item->created_at)) }}</span>
                    
                    </div>
                      {{-- <h4 class="h_black">{{ $item->title }}</h4> --}}
                      {{-- <p class="h_black">{{ $item->description }}</p> --}}
                  </div>   
                </a>                        
                
                @endforeach                
        </div>


    {{-- </div> --}}

    <!-- section two vids ends over here.... -->

    <!-- section two photos start over here... -->
    {{-- <div class="general" > --}}
        <div style="margin-top:2vw;" class="top_area">
            <div class="h_left" style="padding-bottom: 15px;">
                <h2 class="primary_title h_black_caps"><a class="h_black_caps" href="{{ route('site.sub-category', ['category' => 'inp-wealthpk', 'slug' => 'photos_wpk']) }}">{{__(ucwords($category->category_name))}}/ <span style="font-weight: bolder;" class="h_red">photos</span></a></h2>
            </div>
            <div class="h_right">
                <a href="{{ route('site.sub-category', ['category' => 'inp-wealthpk', 'slug' => 'photos_wpk']) }}"> <button class="view_primary_cta top_btn">{{ __('view_page') }}</button> </a>
            </div>
            
        </div>
        <div class="grid_all all_mobile">
            {{-- {{ dd($galleryImages) }} --}}
            @foreach ($galleryImagesWpk as $item)
            <div class="custom_content">
                <a href="{{ route('site.sub_category_name_photos_wpk', ['category' => $item->category_id, 'slug' => $item->slug]) }}">

                <!--<a href="{{ asset($item->original_image) }}" data-fancybox="gallery-images" data-caption="{{ $item->sub_category_name }}">-->
                    <img src="{{ asset($item->original_image) }}" alt="{{ $item->sub_category_name }}" class="video_section_img" style="height:14vw">
                </a>
                <h2 class="h_black" style="font-weight: 600;"><a class="h_black" href="{{ route('site.sub_category_name_photos_wpk', ['category' => $item->category_id, 'slug' => $item->slug]) }}">{{ $item->sub_category_name }}</a></h2>
            </div>   
            @endforeach
        </div>

    {{-- </div> --}}

    <!-- section two photos ends over here.... -->





    <!-- section podcast starts over here... -->
    {{-- <div  class="general" > --}}
        <div class="podcast_section">
            <div style="margin-top:2vw;" class="top_area">
                <div class="h_left" style="padding-bottom: 15px;">
                    <h2 class="primary_title h_black_caps"><a class="h_black_caps" href="{{ route('site.sub-category', ['category' => 'inp-wealthpk', 'slug' => 'podcast']) }}">{{__(ucwords($category->category_name))}}/ <span style="font-weight:bolder;" class="h_red">podcast</span></a></h2>

                </div>
                <div class="h_right">
                    <a  href="{{ route('site.sub-category', ['category' => 'inp-wealthpk', 'slug' => 'podcast']) }}"> <button  class="view_primary_cta top_btn">{{ __('view_page') }}</button> </a>
                </div>
           
            </div>

            <div class="podcast_grid all_mobile" >
                @foreach ($audios as $index => $item)
                    <div class="podcast_element mobile_element">
                        <img data-toggle="modal" data-target="#myModal_{{ $item->id }}" src="{{ asset($item->banner) }}" alt="" class="openButton podcast_img">
                        <div class="podcast_element_inner">
                            <h6 
                            style="font-weight: 600; font-size:x-small; " class="h_black">{{ $item->title }}
                            </h6>
                            <p style="font-size: xx-small; margin-top: 0%;" class="p_grey">
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Facere, maxime veniam. Reprehenderit labore illum recusandae!
                            </p>
                        </div>
                    </div>
            
                    <div class="modal fade" id="myModal_{{ $item->id }}">
                        <div class="modal-dialog">
                            <div class="modal-content">
                        
                            <!-- Modal Header -->
                            <div class="modal-header">
                                <h4 class="modal-title"> </h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                        
                            <!-- Modal Body -->
                            <div class="modal-body">
                                <img id="openButton" src="{{ asset($item->banner) }}" alt="" class="podcast_pg_img">
                                <h6 style="text-align: center" class="h_black">{{ $item->title }}</h6>
                                <h6 style="margin-bottom: 1vw" class="p_grey">Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto, sed.</h6>
                                <h4 style="margin-bottom: 1vw"  class="h_black">22/12/2023</h4>
                                <audio controls class="audio-player"[] style="width:100%">
                                    <source src="{{ asset($item->original) }}" type="audio/mpeg">
                                        <source src="{{ asset($item->original) }}" type="audio/wav">
                                            <source src="{{ asset($item->original) }}" type="audio/mp3">
                
                                        Your browser does not support the audio element.
                                </audio>
                            </div>
                            <!-- Modal Footer -->
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    {{-- </div> --}}

                <!--<div class="social_media_container">-->
                <!--    <h2 class="primary_title"> <a href="#"> <span class="small_i">i</span> {{ __('news') }}  {{ __('social') }} <a></h2>-->
                <!--    @include('site.partials.components.social_media')-->

                <!--</div>-->
        </div>

    </div>

</section>