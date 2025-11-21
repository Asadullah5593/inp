<meta name="robots" content="noindex, nofollow">
@extends('site.layouts.app')

@section('content')
<div class="main_container ">
	<div class="error-text-center my-5">
	    <div class="error mx-auto error_title" data-text="500"><img src="{{asset('images/500-text.png')}}"></div>
	    <p class="text-gray-500 mb-0 error_message">{{ __('500_message') }} </p>
	    <p class="text-gray-500 mb-0 error_message"><img src="{{asset('images/404-shape.png')}}"></p>
	    <a href="{{route('home')}}" class="error_link">{{ __('back_to_home') }}</a>
	</div>
</div>
@endsection