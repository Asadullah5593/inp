<div class="general">
    <div class="top_area">
        <h1 class="h_red">INP-PHOTOS</h1>
    </div>
</div>

<!-- post section starts over here... -->

<div class="post_border">

    <!-- post starts over........ -->

    <div class="example-2 card">
        <div class="wrapper">
            <div class="header">

                <div class="date">
                    <span class="h_red">published:</span>
                    <span class="day">6</span>
                    <span class="month">hours</span>
                    <span class="year">ago</span>
                </div>
                <br>
                <div class="date">
                    <i class='fa-solid fa-location-dot' style='color: red'></i>
                    <span class="h_red">singapore</span>
                </div>

                <div class="buttons_onpost">
                    <button class="share_btn">
                        <i class='fas fa-share' style='color:#fafafa'></i>
                        share
                    </button>

                    <button class="download_btn">
                        <i class='fas fa-download' style='color:green'></i>
                        download free
                    </button>

                </div>

            </div>
            <div class="data">
                <div class="content">

                    <span style="font-size: larger;" class="author">Read Deatils</span>

                    <!-- <h1 class="title"><a href="#">Stranger Things: The sound of the Upside Down</a></h1> -->
                    <p class="text">The antsy bingers of Netflix will eagerly anticipate the digital release of the
                        Survive soundtrack, out today.</p>
                    <a href="#" class="button">Read more</a>
                </div>
            </div>
        </div>
    </div>
    <!-- post ends over here...... -->

    <!-- post starts over........ -->

    <div class="example-2 card">
        <div class="wrapper">
            <div class="header">

                <div class="date">
                    <span class="h_red">published:</span>
                    <span class="day">6</span>
                    <span class="month">hours</span>
                    <span class="year">ago</span>
                </div>
                <br>
                <div class="date">
                    <i class='fa-solid fa-location-dot' style='color: red'></i>
                    <span class="h_red">singapore</span>
                </div>

                <div class="buttons_onpost">
                    <button class="share_btn">
                        <i class='fas fa-share' style='color:#fafafa'></i>
                        share
                    </button>

                    <button class="download_btn">
                        <i class='fas fa-download' style='color:green'></i>
                        download free
                    </button>

                </div>

            </div>
            <div class="data">
                <div class="content">

                    <span style="font-size: larger;" class="author">Read Deatils</span>

                    <!-- <h1 class="title"><a href="#">Stranger Things: The sound of the Upside Down</a></h1> -->
                    <p class="text">The antsy bingers of Netflix will eagerly anticipate the digital release of the
                        Survive soundtrack, out today.</p>
                    <a href="#" class="button">Read more</a>
                </div>
            </div>
        </div>
    </div>
    <!-- post ends over here...... -->


</div>
</div>

<!-- post section ends over here.... -->

<div class="all_news photos_3_block" style="display: flex; flex-wrap:wrap">

    @foreach ($galleryImages as $item)
    <div style="width: 29%; padding:1vw; height:100%">
        <a href="{{ asset($item->original_image) }}" data-fancybox="gallery-images" data-caption="{{ $item->title }}">
            <img src="{{ asset($item->original_image) }}" alt="{{ $item->title }}" class="video_section_img">
        </a>
        <h4 class="h_black">{{ $item->title }}</h4>
    </div>   
    @endforeach

    {{-- <div class="column_one">
        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">


    </div> --}}

    {{-- <div class="column_two">
        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

    </div>

    <div class="column_three">
        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

        <img src="{{asset('images/default-post-image.jpg')}}" alt="" class="photos_2_img">

    </div> --}}
</div>
{{-- <div class="main_container">
    <div class="news_container">
        <div class="category_container">
            <h2 class="primary_title"><span>{{$slug}}</span></h2>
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
            <p class="imglist">
                @foreach($galleryImages as $item)
                <a href="{{asset($item->original_image)}}" data-fancybox="group" data-caption="{{$item->title}}">
                    <img src="{{asset($item->original_image)}}" />
                </a>
                @endforeach
            </p>
        </div>
    </div>
</div> --}}