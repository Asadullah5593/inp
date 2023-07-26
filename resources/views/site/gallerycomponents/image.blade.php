<div class="main_container">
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
</div>