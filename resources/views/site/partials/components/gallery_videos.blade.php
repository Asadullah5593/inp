@foreach($galleryVideos  as $video)
    <div class="news_video_block">
        <a href="{{ route('video.detail',['id'=>Crypt::encrypt($video->id)]) }}" class="img_block">
            @if(isset($video->videoThumbnail->original_image))
                <img src="{{asset($video->videoThumbnail->original_image)}}" alt="">
            @endif
        </a>
      
        <div class="news_video_content">
            <a href="{{ route('video.detail',['id'=>Crypt::encrypt($video->id)]) }}" class="video_title"> {{$video->title}} </a>
                <div class="video_basic_info">
                    @if($video->video_url_type === "youtube_url")
                    <span class="video_channel">@if(isset($video->ytapi->snippet->channelTitle)){{ $video->ytapi->snippet->channelTitle }} @endif</span>
                    <div class="bottom_row">
                        <span class="video_views"> @if(isset($video->ytapi->statistics->viewCount)){{ ($video->ytapi->statistics->viewCount) }} views @endif</span>
                        <span class="video_uploaded"> @if(isset($video->ytapi->snippet->publishedAt)){{ time_elapsed_string($video->ytapi->snippet->publishedAt) }} @endif</span>
                    </div>
                    @endif
                </div>
        </div>
        
    </div>
@endforeach