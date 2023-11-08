<div style="width: 100%; margin:auto">
    <div style="display: grid;grid-template-columns: 1fr 1fr 1fr;row-gap: 1vw;column-gap: 1vw;">
        @foreach($galleryVideos as $item)
            <a href="{{ route('video.detail',$item->video_id) }}">
                <div class="custom_content">
                    <img src="{{ asset($item->og_image) }}" alt="{{ $item->title }}" class="video_section_img">
                    <h4 class="h_black">{{ $item->title }}</h4>
                    <p class="h_black">{{ $item->description }}</p>
                </div>   
            </a>                        
        @endforeach
    </div>
</div>