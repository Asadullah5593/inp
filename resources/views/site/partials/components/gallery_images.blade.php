<div style="width: 100%; margin:auto">
    <div style="display: grid;grid-template-columns: 1fr 1fr 1fr;row-gap: 1vw;column-gap: 1vw;">
        {{-- {{ dd($galleryImages) }} --}}
        @foreach ($galleryImages as $item)
        <div class="custom_content">
            {{-- <a href="{{ route('image.detail.home', 28) }}"> --}}
            <a href="{{ route('site.category-name', ['category' => $item->category_id, 'slug' => $item->slug, 'category_name' => $item->category_name]) }}">

            {{-- <a href="{{ asset($item->original_image) }}" data-fancybox="gallery-images" data-caption="{{ $item->title }}"> --}}
                <img src="{{ asset($item->original_image) }}" alt="{{ $item->sub_category_name }}" style="height:14vw !important; width:100%">
            </a>
            <h2 class="h_black" style="font-weight: 600;">{{ $item->sub_category_name }}</h2>
        </div>   
        @endforeach
    </div>
</div>