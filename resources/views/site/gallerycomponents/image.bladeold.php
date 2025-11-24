    @foreach($galleryImages as $item)
    <div class="news_video_block">
        <a  class="img_block">
            <img src="{{asset($item->thumbnail)}}" alt="">
        </a>
        <div class="news_video_content">
            <a  class="video_title"> {{$item->title}} </a>
        </div>
    </div>
    @endforeach
