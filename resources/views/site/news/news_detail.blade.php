@extends('site.layouts.app')

@section('content')
<div class="main_container">
    <div class="view_new_detail">
        <h2 class="primary_title">
            @if(!str_contains(strtolower($category), 'saudi') && !str_contains($category, 'سعودی') && !str_contains(strtolower($category), 'xinhua') && !str_contains($category, 'شِنہوا'))
                <span class="small_i">i</span> 
            @endif
            {{strtoupper($category)}}
        </h2>
        <div class="view_news_detail_banner">
            <div class="news_block">
                <div class="image_block">
                    @if(isset($post->image))
                        <img src="{{asset($post->image->custom_medium_image)}}" alt="">
                    @else
                        <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                    @endif
                </div>
                <div class="news_content">
                    
                    <div class="news_content_inner">
                        <div class="news_dtl">
                            <h2 class="secondary_title">{{$post->title}}<span class="sub_ttl">{{ __('breaking') }}</span></h2>
                            {{--<span class="text">{!!$post->content!!} </span> --}}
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
                    {{-- {{ dd($post) }} --}}
                    {!! processContentUrls($post->content) !!}

                <!--{!!$post->content!!}-->
                </p>
                @if($post->audio)
                <audio controls class="audio-player" [] style="width:100%">
                            <source src="{{ asset($post->audio) }}" type="audio/mp3">

                        Your browser does not support the audio element.

                </audio>
                @endif

                @include('site.partials.components.share_links')
            </div>
            <div class="related_container">
                <h2 class="secondary_title">{{ __('related_news') }}</h2>

                <div class="related_news_inner">

                    @foreach($categorywisePosts as $related_posts)
                    <div class="related_news_block">
                        <div class="relared_image">
                            <a href="{{route('news.detail',['category' => $related_posts->category->slug,'slug'=> $related_posts->post->slug]) }}">
                                @if(isset($related_posts->post->image))
                                    <img src="{{asset($related_posts->post->image->custom_small_image)}}" alt="">
                                @else
                                    <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                @endif
                            </a>
                        </div>

                        <div class="related_news_content">
                            <a href="{{route('news.detail',['category' => $related_posts->category->slug,'slug'=> $related_posts->post->slug]) }}" class="title">{{$related_posts->post->title}}</a>
                            <div class="badge">
                                <a href="{{route('news.detail',['category' => $related_posts->category->slug,'slug'=> $related_posts->post->slug]) }}">{{$related_posts->category->category_name}}</a>
                            </div>
                            <div class="related_news_date">
                                <span class="text">{{date('F d, Y', strtotime($related_posts->post->created_at))}}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
           
        </div>
    </div>
</div>

        
@endsection