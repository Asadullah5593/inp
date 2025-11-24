@extends('site.layouts.app')

@section('content')
@include('site.partials.breaking_news')

<div class="main_container">
    <!-- International news block -->
    <div id="{{strtolower($category_name)}}-news" class="news_container">
        <div class="category_container">

            <h2 class="primary_title"><span>{{strtoupper($category_name)}}</span> | {{strtoupper($slug)}}</h2>
            
            @if(isset($category->video))
                <div class="page_banner">
                    <div class="banner_inner">
                        <div class="image_block">
                            {{-- <iframe width="100%" height="80%" class="embed-responsive-item embedded-video" src="{{asset($category->video->original)}}" allowfullscreen ng-show="showvideo"></iframe> --}}
                            <video class="embed-responsive-item embedded-video embedded-video-style" width="100%" loop="true" autoplay="autoplay" controls="false" muted>
                                <source src="{{asset($category->video->original)}}"/>
                            </video>
                        </div>
                    </div>
                </div>
            @else
            <div class="page_banner">
                <div class="banner_inner">
                    <div class="image_block">
                        <img src="{{asset($subCategory->original_image)}}" alt=""> 
                    </div>
                </div>
            </div>
            @endif
            <!-- LATEST START -->

                @php($latest_posts = $latest_posts->whereNotIn('post_id',$featuredScheduledPostsIds)->sortByDesc('post_id')->values()->all())

                {{--
                @php($post_id_array = [])

                @foreach($latest_posts as $key => $postCategory)
                    
                    @if(!empty($postCategory->post))
                        @if($postCategory->post->visibility == 1 && $postCategory->post->featured == 1)
                            
                        @php($post_id_array[$key] = $postCategory->post->id)
                    
                        @endif
                    @endif
                @endforeach
                --}}
                @php($indexCount = 0)

                @php($indexDurationCount = 0)

                @if(!empty($featuredScheduledPosts[$indexDurationCount]) || !empty($latest_posts[$indexCount]))           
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
                                @if(!empty($latest_posts[$indexCount]))
                                @if($latest_posts[$indexCount]->post->visibility != 1 || $latest_posts[$indexCount]->post->featured != 1)
                                    @php($indexCount = $indexCount + 1)
                                @endif
                                    @if(!empty($latest_posts[$indexCount]))

                                        <div class="news_block">
                                            <div class="image_block">
                                                <a href="{{ route('news.detail',['category' => $latest_posts[$indexCount]->category->slug,'slug'=> $latest_posts[$indexCount]->post->slug]) }}">
                                                    @if(isset($latest_posts[$indexCount]->post->image))
                                                        <img src="{{asset($latest_posts[$indexCount]->post->image->custom_medium_image)}}" alt="">
                                                    @else
                                                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                                    @endif
                                                </a>
                                            </div>
                                            <div class="news_content">
                                                <div class="view_secondary_btn">
                                                    <a href="{{ route('news.detail',['category' => $latest_posts[$indexCount]->category->slug,'slug'=> $latest_posts[$indexCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                                </div>
                                                <div class="news_content_inner">
                                                    <div class="news_dtl">
                                                        <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $latest_posts[$indexCount]->category->slug,'slug'=> $latest_posts[$indexCount]->post->slug]) }}">{{$latest_posts[$indexCount]->post->title}} </a></h2>
                                                        {{-- <span class="text">{!! trimContent($latest_posts[$indexCount]->post->content,200)  !!}</span> --}}
                                                    </div>

                                                    <div class="news_date">
                                                        <span class="date">{{date('M d, y', strtotime($latest_posts[$indexCount]->post->created_at))}}</span>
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
                                            
                                            {{--<span class="text">{!! trimContent($featuredScheduledPosts[$indexDurationCount]->post->content,200)  !!}</span> --}}
                                        </div>

                                        <div class="news_date">
                                            <span class="date">{{date('M d, y', strtotime($featuredScheduledPosts[$indexDurationCount]->post->created_at))}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @php($indexDurationCount = $indexDurationCount + 1)

                            @else
                                @if(!empty($latest_posts[$indexCount]))
                                @if($latest_posts[$indexCount]->post->visibility != 1 || $latest_posts[$indexCount]->post->featured != 1)
                                    @php($indexCount = $indexCount + 1)
                                @endif

                                    @if(!empty($latest_posts[$indexCount]))
                                    
                                    <div class="news_block">
                                        <div class="image_block">
                                            <a href="{{ route('news.detail',['category' => $latest_posts[$indexCount]->category->slug,'slug'=> $latest_posts[$indexCount]->post->slug]) }}">
                                            @if(isset($latest_posts[$indexCount]->post->image))
                                                <img src="{{asset($latest_posts[$indexCount]->post->image->custom_medium_image)}}" alt=""></a>
                                            @else
                                                <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                            @endif
                                        </div>
                                        <div class="news_content">
                                            <div class="view_secondary_btn">
                                                <a href="{{ route('news.detail',['category' => $latest_posts[$indexCount]->category->slug,'slug'=> $latest_posts[$indexCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                            </div>
                                            <div class="news_content_inner">
                                                <div class="news_dtl">
                                                    <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $latest_posts[$indexCount]->category->slug,'slug'=> $latest_posts[$indexCount]->post->slug]) }}">{{$latest_posts[$indexCount]->post->title}}</a></h2>
                                                    {{--  <span class="text">{!! trimContent($latest_posts[$indexCount]->post->content,100)  !!} </span> --}}
                                                </div>

                                                <div class="news_date">
                                                    <span class="date">{{date('M d, y', strtotime($latest_posts[$indexCount]->post->created_at))}}</span>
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
                                        {{-- <span class="text">{!! trimContent($featuredScheduledPosts[$indexDurationCount]->post->content,200)  !!}</span> --}}
                                        </div>

                                        <div class="news_date">
                                            <span class="date">{{date('M d, y', strtotime($featuredScheduledPosts[$indexDurationCount]->post->created_at))}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @php($indexDurationCount = $indexDurationCount + 1)

                            @else
                                @if(!empty($latest_posts[$indexCount]))
                                @if($latest_posts[$indexCount]->post->visibility != 1 || $latest_posts[$indexCount]->post->featured != 1)
                                    @php($indexCount = $indexCount + 1)
                                @endif
                                @if(!empty($latest_posts[$indexCount]))

                                <div class="news_block">
                                    <div class="image_block">
                                        <a href="{{ route('news.detail',['category' => $latest_posts[$indexCount]->category->slug,'slug'=> $latest_posts[$indexCount]->post->slug]) }}">
                                        @if(isset($latest_posts[$indexCount]->post->image))
                                                <img src="{{asset($latest_posts[$indexCount]->post->image->custom_medium_image)}}">
                                        @else
                                            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                        @endif
                                        </a>
                                    </div>
                                    <div class="news_content">
                                        <div class="view_secondary_btn">
                                            <a href="{{ route('news.detail',['category' => $latest_posts[$indexCount]->category->slug,'slug'=> $latest_posts[$indexCount]->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                        </div>
                                        <div class="news_content_inner">
                                            <div class="news_dtl">
                                                <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $latest_posts[$indexCount]->category->slug,'slug'=> $latest_posts[$indexCount]->post->slug]) }}">{{$latest_posts[$indexCount]->post->title}}</a></h2>
                                                {{--  <span class="text">{!! trimContent($latest_posts[$indexCount]->post->content,100)  !!}</span> --}}
                                            </div>

                                            <div class="news_date">
                                                <span class="date">{{date('M d, y', strtotime($latest_posts[$indexCount]->post->created_at))}}</span>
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
                @endif


                <!-- LATEST END -->

            @if(!empty($other_posts))
            <div class="news_inner news_listing">
                @foreach($other_posts as $rows)
                <div class="news_block">
                    <div class="image_block">
                        <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug])}}">
                            @if(isset($rows->post->image))
                                <img src="{{asset($rows->post->image->custom_medium_image)}}" alt="">
                            @else
                                <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                            @endif
                        </a>
                    </div>
                    <div class="news_content">
                        <div class="view_secondary_btn">
                            <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug])}}" class="view_secondary_cta">{{ __('view_more') }}</a>
                        </div>
                        <div class="news_content_inner">
                            <div class="news_dtl">
                                <h2 class="secondary_title_grid"><a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug])}}">{{ Str::limit($rows->post->title, 44) }}</a></h2>
                                {{--<span class="text">{!!$rows->post->content!!}  </span> --}}
                            </div>

                            <div class="news_date">
                                <span class="date">{{date('M d, y', strtotime($rows->post->created_at))}}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="pagination">
                {!! $other_posts->links('vendor.pagination.default') !!}
            </div>
            @endif

        </div>
        

    </div>
</div>


@endsection
