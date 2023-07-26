@foreach($galleryImages  as $images)
    <div class="news_video_block">
      
        
        <a href="{{asset($images->original_image)}}" data-fancybox="group" data-caption="{{$images->title}}">
            <img  src="{{asset($images->original_image)}}" />
        </a>
    </div>
@endforeach