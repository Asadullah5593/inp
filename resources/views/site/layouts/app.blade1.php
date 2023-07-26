<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="google-site-verification" content="x12Te-to1hGopngkU3dqVmfC9MrfSE0hSoYbKea262Y" />

    @include('site.partials.seo_og')

    <title>{{settingHelper('seo_title')}}</title>
    {{-- CSS --}}
 
    @if($language->text_direction == "RTL")
        <link rel="stylesheet" href="{{static_asset('site/css/rtl.min.css') }}" >
    @endif

    <!-- CSS File -->
    <link rel="stylesheet" href="{{ asset('css/style.css')}}">
    <link rel="stylesheet" href="{{ asset('css/style_media.css')}}">

    <!-- Owl Carousel css File path -->
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.css')}}">

    <!-- pushbar css file path -->
    <!-- <link rel="stylesheet" href="css/pushbar.css"> -->
    <link rel="stylesheet" href="{{ asset('css/pushbar.css')}}">

    <!--  -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    @yield('style')

    <link rel="stylesheet"  href="https://fonts.googleapis.com/css2?family={{data_get(activeTheme(), 'options.fonts')}}:wght@400;500;600;700&display=swap" >

<!-- Template Developed By  -->
    @stack('style')

    <style type="text/css">
        :root {
            --primary-color: {{data_get(activeTheme(), 'options.primary_color')}};
            --primary-font: {{\Config::get('site.fonts.'.data_get(activeTheme(), 'options.fonts').'')}};
            --plyr-color-main: {{data_get(activeTheme(), 'options.primary_color')}};
        }
    </style>

    <script async src="https://www.googletagmanager.com/gtag/js?id={{ settingHelper('google_analytics_id') }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('js', new Date());
        gtag('config', '{{ settingHelper('google_analytics_id') }}');
    </script>
</head>
{{-- dark class="sg-dark" --}}
<body class="{{defaultModeCheck()}}">

    @if(settingHelper('preloader_option')==1)
        <div id="preloader">
            <img src="{{static_asset('site/images/')}}/preloader-2.gif" alt="Image" class="tr-preloader img-fluid">
        </div>
    @endif
    
@include('site.layouts.header')
{{-- /.sg-header --}}

@yield('content')

@include('site.layouts.footer')
{{-- /.footer --}}

{{-- JS --}}


@stack('script')
    <script src="{{static_asset('site/js/jquery.min.js') }}"></script>
    <!-- <script src="{{asset('js/jquery.min.js')}}"></script> -->
    <script src="{{asset('js/owl.carousel.min.js')}}"></script>
    <script src="{{asset('js/pushbar.js')}}"></script>
    <script src="{{asset('js/main.js')}}"></script>
    <script defer src="{{static_asset('site/js/lazyload.js')}}"></script> -->

@php
    if(settingHelper('notification_status') == '1'){
        $onesignal_appid                    =   settingHelper('onesignal_app_id');
        $onesignal_actionmessage            =   settingHelper('onesignal_action_message');
        $onesignal_acceptbuttontext         =   settingHelper('onesignal_accept_button');
        $onesignal_cancelbuttontext         =   settingHelper('onesignal_cancel_button');
    }
@endphp


@if(!blank(\Request::route()))
    @if(\Request::route()->getName() == "article.detail")
        @if(settingHelper('adthis_option')==1 and settingHelper('addthis_public_id')!=null)
            {!! base64_decode(settingHelper('addthis_public_id')) !!}
        @endif

        @if(settingHelper('facebook_comment')==1)
            <div id="fb-root"></div>
            <script async defer crossorigin="anonymous"
                    src="https://connect.facebook.net/{{ settingHelper('default_language') }}/sdk.js#xfbml=1&version=v8.0&appId={{ settingHelper('facebook_app_id') }}&autoLogAppEvents=1"
                    nonce="JOvaLAFF"></script>
        @endif
    @endif
@endif

@yield('script')
@yield('player')
@yield('audio')

@isset($post)
    @if(!blank(\Request::route()))
        @if(settingHelper('adthis_option')==1 and settingHelper('addthis_public_id')!=null and \Request::route()->getName() == "article.detail")
            <script type="text/javascript">
                (function ($) {
                    "use strict";
                    var addthis_share = {
                        url: "{{ url()->current() }}",
                        title: "{{ $post->meta_title }}",
                        description: "{{ strip_tags($post->meta_description) }}",
                        media: "{{basePath(@$post->image)}}/{{ @$post->image->og_image }}"
                    }
                })(jQuery);
            </script>
        @endif
    @endif
@endisset


@if(settingHelper('custom_footer_js')!=null)
    {!! base64_decode(settingHelper('custom_footer_js')) !!}
@endif

<script type="text/javascript" src="{{ static_asset('site/js/webp-support.js') }}"></script>
<script type="text/javascript" src="{{ static_asset('site/js/custom.min.js')}}" ></script>

@yield('quiz')
</body>
</html>
