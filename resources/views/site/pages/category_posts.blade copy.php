@extends('site.layouts.app')

@section('content')

@include('site.partials.breaking_news')

<div class="main_container">
    <!-- International news block -->
    <div id="{{strtolower($category->category_name)}}-news" class="news_container">
    <h2 class="primary_title"><span class="small_i">i</span> {{ __('news') }} {{strtoupper($category->category_name)}}</h2>
    
        @if(isset($category->original_image))
        <div class="page_banner">
            <div class="banner_inner">
                <div class="image_block">
                    <img src="{{asset($category->original_image)}}" alt=""> 
                </div>
            </div>
        </div>
        @endif

        <!-- LATEST START -->

        @php($latest_posts = $latest_posts->whereNotIn('post_id',$featuredScheduledPostsIds)->sortByDesc('id')->values()->all())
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
                                    <span class="text">{!! trimContent($featuredScheduledPosts[$indexDurationCount]->post->content,200)  !!}</span>
                                </div>

                                <div class="news_date">
                                    <span class="date">{{date('F d, Y', strtotime($featuredScheduledPosts[$indexDurationCount]->post->created_at))}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @php($indexDurationCount = $indexDurationCount + 1)

                    @else
                        @if(!empty($latest_posts[$indexCount]))
                            <div class="news_block">
                                <div class="image_block">
                                    <a href="{{ route('news.detail',['category' => $latest_posts[$indexCount]->category->slug,'slug'=> $latest_posts[$indexCount]->post->slug]) }}">
                                        @if(isset($latest_posts[$indexCount]->post->image))
                                            <img src="{{asset($latest_posts[$indexCount]->post->image->original_image)}}" alt="">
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
                                            <span class="text">{!! trimContent($latest_posts[$indexCount]->post->content,200)  !!}</span>
                                        </div>

                                        <div class="news_date">
                                            <span class="date">{{date('F d, Y', strtotime($latest_posts[0]->post->created_at))}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @php($indexCount = $indexCount + 1)

                        @endif
                    @endif
                </div>
                <!--LEFT BLOCK ENDED  -->
                <div class="right_col">
                    
                    @if(isset($featuredScheduledPosts[$indexDurationCount]))

                    <div class="news_block">
                        <div class="image_block">
                            <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}">
                                @if(isset($featuredScheduledPosts[$indexDurationCount]->image))
                                    <img src="{{asset($featuredScheduledPosts[$indexDurationCount]->image->original_image)}}" alt="">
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
                                    <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->post->slug]) }}">{{$featuredScheduledPosts[$indexDurationCount]->title}} </a></h2>
                                    <span class="text">{!! trimContent($featuredScheduledPosts[$indexDurationCount]->content,200)  !!}</span>
                                </div>

                                <div class="news_date">
                                    <span class="date">{{date('F d, Y', strtotime($featuredScheduledPosts[$indexDurationCount]->created_at))}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @php($indexDurationCount = $indexDurationCount + 1)

                    @else
                        @if(!empty($latest_posts[$indexCount]))

                        <div class="news_block">
                            <div class="image_block">
                                <a href="{{ route('news.detail',['category' => $latest_posts[$indexCount]->category->slug,'slug'=> $latest_posts[$indexCount]->post->slug]) }}">
                                @if(isset($latest_posts[$indexCount]->post->image))
                                    <img src="{{asset($latest_posts[$indexCount]->post->image->original_image)}}" alt=""></a>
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
                                        <span class="date">{{date('F d, Y', strtotime($latest_posts[$indexCount]->post->created_at))}}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @php($indexCount = $indexCount + 1)

                        @endif
                    @endif

                    @if(!empty($featuredScheduledPosts[$indexDurationCount]))

                    <div class="news_block">
                        <div class="image_block">
                            <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->slug]) }}">
                                @if(isset($featuredScheduledPosts[$indexDurationCount]->image))
                                    <img src="{{asset($featuredScheduledPosts[$indexDurationCount]->image->original_image)}}" alt="">
                                @else
                                    <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                @endif
                            </a>
                        </div>
                        <div class="news_content">
                            <div class="view_secondary_btn">
                                <a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                            </div>
                            <div class="news_content_inner">
                                <div class="news_dtl">
                                    <h$indexDurationCount class="secondary_title"><a href="{{ route('news.detail',['category' => $featuredScheduledPosts[$indexDurationCount]->category->slug,'slug'=> $featuredScheduledPosts[$indexDurationCount]->slug]) }}">{{$featuredScheduledPosts[$indexDurationCount]->title}} </a></h$indexDurationCount>
                                    <span class="text">{!! trimContent($featuredScheduledPosts[$indexDurationCount]->content,200)  !!}</span>
                                </div>

                                <div class="news_date">
                                    <span class="date">{{date('F d, Y', strtotime($featuredScheduledPosts[$indexDurationCount]->created_at))}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @php($indexDurationCount = $indexDurationCount + 1)

                    @else
                        @if(!empty($latest_posts[$indexCount]))
                        <div class="news_block">
                            <div class="image_block">
                                <a href="{{ route('news.detail',['category' => $latest_posts[$indexCount]->category->slug,'slug'=> $latest_posts[$indexCount]->post->slug]) }}">
                                @if(isset($latest_posts[$indexCount]->image))
                                        <img src="{{asset($latest_posts[$indexCount]->post->image->original_image)}}">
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
                                        <span class="date">{{date('F d, Y', strtotime($latest_posts[$indexCount]->post->created_at))}}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @php($indexCount = $indexCount + 1)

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
                            <img src="{{asset($rows->post->image->original_image)}}" alt="">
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
                            {{--  <span class="text">{!! trimContent($rows->post->content,450)  !!} </span> --}}
                        </div>

                        <div class="news_date">
                            <span class="date">{{date('F d, Y', strtotime($rows->post->created_at))}}</span>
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
    

@endsection
