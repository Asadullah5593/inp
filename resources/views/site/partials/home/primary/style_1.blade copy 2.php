<section>
    @include('site.partials.breaking_news')

    <div class="main_banner_container">
        <div id="sync1" class="banner_carousel owl-carousel">
        @if(@count($featuredSliderPosts) > 0)
           
            @foreach($featuredSliderPosts as $post)
            <div class="banner_block">
                <div class="banner_image">
                    @if(isset($post->bannerImage))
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
                                <h1 class="title"> <a href="{{ route('news.detail',['category' => $post->category->slug,'slug'=> $post->slug]) }}"> {{ Str::limit($post->title, 22) }} </a></h1>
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
        @endif 
        </div>
    </div>
    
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

        @if(@count($featuredCategories) > 0)

            @foreach($featuredCategories as $category_rows)

            @php($featuredCategoryPosts = $featuredPosts->where('category_id',$category_rows->id))

                @if(!empty($featuredCategoryPosts[0]) || !empty($category_rows->post[0]))
                    <div id="{{strtolower($category_rows->category_name)}}-news" class="news_container">
                        <h2 class="primary_title"><span class="small_i">i</span>  {{ __('news') }} {{strtoupper($category_rows->category_name)}}</h2>
                        <div class="view_all_btn">
                            <a href="{{route('site.category', ['slug' => $category_rows->slug])}}" class="view_primary_cta">{{ __('view_page') }} </a>
                        </div>
                        <div class="news_inner">
                            @if(!empty($featuredCategoryPosts[0]))

                                <div class="left_col">
                                    <div class="news_block">
                                        <div class="image_block">
                                            
                                            <a href="{{ route('news.detail',['category' => $featuredCategoryPosts[0]->category->slug,'slug'=> $featuredCategoryPosts[0]->slug]) }}">
                                            
                                                @if(isset($featuredCategoryPosts[0]->image))
                                                    <img src="{{asset($featuredCategoryPosts[0]->image->original_image)}}" alt="">
                                                @else
                                                    <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                @endif
                                            </a>
                                        </div>
                                        <div class="news_content">
                                            <div class="view_secondary_btn">
                                                <a href="{{ route('news.detail',['category' => $featuredCategoryPosts[0]->category->slug,'slug'=> $featuredCategoryPosts[0]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                            </div>
                                            <div class="news_content_inner">
                                                <div class="news_dtl">
                                                    <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $featuredCategoryPosts[0]->category->slug,'slug'=> $featuredCategoryPosts[0]->slug]) }}">{{$featuredCategoryPosts[0]->title}} </a></h2>
                                                    <span class="text">{!! trimContent($featuredCategoryPosts[0]->content,550)  !!}</span>
                                                </div>

                                                <div class="news_date">
                                                    <span class="date">{{date('F d, Y', strtotime($featuredCategoryPosts[0]->created_at))}}</span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="right_col">
                                        @if(!empty($featuredCategoryPosts[1]))
                                            <div class="news_block">
                                                <div class="image_block">
                                                    <a href="{{ route('news.detail',['category' => $featuredCategoryPosts[1]->category->slug,'slug'=> $featuredCategoryPosts[1]->slug]) }}">
                                                    
                                                    @if(isset($featuredCategoryPosts[1]->image))
                                                    <img src="{{asset($featuredCategoryPosts[1]->image->original_image)}}" alt="">
                                                    @else
                                                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                    @endif
                                                    </a>
                                                </div>
                                                <div class="news_content">
                                                    <div class="view_secondary_btn">
                                                        <a href="{{ route('news.detail',['category' => $featuredCategoryPosts[1]->category->slug,'slug'=> $featuredCategoryPosts[1]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                    </div>
                                                    <div class="news_content_inner">
                                                        <div class="news_dtl">
                                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $featuredCategoryPosts[1]->category->slug,'slug'=> $featuredCategoryPosts[1]->slug]) }}">{{$featuredCategoryPosts[1]->title}}</a></h2>
                                                            {{--<span class="text">{!! trimContent($featuredCategoryPosts[1]->content,100)  !!}</span> --}}
                                                        </div>

                                                        <div class="news_date">
                                                            <span class="date">{{date('F d, Y', strtotime($featuredCategoryPosts[1]->created_at))}}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            @if(!empty($category_rows->post[1]))
                                                <div class="news_block">
                                                    <div class="image_block">
                                                        <a href="{{ route('news.detail',['category' => $category_rows->post[1]->category->slug,'slug'=> $category_rows->post[1]->slug]) }}">
                                                        
                                                        @if(isset($category_rows->post[1]->image))
                                                        <img src="{{asset($category_rows->post[1]->image->original_image)}}" alt="">
                                                        @else
                                                            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                        @endif
                                                        </a>
                                                    </div>
                                                    <div class="news_content">
                                                        <div class="view_secondary_btn">
                                                            <a href="{{ route('news.detail',['category' => $category_rows->post[1]->category->slug,'slug'=> $category_rows->post[1]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                        </div>
                                                        <div class="news_content_inner">
                                                            <div class="news_dtl">
                                                                <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $category_rows->post[1]->category->slug,'slug'=> $category_rows->post[1]->slug]) }}">{{$category_rows->post[1]->title}}</a></h2>
                                                                {{--<span class="text">{!! trimContent($category_rows->post[1]->content,100)  !!}</span> --}}
                                                            </div>

                                                            <div class="news_date">
                                                                <span class="date">{{date('F d, Y', strtotime($category_rows->post[1]->created_at))}}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endif

                                        @if(!empty($featuredCategoryPosts[2]))
                                            <div class="news_block">
                                                <div class="image_block">
                                                    <a href="{{ route('news.detail',['category' => $featuredCategoryPosts[2]->category->slug,'slug'=> $featuredCategoryPosts[2]->slug]) }}">
                                                    
                                                    @if(isset($featuredCategoryPosts[2]->image))
                                                    <img src="{{asset($featuredCategoryPosts[2]->image->original_image)}}" alt="">
                                                    @else
                                                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                    @endif
                                                    </a>
                                                </div>
                                                <div class="news_content">
                                                    <div class="view_secondary_btn">
                                                        <a href="{{ route('news.detail',['category' => $featuredCategoryPosts[2]->category->slug,'slug'=> $featuredCategoryPosts[2]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                    </div>
                                                    <div class="news_content_inner">
                                                        <div class="news_dtl">
                                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $featuredCategoryPosts[2]->category->slug,'slug'=> $featuredCategoryPosts[2]->slug]) }}">{{$featuredCategoryPosts[2]->title}}</a></h2>
                                                            {{--<span class="text">{!! trimContent($featuredCategoryPosts[2]->content,100)  !!}</span> --}}
                                                        </div>

                                                        <div class="news_date">
                                                            <span class="date">{{date('F d, Y', strtotime($featuredCategoryPosts[2]->created_at))}}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            @if(!empty($category_rows->post[2]))
                                                <div class="news_block">
                                                    <div class="image_block">
                                                        <a href="{{ route('news.detail',['category' => $category_rows->post[2]->category->slug,'slug'=> $category_rows->post[2]->slug]) }}">
                                                        
                                                        @if(isset($category_rows->post[2]->image))
                                                        <img src="{{asset($category_rows->post[2]->image->original_image)}}" alt="">
                                                        @else
                                                            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                        @endif
                                                        </a>
                                                    </div>
                                                    <div class="news_content">
                                                        <div class="view_secondary_btn">
                                                            <a href="{{ route('news.detail',['category' => $category_rows->post[2]->category->slug,'slug'=> $category_rows->post[2]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                        </div>
                                                        <div class="news_content_inner">
                                                            <div class="news_dtl">
                                                                <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $category_rows->post[2]->category->slug,'slug'=> $category_rows->post[2]->slug]) }}">{{$category_rows->post[2]->title}}</a></h2>
                                                                {{--<span class="text">{!! trimContent($category_rows->post[2]->content,100)  !!}</span> --}}
                                                            </div>

                                                            <div class="news_date">
                                                                <span class="date">{{date('F d, Y', strtotime($category_rows->post[2]->created_at))}}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endif
                               
                                </div>
                            @else

                            <!-- IF THERE IS NO FEATURED POST -->
                            @if(!empty($category_rows->post[0]))

                                <div class="left_col">
                                    <div class="news_block">
                                        <div class="image_block">
                                            
                                            <a href="{{ route('news.detail',['category' => $category_rows->post[0]->category->slug,'slug'=> $category_rows->post[0]->slug]) }}">
                                            
                                                @if(isset($category_rows->post[0]->image))
                                                    <img src="{{asset($category_rows->post[0]->image->original_image)}}" alt="">
                                                @else
                                                    <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                @endif
                                            </a>
                                        </div>
                                        <div class="news_content">
                                            <div class="view_secondary_btn">
                                                <a href="{{ route('news.detail',['category' => $category_rows->post[0]->category->slug,'slug'=> $category_rows->post[0]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                            </div>
                                            <div class="news_content_inner">
                                                <div class="news_dtl">
                                                    <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $category_rows->post[0]->category->slug,'slug'=> $category_rows->post[0]->slug]) }}">{{$category_rows->post[0]->title}} </a></h2>
                                                    <span class="text">{!! trimContent($category_rows->post[0]->content,550)  !!}</span>
                                                </div>

                                                <div class="news_date">
                                                    <span class="date">{{date('F d, Y', strtotime($category_rows->post[0]->created_at))}}</span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="right_col">
                                    @if(!empty($category_rows->post[1]))

                                    <div class="news_block">
                                        <div class="image_block">
                                            <a href="{{ route('news.detail',['category' => $category_rows->post[1]->category->slug,'slug'=> $category_rows->post[1]->slug]) }}">
                                            
                                            @if(isset($category_rows->post[1]->image))
                                            <img src="{{asset($category_rows->post[1]->image->original_image)}}" alt="">
                                            @else
                                                <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                            @endif
                                            </a>
                                        </div>
                                        <div class="news_content">
                                            <div class="view_secondary_btn">
                                                <a href="{{ route('news.detail',['category' => $category_rows->post[1]->category->slug,'slug'=> $category_rows->post[1]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                            </div>
                                            <div class="news_content_inner">
                                                <div class="news_dtl">
                                                    <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $category_rows->post[1]->category->slug,'slug'=> $category_rows->post[1]->slug]) }}">{{$category_rows->post[1]->title}}</a></h2>
                                                    {{--<span class="text">{!! trimContent($category_rows->post[1]->content,100)  !!}</span> --}}
                                                </div>

                                                <div class="news_date">
                                                    <span class="date">{{date('F d, Y', strtotime($category_rows->post[1]->created_at))}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    @if(!empty($category_rows->post[2]))
                                    <div class="news_block">
                                        <div class="image_block">
                                            <a href="{{ route('news.detail',['category' => $category_rows->post[2]->category->slug,'slug'=> $category_rows->post[2]->slug]) }}">
                                                
                                            @if(isset($category_rows->post[2]->image))
                                                <img src="{{asset($category_rows->post[2]->image->original_image)}}" alt="">
                                            @else
                                                <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                            @endif
                                        </a>
                                        </div>
                                        <div class="news_content">
                                            <div class="view_secondary_btn">
                                                <a href="{{ route('news.detail',['category' => $category_rows->post[2]->category->slug,'slug'=> $category_rows->post[2]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                            </div>
                                            <div class="news_content_inner">
                                                <div class="news_dtl">
                                                    <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $category_rows->post[2]->category->slug,'slug'=> $category_rows->post[2]->slug]) }}">{{$category_rows->post[2]->title}}</a></h2>
                                                   {{-- <span class="text">{!! trimContent($category_rows->post[2]->content,100)  !!}</span>  --}}
                                                </div>
                                                <div class="news_date">
                                                    <span class="date">{{date('F d, Y', strtotime($category_rows->post[2]->created_at))}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            @endif
                            @endif

                        </div>

                    </div>
                @endif {{--OLD END IF --}}
            @endforeach
        @endif

        @if(@count($galleryVideos) > 0)

        @php($curr_category = Modules\Post\Entities\Category::where('slug', 'like', '%' . "gallery" . '%')->first())
        
        <div class="video_container">
            <h2 class="primary_title"><span class="small_i">i</span>  {{ __('news') }}  {{ __('videos') }}</h2>
            <div class="news_video_btn">
                <a href="{{route('site.category', ['slug' => 'videos'])}}" class="view_primary_cta">{{ __('view_all') }}</a>
            </div>

            <div class="news_video_inner">
                <div class="news_video_carousel owl-carousel">
                    @include('site.partials.components.gallery_videos')
                </div>
            </div>

            <div class="social_media_container">
                <h2 class="primary_title"><span class="small_i">i</span>  {{ __('news') }}  {{ __('social') }}</h2>
                @include('site.partials.components.social_media')

            </div>
           
        </div>
        @endif
    </div>

  
</section>
