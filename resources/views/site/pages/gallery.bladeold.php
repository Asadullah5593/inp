

@extends('site.layouts.app')

@section('content')
<div class="main_container">
    <div class="video_container all_videos">
        <h2 class="primary_title"> News {{$slug}}</h2>
            {{--
            <div class="tab">
                <button class="tablinks tablinks_videos active" onclick="openGallery(event, 'Videos')">Videos </button>
                <button class="tablinks tablinks_images" onclick="openGallery(event, 'Photos')">Photos</button>
            </div>
            --}}

        <div class="news_video_inner">
            <div class="all_news_video gallery_data">
                @if (str_contains(currentUrl(), 'photos'))
                    <script>
                        $(document).ready(function(){
                           $('#tablinks_videos').removeClass('active');
                           $('#tablinks_images').addClass('active');
                        });
                    </script>
                    @include('site.gallerycomponents.image')
                @else
                    <script>
                        $(document).ready(function(){
                           $('#tablinks_images').removeClass('active');
                           $('#tablinks_videos').addClass('active');
                        });
                    </script>
                    @include('site.gallerycomponents.video')
                @endif
            </div>
        </div>
       
    </div>
</div>
@endsection



