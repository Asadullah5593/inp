
@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/stylefinal.css') }}">
@endsection

@section('content')

{{-- {{ dd(currentUrl()) }} --}}
@if (str_contains(currentUrl(), 'photos') || str_contains(unicode_urldecode(currentUrl()),"تصاویر"))

        @include('site.gallerycomponents.image_categories')
    </div>
    @elseif (str_contains(currentUrl(), 'Photos') || str_contains(unicode_urldecode(currentUrl()),"تصاویر") || str_contains(currentUrl(), 'class-name-detail'))

        @include('site.gallerycomponents.image')
    </div>
    @elseif (str_contains(currentUrl(), 'photo-bank') || str_contains(unicode_urldecode(currentUrl()),"فوٹو-بینک") )
    @include('site.gallerycomponents.xinhuaimage')
        </div>
    @elseif (str_contains(currentUrl(), 'videos') || str_contains(unicode_urldecode(currentUrl()),"ویڈیوز") )
    @include('site.gallerycomponents.videos_categories')
    </div>
    @elseif (str_contains(currentUrl(), 'xinhua') || str_contains(unicode_urldecode(currentUrl()), 'شِنہوا') || str_contains(unicode_urldecode(currentUrl()), 'شنہوا'))
    @include('site.gallerycomponents.xinhuavideo')
    </div>

    @elseif (str_contains(currentUrl(), 'class-name') || str_contains(unicode_urldecode(currentUrl()),"تصاویر"))
        @include('site.gallerycomponents.sub_classes')
    </div>
@else
    @include('site.gallerycomponents.video')
@endif

@endsection

@section('script')


@endsection




