<section>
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
                                    
                        <div id="{{strtolower($category_rows->category_name)}}-news" class="category_container">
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
                                                                <img src="{{asset($categoryOtherPosts[$indexCount]->image->original_image)}}" alt="">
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
                                                                <span class="date">{{date('M d, y', strtotime($categoryOtherPosts[$indexCount]->created_at))}}</span>
                                                            </div>
                                                             <div class="view_secondary_btn">
                                                            <a href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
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
                                                        <img src="{{asset($categoryOtherPosts[$indexCount]->image->original_image)}}" alt="">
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
                                                            <span class="date">{{date('M d, y', strtotime($categoryOtherPosts[$indexCount]->created_at))}}</span>
                                                        </div>
                                                         <div class="view_secondary_btn">
                                                        <a href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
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
                                                            <img src="{{asset($categoryOtherPosts[$indexCount]->image->original_image)}}">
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
                                                            <span class="date">{{date('M d, y', strtotime($categoryOtherPosts[$indexCount]->created_at))}}</span>
                                                        </div>
                                                          <div class="view_secondary_btn">
                                                        <a href="{{ route('news.detail',['category' => $category_rows->slug,'slug'=> $categoryOtherPosts[$indexCount]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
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

            
            @if(@count($galleryImages) > 0)

                @if($language->text_direction == "LTR")
                    @php($slug = "photos")
                @else
                    @php($slug = "تصاویر" )
                @endif
                <div class="video_container">
                    <h2 class="primary_title"><a href="{{route('site.category', ['slug' => $slug])}}" >  <span class="small_i">i</span> {{ __('news') }}  {{ __('photos') }} </a></h2>
                    <div class="news_video_btn">
                        <a href="{{route('site.category', ['slug' => $slug])}}" class="view_primary_cta">{{ __('view_all') }}</a>
                    </div>
                    <div class="news_video_inner">
                        <div class="news_video_carousel owl-carousel">
                            @include('site.partials.components.gallery_images')
                        </div>
                    </div>
                </div>
            @endif

            @if(@count($galleryVideos) > 0)

            @php($curr_category = Modules\Post\Entities\Category::where('slug', 'like', '%' . "gallery" . '%')->first())

                @if($language->text_direction == "LTR")
                    @php($slug = "videos")
                @else
                    @php($slug = "ویڈیوز" )
                @endif
                <div class="video_container">
                    <h2 class="primary_title"><a href="{{route('site.category', ['slug' => $slug])}}"> <span class="small_i">i</span> {{ __('news') }}  {{ __('videos') }} </a></h2>
                    <div class="news_video_btn">
                        <a href="{{route('site.category', ['slug' => $slug])}}" class="view_primary_cta">{{ __('view_all') }}</a>
                    </div>
                    <div class="news_video_inner">
                        <div class="news_video_carousel owl-carousel">
                            @include('site.partials.components.gallery_videos')
                        </div>
                    </div>
                </div>
            @endif

                <div class="social_media_container">
                    <h2 class="primary_title"> <a href="#"> <span class="small_i">i</span> {{ __('news') }}  {{ __('social') }} <a></h2>
                    @include('site.partials.components.social_media')

                </div>
        </div>

    </div>

</section>