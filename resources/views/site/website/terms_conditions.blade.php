@extends('site.layouts.app')

@section('content')
<div class="main_container">
    <div class="cms_page">
        <div id="side_bar" class="cms_side_bar" style="">
            <ul class="sticky_side">
                @if(@count($terms_conditions) > 0)
                    @foreach($terms_conditions as $key => $terms)
                        <li><a class="terms_{{$key}}" onclick="goToByScroll('{{$key}}')">{{$terms->title}}</a></li>
                    @endforeach
                @endif
            </ul>
        </div>

        <div class="cms_page_content side_bar_height">
            @if(@count($terms_conditions) > 0)

                @foreach($terms_conditions as $key => $terms)
        
                <h3 id="{{$key}}">@if($key != 0){{$key}}. @endif {{$terms->title}}</h3>
                <p class="text">
                    {!!$terms->content!!}
                </p>
                @endforeach
            @endif
        </div>
    </div>

</div>

@endsection