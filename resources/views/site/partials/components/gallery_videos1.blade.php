@foreach($allGalleryVideos->where('video_url_type','!=','youtube_url')  as $video)
    <div class="news_video_block">
        <a href="{{ route('video.detail',['id'=>Crypt::encrypt($video->id)]) }}" class="img_block">
            @if(isset($video->videoThumbnail->original_image))
                <img src="{{asset($video->videoThumbnail->original_image)}}" alt="">
            @endif
        </a>
      
        <div class="news_video_content">
            <a href="{{ route('video.detail',['id'=>Crypt::encrypt($video->id)]) }}" class="video_title"> {{$video->title}} </a>
                <div class="video_basic_info">
                    
                    
                
                </div>
        </div>
        
    </div>
@endforeach