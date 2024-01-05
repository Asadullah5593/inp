<div style="width: 100%; margin:auto">
    <div style="display: grid;grid-template-columns: 1fr 1fr 1fr;row-gap: 1vw;column-gap: 1vw;">
        {{-- {{ dd($galleryImages) }} --}}
        @foreach ($galleryImages as $item)
        <div class="custom_content">
            <a href="{{ route('image.detail.home', $item->main_id) }}">

            {{-- <a href="{{ asset($item->original_image) }}" data-fancybox="gallery-images" data-caption="{{ $item->title }}"> --}}
                <img src="{{ asset($item->original_image) }}" alt="{{ $item->title }}" style="height:14vw !important; width:100%">
            </a>
            <h2 class="h_black" style="font-weight: 600;">{{ $item->title }}</h2>
        </div>   
        @endforeach
    </div>
</div>