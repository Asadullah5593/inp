@extends('site.layouts.app')

@section('content')

    <div class="main_container">
        <div class="rss_feed">
            <div class="primary_title"><span> {{__('news_feed')}} </span></div>
        
            @include('site.partials.error')

            @if (!($errors->any()))
                <div class="alert alert-success" style="color:green">
                    {{session('success')}}
                </div>
            @endif

            <form class="rss-form" name="rss-form" method="post" action="{{ route('subscribe-rss') }}" enctype="multipart/form-data">
                @csrf

                <div class="forms">
                    <div class="fields margin_btm">
                        <input name="first_name" placeholder="{{__('first_name')}}" class="half_width">
                        <input name="last_name" placeholder="{{__('last_name')}}" class="half_width">
                        <input name="email" placeholder="{{__('email')}}" class="half_width">
                        <input name="company_name" placeholder="{{__('company_name')}}" class="half_width">
                        <br><br>

                        <label> {{__('notification_on')}}</label><br><br>

                        @foreach($categories as $rows)
                            <div class="inp-box">
                                <input class="validate[required]" name="category_id[]" type="checkbox" value="{{$rows->id}}">
                                <span class="on-box">{{$rows->category_name}}</span>
                            </div>

                        @endforeach
                    
                    </div>
                    <div class="custom-display">
                        @if(settingHelper('captcha_visibility') == 1 )
                            <div class="recaptcha">
                                {!! NoCaptcha::renderJs() !!}
                                {!! NoCaptcha::display() !!}
                            </div>
                        @endif
                    </div>
                    {{--
                    <div class="verfication margin_btm">
                        <span>verfication</span>	
                        <img src="images/recaptcha-img.jpg" alt="">
                    </div>
                    --}}
                    <div class="submit ">
                        <button>{{ __('submit') }}</button>
                    </div>
                    
                </div>
            </form>
        </div>

    </div>
@endsection