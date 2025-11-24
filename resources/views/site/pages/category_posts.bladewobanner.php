@extends('site.layouts.app')

@section('content')

    <div class="main_container">
        <!-- International news block -->
        <div id="{{strtolower($category->category_name)}}-news" class="news_container">
            <h2 class="primary_title"><span class="small_i">i</span> News {{strtoupper($category->category_name)}}</h2>
            @if(@count($latest_posts) > 0)
            
            <div class="news_inner">
                
                @if(!empty($featuredPosts[0]) || !empty($latest_posts[0]))

                    @if(!empty($featuredPosts[0]))
                        <div class="left_col">
                            <div class="news_block">
                                <div class="image_block">
                                    
                                    <a href="{{ route('news.detail',['category' => $featuredPosts[0]->category->slug,'slug'=> $featuredPosts[0]->slug]) }}">
                                    
                                        @if(isset($featuredPosts[0]->image))
                                            <img src="{{asset($featuredPosts[0]->image->original_image)}}" alt="">
                                        @else
                                            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                        @endif
                                    </a>
                                </div>
                                <div class="news_content">
                                    <div class="view_secondary_btn">
                                        <a href="{{ route('news.detail',['category' => $featuredPosts[0]->category->slug,'slug'=> $featuredPosts[0]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                    </div>
                                    <div class="news_content_inner">
                                        <div class="news_dtl">
                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $featuredPosts[0]->category->slug,'slug'=> $featuredPosts[0]->slug]) }}">{{$featuredPosts[0]->title}} </a></h2>
                                            <span class="text">{!! trimContent($featuredPosts[0]->content,550)  !!}</span>
                                        </div>

                                        <div class="news_date">
                                            <span class="date">{{date('F d, Y', strtotime($featuredPosts[0]->created_at))}}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    @else
                        <div class="left_col">
                            <div class="news_block">
                                <div class="image_block"> 
                                    <a href="{{ route('news.detail',['category' => $latest_posts[0]->category->slug,'slug'=> $latest_posts[0]->slug])}}">
                                        @if(isset($latest_posts[0]->image))
                                            <img src="{{asset($latest_posts[0]->image->original_image)}}" alt="">
                                        @else
                                            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                        @endif 
                                    </a>   
                                </div>
                                <div class="news_content">
                                    <div class="view_secondary_btn">
                                        <a href="{{ route('news.detail',['category' => $latest_posts[0]->category->slug,'slug'=> $latest_posts[0]->slug])}}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                    </div>
                                    <div class="news_content_inner">
                                        <div class="news_dtl">
                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $latest_posts[0]->category->slug,'slug'=> $latest_posts[0]->slug])}}"> {{ Str::limit($latest_posts[0]->title, 44) }}</a></h2>
                                                <span class="text">{!! trimContent($latest_posts[0]->content,120)  !!} </span>
                                        </div>

                                        <div class="news_date">
                                            <span class="date">{{date('F d, Y', strtotime($latest_posts[0]->created_at))}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(!empty($featuredPosts[1])|| !empty($latest_posts[1]))

                    <div class="right_col">
                        @if(!empty($featuredPosts[1]))
                            <div class="news_block">
                                <div class="image_block">
                                    <a href="{{ route('news.detail',['category' => $featuredPosts[1]->category->slug,'slug'=> $featuredPosts[1]->slug]) }}">
                                    
                                    @if(isset($featuredPosts[1]->image))
                                    <img src="{{asset($featuredPosts[1]->image->original_image)}}" alt="">
                                    @else
                                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                    @endif
                                    </a>
                                </div>
                                <div class="news_content">
                                    <div class="view_secondary_btn">
                                        <a href="{{ route('news.detail',['category' => $featuredPosts[1]->category->slug,'slug'=> $featuredPosts[1]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                    </div>
                                    <div class="news_content_inner">
                                        <div class="news_dtl">
                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $featuredPosts[1]->category->slug,'slug'=> $featuredPosts[1]->slug]) }}">{{$featuredPosts[1]->title}}</a></h2>
                                            {{--<span class="text">{!! trimContent($featuredPosts[1]->content,100)  !!}</span> --}}
                                        </div>

                                        <div class="news_date">
                                            <span class="date">{{date('F d, Y', strtotime($featuredPosts[1]->created_at))}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            @if(!empty($latest_posts[1]))
                                <div class="news_block">
                                    <div class="image_block">
                                        <a href="{{ route('news.detail',['category' => $latest_posts[1]->category->slug,'slug'=> $latest_posts[1]->slug]) }}">
                                        
                                        @if(isset($latest_posts[1]->image))
                                        <img src="{{asset($latest_posts[1]->image->original_image)}}" alt="">
                                        @else
                                            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                        @endif
                                        </a>
                                    </div>
                                    <div class="news_content">
                                        <div class="view_secondary_btn">
                                            <a href="{{ route('news.detail',['category' => $latest_posts[1]->category->slug,'slug'=> $latest_posts[1]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                        </div>
                                        <div class="news_content_inner">
                                            <div class="news_dtl">
                                                <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $latest_posts[1]->category->slug,'slug'=> $latest_posts[1]->slug]) }}">{{$latest_posts[1]->title}}</a></h2>
                                                {{--<span class="text">{!! trimContent($latest_posts[1]->content,100)  !!}</span> --}}
                                            </div>

                                            <div class="news_date">
                                                <span class="date">{{date('F d, Y', strtotime($latest_posts[1]->created_at))}}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif

                        @if(!empty($featuredPosts[2]))
                            <div class="news_block">
                                <div class="image_block">
                                    <a href="{{ route('news.detail',['category' => $featuredPosts[2]->category->slug,'slug'=> $featuredPosts[2]->slug]) }}">
                                    
                                    @if(isset($featuredPosts[2]->image))
                                    <img src="{{asset($featuredPosts[2]->image->original_image)}}" alt="">
                                    @else
                                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                    @endif
                                    </a>
                                </div>
                                <div class="news_content">
                                    <div class="view_secondary_btn">
                                        <a href="{{ route('news.detail',['category' => $featuredPosts[2]->category->slug,'slug'=> $featuredPosts[2]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                    </div>
                                    <div class="news_content_inner">
                                        <div class="news_dtl">
                                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $featuredPosts[2]->category->slug,'slug'=> $featuredPosts[2]->slug]) }}">{{$featuredPosts[2]->title}}</a></h2>
                                            {{--<span class="text">{!! trimContent($featuredPosts[2]->content,100)  !!}</span> --}}
                                        </div>

                                        <div class="news_date">
                                            <span class="date">{{date('F d, Y', strtotime($featuredPosts[2]->created_at))}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            @if(!empty($latest_posts[2]))
                                <div class="news_block">
                                    <div class="image_block">
                                        <a href="{{ route('news.detail',['category' => $latest_posts[2]->category->slug,'slug'=> $latest_posts[2]->slug]) }}">
                                        
                                        @if(isset($latest_posts[2]->image))
                                        <img src="{{asset($latest_posts[2]->image->original_image)}}" alt="">
                                        @else
                                            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                        @endif
                                        </a>
                                    </div>
                                    <div class="news_content">
                                        <div class="view_secondary_btn">
                                            <a href="{{ route('news.detail',['category' => $latest_posts[2]->category->slug,'slug'=> $latest_posts[2]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                        </div>
                                        <div class="news_content_inner">
                                            <div class="news_dtl">
                                                <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $latest_posts[2]->category->slug,'slug'=> $latest_posts[2]->slug]) }}">{{$latest_posts[2]->title}}</a></h2>
                                                {{--<span class="text">{!! trimContent($latest_posts[2]->content,100)  !!}</span> --}}
                                            </div>

                                            <div class="news_date">
                                                <span class="date">{{date('F d, Y', strtotime($latest_posts[2]->created_at))}}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif
                </div>

                    @endif
                @endif

            </div>

            @endif

            @if(!empty($other_posts))

            <div class="news_inner news_listing">
        
                @foreach($other_posts as $post)
                <div class="news_block">
                    <div class="image_block">
                        <a href="{{ route('news.detail',['category' => $post->category->slug,'slug'=> $post->slug])}}">
                            @if(isset($post->image))
                                <img src="{{asset($post->image->original_image)}}" alt="">
                            @else
                                <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                            @endif 
                    
                        </a>
                    </div>
                    <div class="news_content">
                        <div class="view_secondary_btn">
                            <a href="{{ route('news.detail',['category' => $post->category->slug,'slug'=> $post->slug])}}" class="view_secondary_cta">{{ __('view_more') }}</a>
                        </div>
                        <div class="news_content_inner">
                            <div class="news_dtl">
                                <h2 class="secondary_title_grid"><a href="{{ route('news.detail',['category' => $post->category->slug,'slug'=> $post->slug])}}">{{ Str::limit($post->title, 44) }}</a></h2>
                                {{--  <span class="text">{!! trimContent($post->content,450)  !!} </span> --}}
                            </div>

                            <div class="news_date">
                                <span class="date">{{date('F d, Y', strtotime($post->created_at))}}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @endif
        

        </div>
    </div>
@endsection
