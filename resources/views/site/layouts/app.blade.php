<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

  @include('site.partials.seo_og')

    <title>{{ settingHelper('application_name') }}</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- CSS File -->
        @if($language->text_direction == "RTL")
            <link rel="stylesheet" href="{{static_asset('css/style-urdu-inp.css')}}">
            <link rel="stylesheet" href="{{static_asset('css/style_urdu_media.css')}}">
        @else
            <link rel="stylesheet" href="{{static_asset('css/style-inp.css')}}">
            <link rel="stylesheet" href="{{static_asset('css/style_media.css')}}">
        @endif

        <!-- Owl Carousel css File path -->
        <link rel="stylesheet" href="{{static_asset('css/owl.carousel.css')}}">
        <!-- pushbar css file path -->
        <link rel="stylesheet" href="{{static_asset('css/pushbar.css')}}">   
    
        <link rel="stylesheet" href="{{ static_asset('site/css/plyr.css') }}" />


        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
       
        @if($language->text_direction == "RTL")
            <link rel="stylesheet" href="{{static_asset('site/css/rtl.min.css') }}" >
        @endif

        <!-- favicon -->

        <link rel="icon" href="{{static_asset(SettingHelper('favicon'))}}" type="image/png"/>
        
        <meta name="msapplication-TileColor" content="#ffffff">
        
        <meta name="theme-color" content="#ffffff">
        <!-- end favicon -->

    @yield('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css">


    {{--
        <link rel="stylesheet" type="text/css" href="{{static_asset('css/font-awesome.css') }}">
        
        <link rel="stylesheet"  href="https://fonts.googleapis.com/css2?family={{data_get(activeTheme(), 'options.fonts')}}:wght@400;500;600;700&display=swap" >

        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&amp;display=swap" rel="stylesheet">

        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/@fancyapps/fancybox@3.5.6/dist/jquery.fancybox.min.css">


    --}}


<!-- Template Developed By  -->
    @stack('style')
    <style type="text/css">
        :root {
            --primary-color: {{data_get(activeTheme(), 'options.primary_color')}};
            --primary-font: {{\Config::get('site.fonts.'.data_get(activeTheme(), 'options.fonts').'')}};
            --plyr-color-main: {{data_get(activeTheme(), 'options.primary_color')}};
        }
		.fancybox-is-open .fancybox-bg{
			opacity:0.5;
		}
        
    </style>

   
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ settingHelper('google_analytics_id') }}"></script>
 
	<!-- Google tag (gtag.js) -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=G-HD326M6PV0"></script>
		<script>
		  window.dataLayer = window.dataLayer || [];
		  function gtag(){dataLayer.push(arguments);}
		  gtag('js', new Date());

		  gtag('config', 'G-HD326M6PV0');
		</script>
		<meta name="msvalidate.01" content="CE821E61B45D58DDB59465A6DEB3E0F0" />
		
		<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '942172814289621');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=942172814289621&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

	<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8850620321229089"
     crossorigin="anonymous"></script>
       <script type="application/ld+json">
            {
              "@context": "https://schema.org",
              "@type": "NewsMediaOrganization",
              "name": "Independent News Pakistan",
              "url": "https://www.inp.net.pk/",
              "logo": "https://www.inp.net.pk/images/INP_header_logo.png",
              "sameAs": [
                "https://www.facebook.com/inp.net.pk",
                "https://twitter.com/inppakistan",
                "https://www.youtube.com/channel/UCyaZwXqhCUx22_dNhiYSnBA"
              ]
            }
            </script>
</head>

<body class="{{defaultModeCheck()}}">

@include('site.layouts.header')

{{-- /.sg-header --}}


@yield('content')

@include('site.layouts.footer')

{{-- /.footer --}}

{{-- JS --}}

@section('player')
    <script src="{{static_asset('site/js/plyr.js') }}"></script>
    <script src="{{static_asset('site/js/plyr_ini.js') }}"></script>
@endsection
@stack('script')
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-R5Z21P1SVS"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-R5Z21P1SVS');
</script>
<script src="{{static_asset('site/js/jquery.min.js') }}"></script>
<!-- <script src="{{asset('js/jquery.min.js')}}"></script> -->
<script src="{{asset('js/owl.carousel.min.js')}}"></script>
<script src="{{asset('js/pushbar.js')}}"></script>
<script src="{{asset('js/main.js')}}"></script>

<script defer src="{{static_asset('site/js/lazyload.js')}}"></script>

<script src="{{asset('js/fancybox.js')}}"></script>

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8850620321229089" crossorigin="anonymous"></script>




<script>
    $(document).ready(function () {
        $('[data-fancybox]').fancybox({
        // Options will go here
        buttons : [
            'close'
        ],
        wheel : false,
        // width : 500px,
        // transitionEffect: "slide",
         thumbs          : false,
        // hash            : false,
        loop            : true,
        // keyboard        : true,
        // toolbar         : false,
         animationEffect : true,
        // arrows          : true,
        // clickContent    : false
        });
    });
</script>

<script>
    $(document).ready(function(){

        $('.videos video').click(function(){

            $(this).addClass('active').siblings().removeClass('active');

            var src = $(this).attr('src');
            $('.main-video video').attr('src',src);
        });
    });
</script>

<script>

    $(document).ready(function(){

        $('.terms_1').addClass('cms_tab_active');
    });

    $(document).ready(function(){
        $('#tab0').attr( 'checked', true )
    });

    $(document).ready(function(){

    $('.banner_carousel').owlCarousel({
        items:1,
        lazyLoad:true,
        loop:true,
        margin:0,
    });
    
    $('.latest_news_carousel').owlCarousel({
        items:4,
        lazyLoad:false,
        loop:false,
        margin:0,
    });
    });
    
</script>
        
    @if($language->text_direction === "RTL")
    <script>
        $('.banner_carousel').owlCarousel({
        rtl:true, // add this to the rest of the options
        items:1,
        lazyLoad:true,
        loop:true,
        margin:0,
        dots: false,
        loop: true,
        navText:['<img src="/images/latest_news_prev.png">','<img src="/images/latest_news_next.png">'],
        responsive: {
          0: {
            item: 1,
            autoplay: true,
        nav: true,
        dots:false
          },
          900: {
            items: 1,
            autoplay: true
          }
        },
    });
    $('.latest_news_carousel').owlCarousel({
        rtl:true, // add this to the rest of the options
        dots: false,
        margin:15,
        items:4,
        navText:['<img src="/images/latest_news_prev_1.png">','<img src="/images/latest_news_next_1.png">'],
        responsive: {
                    0: {
                      items: 1,
                       dots:false,
                      nav:true
                    },
                    500: {
                      items: 2,
                      dots:false,
                      nav:true

                    },
                    767: {
                        items: 3,
                        dots:false,
                      nav:true
                    },
                    1080: {
                      items: 4,

                    }
                  },
    });
    </script>
    @endif
    <script>
        $(document).ready(function(){
        //Display the block after scrolling 600px down
        $(window).scroll(function(){
        // alert("hello");
            if($(window).scrollTop() > 20){
                $('.header_wraper').addClass("sticky_header");
                // adding class for Search Block 
                $('.top_bar_inner .right_col').addClass("search_adjst");
                
            } 
        });

        //Hiding the block when scrolling screen is less than 600px
        $(window).scroll(function(){
            if($(window).scrollTop() < 20){
                $('.header_wraper').removeClass("sticky_header");
                // Removing class for Search Block
                $('.top_bar_inner .right_col').removeClass("search_adjst");
            }
        });
        });
    </script>

    <script>
        $(document).ready(function(){
            @if(str_contains(currentUrl(), 'xinhua'))
                $('body').addClass('china_version');
            @elseif(str_contains(currentUrl(), 'saudi') )
                $('body').addClass('saudi_version');
            @elseif(str_contains(currentUrl(), 'wealth'))
                $('body').addClass('inp_wealth');
            @elseif(str_contains(currentUrl(), 'article'))
                $('body').addClass('inp_wealth');
            @endif
        });
    </script>

    <script>
        $(document).ready(function(){
            $("body").css("-webkit-user-select", "none");
            $("body").css("-moz-user-select", "none");
            $("body").css("-ms-user-select", "none");
            $("body").css("-o-user-select", "none");
            $("body").css("user-select", "none");
        });
    </script>

    <script>
        function searchWord(event,obj)
        {
            
            var word  = $('#search_word').val();
            
            // alert(word);

            // var decodedString = Base64.decode(word);

            if(word === '')
            {
                word = "all";
            }
        
            var route ="{{url('search-word')}}/"+word;

            $.get(route,function(data)
            {
                // $('.search_suggestion').toggle();

                $('.search_suggestion').html(data);
            });
        }

    </script>
    <script>
        function openGallery(event,obj)
        {
            event.preventDefault();
            
            var route = "{{url('gallery-items')}}/"+obj;

            $.get(route,function(data)
            {
                console.log(data.view);
                
                if(data.option === "Videos")
                {
                    $('.tablinks_images').removeClass("active");
                    $('.tablinks_videos').addClass("active");
                }
                else{
                    $('.tablinks_videos').removeClass("active");
                    $('.tablinks_images').addClass("active");
                }
                $('.gallery_data').html(data.view);
            });
        }
    </script>
    <script>
          document.getElementById('openButton').addEventListener('click', function() {
    document.getElementById('popup').style.display = 'block';
});

function closePopup() {
    document.getElementById('popup').style.display = 'none';


    </script>
    

<!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>





<script src="path/to/pushbar.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize Pushbar
        new Pushbar({
            blur: true,
            overlay: true
        });
    });
</script>

<script>
    // Pause audio when modal is closed
    $('.modal').on('hidden.bs.modal', function () {
        $(this).find('audio.audio-player')[0].pause();
    });
</script>







@yield('quiz')
</body>
</html>