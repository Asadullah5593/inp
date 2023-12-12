<div style="width: 100%; margin:auto">
    <div style="display: grid;grid-template-columns: 1fr 1fr 1fr;row-gap: 1vw;column-gap: 1vw;">
        @foreach($sub_category as $item)
            {{-- <a href="{{ route('video.detail',$item->video_id) }}">
                <div class="custom_content">
                    <img src="{{ asset($item->og_image) }}" alt="{{ $item->title }}" class="video_section_img">
                    <h4 class="h_black">{{ $item->title }}</h4>
                    <p class="h_black">{{ $item->description }}</p>
                </div>   
            </a> --}}
            <a href="{{ route('site.video-category', ['category' => $item->category_id, 'slug' => $item->slug]) }}">
                <div class="custom_content">
                    <img src="{{ asset($item->original_image) }}" alt="{{ $item->sub_category_name }}" class="video_section_img hov">
                    <h2 style="font-size: larger" class="h_black">{{ $item->sub_category_name }}</h2>
                </div>
            </a>
        @endforeach
    </div>
</div>