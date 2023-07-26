<div class="main_container">
    <div class="video_container all_videos">
        <h2 class="primary_title"> News {{$slug}}</h2>
        <div class="news_video_inner">
            <div class="all_news_video gallery_data">
                    @foreach($galleryVideos as $item)
                    <div class="news_video_block">
                        <a href="{{ route('video.detail',['id'=>Crypt::encrypt($item->id)]) }}" class="img_block">
                            <img src="{{asset($item->videoThumbnail->original_image)}}" alt="">
                        </a>
                        <div class="news_video_content">
                            <a href="{{ route('video.detail',['id'=>Crypt::encrypt($item->id)]) }}" class="video_title"> {{$item->title}} </a>
                            <div class="video_basic_info">
                                <span class="video_channel"></span>      
                            </div>
                        </div>
                    </div>
                    @endforeach
            </div>
        </div>
    </div>
</div>
                          
 