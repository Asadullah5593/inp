
@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/stylefinal.css') }}">
@endsection

@section('content')

@if (str_contains(currentUrl(), 'photos') || str_contains(unicode_urldecode(currentUrl()),"تصاویر") || str_contains(currentUrl(), 'photo-bank') || str_contains(unicode_urldecode(currentUrl()),"فوٹو-بینک") )

        @include('site.gallerycomponents.image_categories')
    </div>
@else
    @include('site.gallerycomponents.videos_categories')
@endif

@endsection

@section('script')


@endsection





