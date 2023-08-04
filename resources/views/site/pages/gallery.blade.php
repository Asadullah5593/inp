
@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/stylefinal.css') }}">
@endsection

@section('content')

@if (str_contains(currentUrl(), 'photos') || str_contains(unicode_urldecode(currentUrl()),"تصاویر") || str_contains(currentUrl(), 'photo-bank') || str_contains(unicode_urldecode(currentUrl()),"فوٹو-بینک") )

        @include('site.gallerycomponents.image')
    </div>
@else
    @include('site.gallerycomponents.video')
@endif

@endsection

@section('script')


@endsection





