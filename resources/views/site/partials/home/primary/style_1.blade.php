<section>
    @include('site.partials.breaking_news')
    <div class="main_banner_container">
        <div id="sync1" class="banner_carousel owl-carousel">
        @if(@count($featuredSliderPosts) > 0)
            @foreach($featuredSliderPosts as $rows)
            <div class="banner_block">
                <div class="banner_image">
                    @if(isset($rows->post->bannerImage))
                        <img class="desk_image" height="350px" src="{{asset($rows->post->bannerImage->original_image)}}" alt="">
                    @endif
                    @if(isset($rows->post->respBannerImage))
                        <img class="resp_image"  src="{{asset($rows->post->respBannerImage->original_image)}}" alt="">
                    @else
                        <img class="resp_image"  src="{{asset($rows->post->bannerImage->original_image)}}" alt="">
                    @endif

                </div>
                <div class="banner_inner_block">
                    <div class="main_container">
                        <div class="banner_contect">
                            <div class="banner_content_inner">
                                <h1 class="title"> <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}"> {{$rows->post->title}} </a><span class="sub_ttl">{{ __('breaking') }}</span></h1>
                                {{--
                                <div class="view_secondary_btn">
                                    <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="view_secondary_cta">{{ __('view_more') }}</a>
                                </div>
                                --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @endif 
        </div>
    </div>
    
    @if(@count($featuredSliderPosts) > 0)
    <div class="latest_news_bg">
        <div class="main_container">
            <div class="latest_news_container">
                <h2 class="primary_title"><span class="small_i">i</span> {{ __('news') }} {{ __('stories') }}</h2>
                
                <div id="sync2" class="latest_news_carousel owl-carousel">
                    @foreach($featuredSliderPosts as $rows)
                    
                    <div class="latest_news_block">
                        <div class="img_block">
                            @if(isset($rows->post->bannerImage->original_image))
                            <img src="{{asset($rows->post->bannerImage->original_image)}}" alt="">
                            @endif
                        </div>
                        <div class="latest_news_content">
                          {{--  <h3 class="title"> <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}"> {{ Str::limit($rows->title, 24) }} </a></h3>
                            --}}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

   <!-- section one main starts here...... -->

<div style="display:flex;flex-wrap:wrap;width:" class="all_news">

    <div style="width:30% ;padding:1vw;">
        <h2 class="h_red">latest news</h2>

        <img class="inline_main" src="{{asset('images/default-post-image.jpg')}}" alt="">

        <h3 class="h_black">China's neihgbouring region:</h3>

        <h3 class="h_black">Global Times Editorial</h3>

        <p class="p_grey"> As I walk through the valley of the shadow of death
            I take a look at my life and realize there's nothin' left
            'Cause I've been blastin' and laughin' so long, that
            Even my momma thinks that my mind is gone</p>

        <hr class="hr_grey">
    </div>    

    
      



       


                

    
   

   
    





</div>



<!-- section one main ends overe here.... -->

<!-- section two vids start over here... -->
<div class="videos_section">
    <div class="top_area">
        <h2 class="h_red">videos</h2>
        <button class="top_btn">view page</button>
    </div>
    <div style="display:flex;flex-wrap:wrap;width:" >

        <div style="width:30% ;padding:1vw;" class="video_element">
            <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
            <h4 class="h_black">what is generative AI?</h4>
            <p class="p_grey">As I walk through the valley of the shadow of death
                I take a look at my life and realize there's nothin' left</p>
        </div>
       
    </div>


</div>

<!-- section two vids ends over here.... -->

<!-- section two photos start over here... -->
<div class="videos_section">
    <div class="top_area">
        <h2 class="h_red">photos</h2>
        <button class="top_btn">view page</button>
    </div>
   
    <div style="display:flex;flex-wrap:wrap;width:" >

        <div style="width:30% ;padding:1vw;" class="video_element">
            <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
            <h4 class="h_black">what is generative AI?</h4>
            <p class="p_grey">As I walk through the valley of the shadow of death
                I take a look at my life and realize there's nothin' left</p>
        </div>

        
       
    </div>

</div>

<!-- section two photos ends over here.... -->

<!-- section podcast starts over here... -->
<div class="videos_section">
    <div class="top_area">
        <h2 class="h_red">podcast</h2>
        <button class="top_btn">view page</button>
    </div>

    <div style="display:flex;flex-wrap:wrap;width:">
        
        <div style="width:22% ;padding:1vw;"  class="podcast_element">
            <img class="podcast_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
            <div class="podcast_element_inner">
                <h6 class="h_black">
                    the create fund: international winners of the unique content brief content
                </h6>
                <p style="font-size: x-small;" class="p_grey">
                    As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left
                </p>
            </div>
        </div>

        
        
       
    </div>

</div>



</section>