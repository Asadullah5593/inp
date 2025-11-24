@extends('site.layouts.app')

@section('content')
@include('site.partials.breaking_news')

<div class="main_container">
    <!-- International news block -->
    <div id="{{strtolower($category_name)}}-news" class="news_container">
        <h2 class="primary_title"><span>News {{strtoupper($category_name)}}</span> | {{strtoupper($slug)}}</h2>
        
        <div class="news_inner">
            
            @if(!empty($latest_posts[0]))

            <div class="left_col">
                <div class="news_block">
                    <div class="image_block">
                    
                        <a href="{{ route('news.detail',['category' => $latest_posts[0]->category->slug,'slug'=> $latest_posts[0]->slug]) }}">
                            @if(isset($latest_posts[0]->image))
                                <img src="{{asset($latest_posts[0]->image->original_image)}}" alt="">
                            @else
                                <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                            @endif
                        </a>
                    </div>
                    <div class="news_content">
                        <div class="view_secondary_btn">
                            <a href="{{ route('news.detail',['category' => $latest_posts[0]->category->slug,'slug'=> $latest_posts[0]->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                        </div>
                        <div class="news_content_inner">
                            <div class="news_dtl">
                                <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $latest_posts[0]->category->slug,'slug'=> $latest_posts[0]->slug]) }}"> {{ Str::limit($latest_posts[0]->title, 44) }}</a></h2>
                                <span class="text">{!! trimContent($latest_posts[0]->content,120)  !!}  </span>
                            </div>

                            <div class="news_date">
                                <span class="date">{{date('F d, Y', strtotime($latest_posts[0]->created_at))}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if(!empty($latest_posts[1]))

            <div class="right_col">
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
                                <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $latest_posts[1]->category->slug,'slug'=> $latest_posts[1]->slug]) }}">  {{ Str::limit($latest_posts[1]->title, 30) }}</a></h2>
                                {{--<span class="text">{!!$latest_posts[1]->content!!}  </span> --}}
                            </div>

                            <div class="news_date">
                                <span class="date">{{date('F d, Y', strtotime($latest_posts[1]->created_at))}}</span>
                            </div>
                        </div>  
                    </div>
            </div>
            @endif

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
                            <h2 class="secondary_title"><a href="{{ route('news.detail',['category' => $latest_posts[2]->category->slug,'slug'=> $latest_posts[2]->slug]) }}"> {{ Str::limit($latest_posts[2]->title, 30) }}</a></h2>
                           {{-- <span class="text">{!!Str::limit( $latest_posts[2]->content , 100)!!}  </span> --}}
                        </div>

                        <div class="news_date">
                            <span class="date">{{date('F d, Y', strtotime($latest_posts[2]->created_at))}}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

            </div>
        </div>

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
                            {{--<span class="text">{!!$post->content!!}  </span> --}}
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
