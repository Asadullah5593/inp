@extends('site.layouts.app')

@section('content')
<div class="main_container">
    <div class="view_new_detail article_detail">
        <h2 class="primary_title"><!-- <span class="small_i">i</span> --><span>{{ __('inpwealth') }}</h2>
        <div class="view_news_detail_banner">
            <div class="news_block">
                <div class="image_block">
                    @if(isset($post->image))
                        <img src="{{asset($post->image->custom_medium_image)}}" alt="">
                    @else
                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                    @endif
                </div>
                <div class="news_content wealth_detail custom_news_content">
                    
                    <div class="news_content_inner ">
                        <div class="news_dtl">
                            <h2 class="secondary_title" style="color:white;">{{$post->title}}</h2>
                           
                        </div>

                        <div class="news_date">
                            <span class="date">{{date('F d, Y', strtotime($post->created_at))}}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="view_news_inner">
            <div class="news_description">
                <p class="text">
                    {!! processContentUrls($post->content)  !!}
                    <!--{!! $post->content  !!}-->
                </p>
                
                @include('site.partials.components.share_links')
                
            </div>

            <div class="related_container">
                <h2 class="primary_title"><span>{{ __('related') }}</span> {{ __('articles') }}</h2>

                <div class="related_news_inner">

                    <div id="wealth-news" class="news_container">
        
                        <div class="news_inner">
                            
                        @foreach($categorywisePosts as $related_posts)
                            @if($related_posts->post)
                            <div class="news_block">
                                <div class="image_block">
                                    <a href="{{route('article.details',['category' => $related_posts->category->slug,'slug'=> $related_posts->post->slug]) }}">
                                        @if(isset($related_posts->post->image))
                                            <img src="{{asset($related_posts->post->image->custom_medium_image)}}" alt="">
                                        @else
                                            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                        @endif
                                    </a>
                                </div>
                                <div class="news_content">
                                    {{-- <div class="view_secondary_btn"> --}}
                                    {{-- </div> --}}
                                    <div class="news_content_inner">
                                        <div class="news_dtl">
                                            <h2 class="secondary_title"><a href="{{route('article.details',['category' => $related_posts->category->slug,'slug'=> $related_posts->post->slug]) }}"> {{$related_posts->post->title}}</a></h2>
                                            {{-- <span class="text">{!! trimContent($related_posts->post->content,120)  !!}</span> --}}
                                            <div class="article_lower_right">
                                                <p style="padding-bottom: 10px; font-size: 14px; margin-left: 9px;">{{date('M d, y', strtotime($related_posts->post->created_at))}}</p>
                                                <a href="{{route('article.details',['category' => $related_posts->category->slug,'slug'=> $related_posts->post->slug]) }}" class="view_secondary_cta_custom"><span>{{ __('view_more') }}</span></a>
                    
                                                {{-- <p class="date">{{date('F d, Y', strtotime($related_posts->post->created_at))}}</p>
                                                <a href="{{route('article.details',['category' => $related_posts->category->slug,'slug'=> $related_posts->post->slug]) }}" class="view_secondary_cta">View more</a> --}}
                                            </div>
                                        </div>
        
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </div>
                      
                    </div>

                </div>
            </div>
        </div>

            
    </div>
</div>
        
@endsection