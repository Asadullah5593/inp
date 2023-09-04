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

{{-- <div class="main_container">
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

</div> --}}

<div class="general">
    <div class="top_area">
        <h2 style="font-weight:bolder;font-size:x-large;" class="h_red">INP-WEALTHPK</h2>
    </div>
    {{-- <img class="top_img" src="testimg.jpg" alt=""> --}}
    <img class="top_img" src="{{ asset('images/20221110170155_galleryImage_big10.jpg') }}" alt=""> 
</div>


<div style="margin-top: 3vw;" class="general">


    <div class="top_area">
    
       
        <div style="margin-bottom: 1vw;" class="h_left">

            <h2 style="font-weight:bolder;font-size:x-large;" class="h_black_caps" >INP-WEALTHPK/<span  style="font-weight:bolder;" class="h_red">VIDEO/</span>{{ $video->title }}</h2>
        </div>

        <div class="h_right">
            <a href="#"> <button  style="padding-top: 5px;"  class="top_btn">view page</button> </a>


        </div>

    </div>
        
    <div class="grid_vids_one">
        <div class="vid_box_left">
            <div class="vid_element_left">
                <video style="width: 100%;height:25vw;" controls>
                    <source src="{{ asset($video->original) }}" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                <br>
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
        <h1 style="font-weight:bolder;font-size:x-large;" class="h_black">{{ $video->title }}</h1>
        <br>
        <p style="margin-top: 0vw;font-weight:bolder;font-size:x-large;" class="p_grey">{{ $video->description }}</p>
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
                <video style="height: 6.5vw;"  controls>
                    <source src="{{ asset($related_video->original) }}" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                <h6 class="h_red boldrc">{{ $related_video->title }}</h6>
                <p class="h_black boldrc">{{ $related_video->description }}</p>
            </div>

            <div class="vid_highlight">
                <img class="related_content_img" src="{{ asset($related_image->original_image) }}" alt="">
                <h6 class="h_red boldrc">{{ $related_image->title }}</h6>
                <p class="h_black boldrc">{{ $related_image->description }}</p>
            </div>

            <div class="vid_highlight">
                @if(isset($other_posts->post->image))
                <img style="max-width: 100%;" class="related_content_img" src="{{asset($other_posts->post->image->original_image)}}" alt="">
            @else
                <img style="max-width: 100%;" class="related_content_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
            @endif
                <h6 class="h_red boldrc">{{ $other_posts->post->title }}</h6>
                {{-- <p class="h_black boldrc">Lorem ipsum dolor sit amet.</p> --}}
            </div>

            <div data-toggle="modal" data-target="#myModal" class="vid_highlight">
                <img class="related_content_img" src="{{ asset($related_podcast->banner) }}" alt="">
                <h6 class="h_red boldrc">{{ $related_podcast->title }}</h6>
                <p class="h_black boldrc">{{ $related_podcast->description }}</p>
            </div>

            <div class="modal fade" id="myModal">
                <div class="modal-dialog">
                  <div class="modal-content">
              
                    <!-- Modal Header -->
                    <div class="modal-header">
                      <h4 class="modal-title"> </h4>
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
              
                    <!-- Modal Body -->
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
              
                    <!-- Modal Footer -->
                  
              
                  </div>
                </div>
              </div>
           


        </div>

       




        {{-- this one to be used in foreach... --}}

        {{-- {{ dd($more_videos) }} --}}
        @foreach ($more_videos as $item)
        <div class="image_vids_two">
            <a href="#" data-fancybox="gallery-images" data-caption="{{ $item->title }}"> 
                <img src="{{ asset($item->medium_image) }}" alt="{{ $item->title }}">
            </a>            
        </div>
        @endforeach

        {{-- this one to be used in foreach... --}}











        {{-- <div class="image_vids_two">
            <img src="{{ asset('images/20230808174705_original_image13.webp') }}" alt="Example Image">
        </div>

        <div class="image_vids_two">
            <img src="{{ asset('images/20230808174705_original_image13.webp') }}" alt="Example Image">
        </div>

        <div class="image_vids_two">
            <img src="{{ asset('images/20230808174705_original_image13.webp') }}" alt="Example Image">
        </div>

        <div class="image_vids_two">
            <img src="{{ asset('images/20230808174705_original_image13.webp') }}" alt="Example Image">
        </div>

        <div class="image_vids_two">
            <img src="{{ asset('images/20230808174705_original_image13.webp') }}" alt="Example Image">
        </div>

        <div class="image_vids_two">
            <img src="{{ asset('images/20230808174705_original_image13.webp') }}" alt="Example Image">
        </div>

        <div class="image_vids_two">
            <img src="{{ asset('images/20230808174705_original_image13.webp') }}" alt="Example Image">
        </div>

        <div class="image_vids_two">
            <img src="{{ asset('images/20230808174705_original_image13.webp') }}" alt="Example Image">
        </div>

        <div class="image_vids_two">
            <img src="{{ asset('images/20230808174705_original_image13.webp') }}" alt="Example Image">
        </div>

        <div class="image_vids_two">
            <img src="{{ asset('images/20230808174705_original_image13.webp') }}" alt="Example Image">
        </div>

        <div class="image_vids_two">
            <img src="{{ asset('images/20230808174705_original_image13.webp') }}" alt="Example Image">
        </div>

        <div class="image_vids_two">
            <img src="{{ asset('images/20230808174705_original_image13.webp') }}" alt="Example Image">
        </div> --}}
        
    </div>

   













</div>

        
@endsection
