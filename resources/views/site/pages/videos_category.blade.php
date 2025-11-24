@extends('site.layouts.app')
@push('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
<style>
    .h_left{
    width: 50%
}
.h_right{
    width: 50%
}

.boldrc{
    margin-top: 0.5vw;
    font-weight: bolder;
}

.related_content_img{
    height: 6vw;
}    
</style>
@endpush
@section('content')
<div class="general">
    <div class="top_area">
        <h2 style="font-weight:bolder;font-size:x-large;" class="h_red">INP-WEALTHPK</h2>
    </div>
    <img class="top_img" src="{{ asset('images/20221110170155_galleryImage_big10.jpg') }}" alt=""> 
</div>


<div style="margin-top: 3vw;" class="general">


    <div class="top_area">
        <div style="margin-bottom: 1vw;" class="h_left">
            @if (isset($galleryVideo) && $galleryVideo->title !== NULL)
                <h2 style="font-weight:bolder;font-size:x-large;" class="h_black_caps" >INP-WEALTHPK/<span  style="font-weight:bolder;" class="h_red">VIDEO/</span>{{ $galleryVideo->title }}</h2>
            @else
                <h2 style="font-weight:bolder;font-size:x-large;" class="h_black_caps" >INP-WEALTHPK/<span  style="font-weight:bolder;" class="h_red">VIDEO/</span>{{ $galleryVideo }}</h2>
            @endif
        </div>
        <div class="h_right">
            <a href="#"> <button  style="padding-top: 5px;"  class="top_btn">view page</button> </a>
        </div>
    </div>
        
    <div class="grid_vids_one">
        <div class="vid_box_left">
            <div class="vid_element_left">
                @if (isset($galleryVideo) && $galleryVideo->original !== NULL)
                    <video style="width: 100%;height:25vw;" controls>
                        <source src="{{ asset($galleryVideo->original) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <br>
                @else
                    <video style="width: 100%;height:25vw;" controls>
                        <source src="{{ asset($galleryVideo) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <br>
                @endif

            </div>
        </div>

        <div class="vid_box_right">
            @foreach ($other_videos as $item)
            <div  class="vid_highlight">
                <h6 style="font-size:15px;font-weight:bolder;" class="h_black_caps">
                    watch highlights <span>00:28</span>
                </h6>
                <video style="height: 6.5vw;"  controls>
                    <source src="{{ asset($item->original) }}" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
            </div>
            @endforeach
        </div>    
    </div>

    <div style="width: 64%;">
        @if (isset($video) && $video->title !== NULL)
            <h1 style="font-weight:bolder;font-size:x-large;" class="h_black">{{ $video->title }}</h1>
            <br>
            <p style="margin-top: 0vw;font-weight:bolder;font-size:x-large;" class="p_grey">{{ $video->description }}</p>
        @else
            <h1 style="font-weight:bolder;font-size:x-large;" class="h_black">{{ $video }}</h1>
            <br>
            <p style="margin-top: 0vw;font-weight:bolder;font-size:x-large;" class="p_grey">{{ $video }}</p>
        @endif
    </div>

    <div class="section_two_heading">
        <div class="h_red">
            <h1>MORE VIDEOS:</h1>
        </div>

        <div></div>
       
        <div class="h_red">
            <h1>RELATED CONTENT:</h1>
        </div>
    </div>

    <div class="grid_vids_two">
       
        <div class="inner_grid">
            <div class="vid_highlight">
                @if (isset($related_video) && $related_video->original !== NULL)
                    <video style="height: 6.5vw;"  controls>
                        <source src="{{ asset($related_video->original) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                @else
                    <video style="height: 6.5vw;"  controls>
                        <source src="{{ asset($related_video) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                @endif
                <h6 class="h_red boldrc">VIDEOS</h6>
                @if (isset($related_video) && $related_video->title !== NULL)
                    <p class="h_black boldrc">{{ $related_video->title }}</p>
                @else
                    <p class="h_black boldrc">{{ $related_video }}</p>
                @endif

            </div>
            <div class="vid_highlight">
                @if (isset($related_image) && $related_image->original_image !== NULL)
                    <img class="related_content_img" src="{{ asset($related_image->original_image) }}" alt="">
                @else
                    <img class="related_content_img" src="" alt="">
                @endif
                <h6 class="h_red boldrc">PHOTOS</h6>
                @if (isset($related_image) && $related_image->title !== NULL)
                    <p class="h_black boldrc">{{ $related_image->title }}</p>
                @else
                    <p class="h_black boldrc"></p>
                @endif
            </div>

            <div class="vid_highlight">
                @if(isset($other_posts->post->image))
                <img style="max-width: 100%;" class="related_content_img" src="{{asset($other_posts->post->image->original_image)}}" alt="">
            @else
                <img style="max-width: 100%;" class="related_content_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
            @endif
                <h6 class="h_red boldrc">ARTICLE</h6>
                <p class="h_black boldrc">{{ $other_posts->post->title }}</p>
            </div>

            @if ($related_podcast)
            <div data-toggle="modal" data-target="#myModal" class="vid_highlight">
                <img class="related_content_img" src="{{ asset($related_podcast->banner) }}" alt="">
                <h6 class="h_red boldrc">PODCAST</h6>
                <p class="h_black boldrc">{{ $related_podcast->title }}</p>
            </div>

            <div class="modal fade" id="myModal">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title"> </h4>
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <img id="openButton" src="{{ asset($related_podcast->banner) }}" alt="" class="podcast_pg_img">
                        <h6 style="text-align: center" class="h_black"></h6>
                        <h6 class="p_grey">{{ $related_podcast->title }}</h6>
                        <h4 style="margin-bottom: 1vw"  class="h_black">22/12/2023</h4>
                        <audio controls class="audio-player" style="width:100%">
                            <source src="" type="audio/mpeg">
                                <source src="" type="audio/wav">
                                    <source src="{{ asset($related_podcast->original) }}" type="audio/mp3">
        
                                Your browser does not support the audio element.
                        </audio>
                    </div>
                  </div>
                </div>
            </div>
            @endif
        </div>
        @foreach ($more_videos as $item)
        <div class="image_vids_two">
            
            <a href="{{ route('video.detail',$item->video_id) }}" data-caption="{{ $item->title }}"> 
                <img src="{{ asset($item->medium_image) }}" alt="{{ $item->title }}">
            </a>            
        </div>
        @endforeach
    </div>
</div>        
@endsection
