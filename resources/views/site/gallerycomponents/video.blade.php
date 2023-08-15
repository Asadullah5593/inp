    <!-- inp-wealthpk articles section starts here.... -->
    <div class="general">
        <div class="top_area">
            <h2 class="h_red">VIDEOS</h2>
        </div>
        <img class="top_img" src="{{asset('images/20221110170155_galleryImage_big10.jpg')}}" alt="">
    </div>

    <!-- section two vids start over here... -->
    <div class="videos_section">
        <div class="top_area">
            <h2 class="h_black_caps"><span class="h_red">videos</span></h2>
            <button style="font-size: 11px !important;" class="top_btn">view page</button>
        </div>

        <div class="team">
            <ul class="auto-grid" role="list">
                @foreach($galleryVideos as $item)
                <li>
                    @if(!empty($item->video))
                    <a data-fancybox="video-gallery" href="{{asset($item->original)}}"  id="openPopUp" class="profile pop">
                    @else
                    <a href="#popUp" data-title="{{$item->title}}" data-video-url="" id="openPopUp" class="profile pop">
                    @endif 
                    <p>{{$item->title}}</p>
                        @if(isset($item->original_image))
                        <img alt="" src="{{asset($item->original_image)}}" />
                        <img alt="" class="customestyle" src="{{asset('images/video_playicon.png')}}"/>
                        @else
                            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                        @endif
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
        {{-- <div class="videos_row">
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
        </div> --}}

        {{-- <div class="videos_row">
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
        </div> --}}
{{-- 
        <div class="videos_row">
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
        </div> --}}

        {{-- <div class="videos_row">
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
        </div> --}}

        {{-- <div class="videos_row">
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
        </div> --}}

        {{-- <div class="videos_row">
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
        </div> --}}

        {{-- <div class="videos_row">
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
            <div class="video_element">
                <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="video_section_img">
                <h4 class="h_black">what is generative AI?</h4>
                <p class="p_grey">As I walk through the valley of the shadow of death
                    I take a look at my life and realize there's nothin' left</p>
            </div>
        </div> --}}

    </div>

    <!-- section two vids ends over here.... -->
{{-- <div class="main_container">
    <div class="news_container">
        <div class="category_container">
            <h2 class="primary_title">{{$slug}}</h2>
            @if(isset($category->video))
                <div class="page_banner">
                    <div class="banner_inner">
                        <div class="image_block">
                            <!-- <iframe width="100%" height="80%" class="embed-responsive-item embedded-video" src="{{asset($category->video->original)}}" allowfullscreen ng-show="showvideo"></iframe> -->
                            <video class="embed-responsive-item embedded-video embedded-video-style" width="100%" loop="true" autoplay="autoplay" controls="false" muted>
                                <source src="{{asset($category->video->original)}}"/>
                            </video>
                        </div>
                    </div>
                </div>
           @elseif(isset($subCategory->original_image))
                <div class="page_banner">
                    <div class="banner_inner">
                        <div class="image_block">
                            <img src="{{asset($subCategory->original_image)}}" alt=""> 
                        </div>
                    </div>
                </div>
			@else
			<div class="page_banner">
                    <div class="banner_inner">
                        <div class="image_block">
                            <img src="{{asset($category->original_image)}}" alt=""> 
                        </div>
                    </div>
                </div>
            @endif
            @if (str_contains(currentUrl(), 'xinhua-pakistan-service'))
                <div class="gobalink">
                    <a href="{{route('site.sub-category', ['category'=> 'xinhua-pakistan-service','slug' => 'globalink'])}}" class="">
                        <img class="desk_logo" src="{{asset('images/global_link.png')}}" alt="">
                    </a>
                </div>
                @endif
                @if (str_contains(unicode_urldecode(currentUrl()),"شِنہوا-پاکستان-سروس"))
                <div class="gobalink">
                    <a href="{{route('site.sub-category', ['category'=> 'شِنہوا-پاکستان-سروس','slug' => 'گلوبل-لنک'])}}" class="">
                        <img class="desk_logo" src="{{asset('images/global_link.png')}}" alt="">
                    </a>
                </div>
            @endif
            <div class="team">
                <ul class="auto-grid" role="list">
                    @foreach($galleryVideos as $item)
                    <li>
                   @if(!empty($item->video))
                        <a data-fancybox="video-gallery" href="{{asset($item->video->original)}}"  id="openPopUp" class="profile pop">
                        @else
                        <a href="#popUp" data-title="{{$item->title}}" data-video-url="" id="openPopUp" class="profile pop">
                        @endif 
						<!--<a href="{{ route('video.detail',['id'=>Crypt::encrypt($item->id)]) }}" target="_blank" class="profile">-->
                        <p>{{$item->title}}</p>
                            @if(isset($item->videoThumbnail->original_image))
                            <img alt="" src="{{asset($item->videoThumbnail->original_image)}}" />
							<img alt="" class="customestyle" src="{{asset('images/video_playicon.png')}}"/>
                            @else
                                <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                            @endif
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div> --}}
<!-- POP UP -->
<!--<aside id="popUp" class="popup" style="display:none">
    <div class="popUpContainer">
		<div class="cu-height">
        <a href="#!" class="closePopUp">X</a>
		</div>
      <article class="video-ur">
        <video class="embed-responsive-item embedded-video embedded-video-style videoUrl" width="100%" loop="true" autoplay="autoplay" controls="false" muted>
            
        </video>
		<h1 class="custome-title title" style="background-color:white">Nicee!</h1>
      </article>
   </div>        
   <a href="#!" class="closePopUpOutSide"></a>    
</aside>

<script>
   $('.pop').click(function(){
	$('.popup').css('display','block');
    if($(this).data('video-url')!='')
    {
		row='<video class="embed-responsive-item embedded-video embedded-video-style videoUrl" width="100%" loop="true" autoplay="autoplay" controls="false" muted>'
        row+='<source src="'+$(this).data('video-url')+'"/>'    
        row+='</video>';
        $('.video-ur').html(row);
		$('.title').html($(this).data('title'));
    }else{
        $('.title').html($(this).data('title'));
    }
        
    });
	
	$('.closePopUp').click(function(){
	$('.video-ur').empty();
	$('.popup').css('display','none');		
	});
</script>-->
 