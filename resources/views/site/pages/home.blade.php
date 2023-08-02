@extends('site.layouts.app')
@push('style')
<link rel="stylesheet" href="{{ asset('css/stylefinal.css') }}">
@endpush
@section('content')
    @if(!blank($primarySectionPosts))
    @include('site.partials.home.primary_section', [
        'section' => $primarySection,
        'posts' => $primarySectionPosts,
        'sliderPosts' => $sliderPosts,
    ])
    @endif

@endsection
