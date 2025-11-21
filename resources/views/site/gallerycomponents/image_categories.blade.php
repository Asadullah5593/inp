<style>
    .custom_all {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        row-gap: 1vw;
        column-gap: 1vw;
    }

    @media (max-width: 768px) {
        .custom_all {
            display: flex;
            flex-direction: column !important;
        }
        .custom_content {
            width: 100%;
            margin: auto;
        }
        .hov:hover {
            transform: scale(1.1);
            transition: transform 0.3s;
        }
    }
</style>

{{-- {{ dd($albums) }} --}}
<div style="margin-top: 2vw" class="general">
    {{-- {{ dd($category) }} --}}
    {{-- <div class="top_area">
        <h1 style="font-weight: 800; font-size: xx-large;" class="h_red">{{ ucwords($category->category_name) }}</h1>
    </div> --}}
    @if(isset($category->video) || isset($category->original_image))
        @if(isset($category->video) && $category->is_video == 1)
            <video class="embed-responsive-item embedded-video embedded-video-style" width="100%" loop="true" autoplay="autoplay" controls="false" muted>
                <source src="{{ asset($category->video->original) }}"/>
            </video>
        {{-- @else
        <img class="top_img"  src="{{ asset('images/20221110170155_galleryImage_big10.jpg') }}" alt="">  --}}
        @endif
    @endif
</div>

<div style="margin-top: 1vw;" class="general">
    <div class="top_area">
        <h1 class="top_area">
            <h1 style="font-weight: bolder; font-size: 20px;" class="h_red">PHOTOS</h1>
        </div>
    </div>
</div>

<div class="general">
    <div class="custom_all">
        {{-- {{ dd($galleryImages) }} --}}
        @foreach ($galleryImages as $item)
        {{-- {{ dd($item) }} --}}
        {{-- <div class="custom_content" >
            <a href="{{ asset($item->original_image) }}" data-fancybox="gallery-images" data-caption="{{ $item->title }}">
                <img src="{{ asset($item->original_image) }}" alt="{{ $item->title }}" class="video_section_img">
            </a>
            <h4 class="h_black">{{ $item->title }}</h4>
        </div> --}}
        <a href="{{ route('site.class-name', ['category' => $item->category_id, 'slug' => $item->slug, 'category_name' => $item->category_name, 'sub_class_id' => $item->sub_class_id ?? 0]) }}">
            <div class="custom_content">
                <img src="{{ asset($item->original_image) }}" alt="{{ $item->sub_category_name }}" class="video_section_img hov">
                <h2 style="font-size: larger" class="h_black">{{ $item->sub_category_name }}</h2>
            </div>
        </a>
        @endforeach
    </div>
</div>