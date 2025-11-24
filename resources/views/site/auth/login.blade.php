@extends('site.layouts.app') 
@section('content')

    <div class="main_container">
        <div class="login_page">
            <h2 class="primary_title"><span>{{ __('login') }}</span></h2>
            <p>{{__('please_enter_your_user_information')}}</p>
                
             @include('site.partials.error')

            @if(session('success'))
                <div class="alert alert-success" style="color:green">
                    {{session('success')}}
                </div>
            @endif
            <form class="ragister-form" name="ragister-form" method="post" action="#">
            @csrf
            <div class="login_block">
                <div class="inner_container">
                    <div class="fields">
                            <div class="field">
                                <label class="label">
                                    <span>{{ __('email') }} *</span>
                                    </label>	
                                <div class="control">	
                                    <input name="email" type="email" required="required" placeholder="{{ __('input_email') }}"></div>
                                </div>
                            </div>
                        <div class="fields">
                                
                            <div class="field">
                                <label class="label">
                                    <span>{{ __('password') }} *</span>
                                </label>	
                                <div class="control">	
                                    <input name="password" type="password" placeholder="***********"></div>
                                </div>
                            </div>
                            
                            @if(settingHelper('captcha_visibility') == 1 )
                            
                            <div class="recaptcha">
                                {!! NoCaptcha::renderJs() !!}
                                {!! NoCaptcha::display() !!}
                            </div>
                            @endif

                            {{--
                                <div class="recaptcha">
                                    <img src="{{asset('images/recaptcha-img.jpg')}}" alt="">
                                </div>
                            --}}

                            <div class="sign_btn">
                                <button type="submit">{{ __('login') }}</button>
                            </div>
                    
                </div>	
                    
            </div>
            </form>
            
        </div>
    </div>
@endsection

@section('script')
    @if(defaultModeCheck() == 'sg-dark')
        <script type="text/javascript">
            jQuery(function($){
                $('.g-recaptcha').attr('data-theme', 'dark');
            });
        </script>
    @endif
@endsection
