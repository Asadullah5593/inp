@extends('site.layouts.app')

@section('content')

<div class="main_container">
    <div class="view_new_detail">
        <h2 class="primary_title"><span class="small_i">i</span> VIDEOS</h2>
        <div class="view_news_detail_banner">
            <div class="news_block">
                <div class="image_block">
                    @if(isset($video->video_id))
					<video class="embed-responsive-item embedded-video embedded-video-style" width="100%" loop="true" autoplay="autoplay" controls="false" muted>
                    	<source src="{{asset($video->video->original)}}"/>
                    </video>
                    @else
                    <div class="embed-responsive embed-responsive-16by9">
                        @php($video_id = explode('/',$video->video_url))
                        @if(!empty($video_id[4]))
                            <iframe class="embed-responsive-item embedded-video embedded-video-style" width="100%" height="100%" src="https://www.youtube.com/embed/{{end($video_id)}}" allowfullscreen ng-show="showvideo"></iframe>
                        @else
                            @php($video_id = explode('=',$video->video_url))
                            <iframe class="embed-responsive-item embedded-video embedded-video-style" width="100%" height="100%" src="https://www.youtube.com/embed/{{end($video_id)}}" allowfullscreen ng-show="showvideo"></iframe>

                        @endif
                    </div>
                    @endif
                </div>
                <div class="news_content">
                    
                    <div class="news_content_inner">
                        <div class="news_dtl">
                            <h2 class="secondary_title">{{$video->title}}</h2>
                            <span class="text">{!!$video->content!!} </span>
                        </div>

                        <div class="news_date">
                            <span class="date">{{date('F d, Y', strtotime($video->created_at))}}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="view_news_inner">
            <div class="news_description">
                <p class="text">
                
                </p>
                @include('site.partials.components.share_links')
               
            </div>
            <div class="related_container">
                <h2 class="secondary_title">{{ __('related_videos') }}</h2>

                <div class="related_news_inner">

                    @foreach($other_videos as $related_videos)
                    <div class="related_news_block">
                        <div class="relared_image">
                            <a href="{{route('video.detail',['id'=>Crypt::encrypt($related_videos->id)]) }}">@if(isset($related_videos->videoThumbnail) && isset($related_videos->videoThumbnail->original_image))<img src="{{asset($related_videos->videoThumbnail->original_image)}}" alt="">@endif</a>
                        </div>

                        <div class="related_news_content">
                            <a href="{{route('video.detail',['id'=>Crypt::encrypt($related_videos->id)]) }}" class="title">{{$related_videos->title}}</a>
                            <div class="badge">
                                <a href="{{route('video.detail',['id'=>Crypt::encrypt($related_videos->id)]) }}"></a>
                            </div>
                            <div class="related_news_date">
                                <span class="text">{{date('F d, Y', strtotime($related_videos->created_at))}}</span>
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
