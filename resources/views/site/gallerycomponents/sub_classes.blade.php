<style>
    .custom_all {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        row-gap: 1vw;
        column-gap: 1vw;
    }

    /* .image-container {
        position: relative;
        display: inline-block;
    } */

    /* .video_section_img {
        display: block;
        width: 100%;
        height: auto;
    } */
    .custom_content {
        position: relative;
    }
    .badge-album {
        position: absolute;
        top: 10px;
        float: right;
        /* left: 10px; */
        right: 10px;
        background-color: #ff5a5a;
        color: white;
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: bold;
        z-index: 1;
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

{{-- {{ dd($subClasses) }} --}}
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
        {{-- {{ dd($subClasses) }} --}}
        @if (isset($subClasses))
        @foreach ($subClasses as $item)
        {{-- {{ dd($item) }} --}}
        {{-- category_id,$slug,$sub_category_id,$sub_class_id         --}}
        <a href="{{ route('site.class-name-detail', ['category_id' => $item->category_id, 'slug' => $item->slug, 'sub_category_id' => $item->sub_category_id, 'sub_class_id' => $item->id]) }}">
            <div class="custom_content">
                <span class="badge badge-album">Album</span>
                <img src="{{ asset($item->original_image) }}" alt="{{ $item->sub_class_name }}" class="video_section_img hov">
                <h2 style="font-size: larger" class="h_black">{{ $item->sub_class_name }}</h2>
            </div>

        </a>
        @endforeach
        {{-- {{ dd($galleryImages) }} --}}
        @foreach ($galleryImages as $item)
        {{-- {{ dd($item) }} --}}
        {{-- <div class="custom_content" >
            <a href="{{ asset($item->original_image) }}" data-fancybox="gallery-images" data-caption="{{ $item->title }}">
                <img src="{{ asset($item->original_image) }}" alt="{{ $item->title }}" class="video_section_img">
            </a>
            <h4 class="h_black">{{ $item->title }}</h4>
        </div> --}}
        
        {{-- <a href="{{ route('site.class-name-detail', ['category_id' => $item->category_id ?? 0, 'slug' => $item->slug ?? "", 'sub_category_id' => $item->sub_category_id ?? 0, 'sub_class_id' => $item->id ?? 0]) }}"> --}}
            <a href="{{ route('image.detail', ['id' => $item->id]) }}">
            <div class="custom_content">
                <img src="{{ asset($item->original_image) }}" alt="{{ $item->title }}" class="video_section_img hov">
                <h2 style="font-size: larger" class="h_black">{{ $item->title }}</h2>
            </div>
        </a>
        @endforeach
        @else

        {{-- {{ dd($galleryImages) }} --}}
        @foreach ($galleryImages as $item)
        {{-- {{ dd($item) }} --}}
        {{-- <div class="custom_content" >
            <a href="{{ asset($item->original_image) }}" data-fancybox="gallery-images" data-caption="{{ $item->title }}">
                <img src="{{ asset($item->original_image) }}" alt="{{ $item->title }}" class="video_section_img">
            </a>
            <h4 class="h_black">{{ $item->title }}</h4>
        </div> --}}
        
        <a href="{{ route('image.detail', ['id' => $item->id]) }}">
            <div class="custom_content">
                <img src="{{ asset($item->original_image) }}" alt="{{ $item->title }}" class="video_section_img hov">
                <h2 style="font-size: larger" class="h_black">{{ $item->title }}</h2>
            </div>
        </a>
        @endforeach
        @endif

    </div>
</div>