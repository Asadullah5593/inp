<style>
    .top_btn{
    
    background-color: red;
    padding-top: 5px;
    padding-bottom : 3px;
    color: white;
    text-align: center;
    font-weight: bolder !important;
    border: 1px solid red;
    float: right;
    text-transform: uppercase !important;
    /* padding: 0.5vw; */
    font-size: small !important;
    }
   .custom_all{
        display: grid;
        grid-template-columns: 1fr 1fr 1fr; 
        row-gap: 1vw;
        column-gap: 1vw;
   }

   .podcast_grid{
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1fr; 
        row-gap: 1vw;
        column-gap: 1vw;
   }

   .h_left{
        width: 50%
    }
    .h_right{
        width: 50%;
    }

    .inline_main{
        width: 100%;
    }

   

   @media (max-width: 768px) {
  .custom_all{
    display: flex;
    flex-direction: column;
  }
  .custom_content{
    width: 100%;
    margin: auto;
    
}
.podcast_grid{
        display: flex;
        flex-direction: column;
   }
}

</style>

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
                          
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    <div style="height: 2vw;"></div>

   <!-- section one main starts here...... -->

<div  class="general"> 
    <div class="custom_all">

        @if (count($featuredCategories))
        @foreach ($featuredCategories as $category_rows) 
            @php($categoryOtherPosts = \Modules\Post\Entities\Post::select("posts.*")->distinct()
            ->join('post_category', function($join) use ($category_rows)
            {
                $join->on("posts.id", "=","post_category.post_id")
                ->where('post_category.category_id','=',$category_rows->id)
                ->where('posts.visibility', 1)
                ->where('posts.featured', 1);
    
            })->orderBy('id','DESC')->limit(3)->get())
            {{-- {{ dd($categoryOtherPosts) }} --}}
             @php($featuredScheduledPosts = $featuredScheduledPostsAll->where('category_id',$category_rows->id)->sortBy('order')->values())
             @php($indexCount = 0)
    
             @php($indexDurationCount = 0)
            @if(!empty($featuredScheduledPosts[$indexDurationCount]) || !empty($categoryOtherPosts[$indexCount]))
            @if(isset($categoryOtherPosts[$indexCount]) || isset($featuredScheduledPosts[$indexDurationCount]->post))
            <div class="custom_content" >
                <h2 style="font-weight:bolder;font-size:large;" class="h_red">{{strtoupper($category_rows->category_name)}}</h2>
    
                @if(!empty($featuredScheduledPosts[$indexDurationCount]) )
                <img class="inline_main" src="{{asset($featuredScheduledPosts[$indexDurationCount]->post->image->original_image)}}" alt="">
    
                <h3 class="h_black">{{$featuredScheduledPosts[$indexDurationCount]->post->title}}</h3>
    
                <h3 class="h_black">{{date('M d, y', strtotime($featuredScheduledPosts[$indexDurationCount]->post->created_at))}}</h3>
    
                <p class="p_grey"></p>
                
                @php($indexDurationCount = $indexDurationCount + 1)
                @else
                @if(isset($categoryOtherPosts[$indexCount]) )
                    @if(!empty($categoryOtherPosts[$indexCount]))
                    @if($categoryOtherPosts[$indexCount]->visibility != 1 || $categoryOtherPosts[$indexCount]->featured != 1)
                    @php($indexCount = $indexCount + 1)
                    @endif
                    @if(isset($categoryOtherPosts[$indexCount]->image))
                        <img src="{{asset($categoryOtherPosts[$indexCount]->image->original_image)}}" class="inline_main" alt="">
                    @else
                        <img src="{{asset('images/default-post-image.jpg')}}" class="inline_main" alt="">
                    @endif
                    <h3 class="h_black">{{$categoryOtherPosts[$indexCount]->title}}</h3>
    
                    <h3 class="h_black">{{date('M d, y', strtotime($categoryOtherPosts[$indexCount]->created_at))}}</h3>
    
                    <p class="p_grey"></p>
                    @php($indexCount = $indexCount + 1)
                    @endif
                    @endif
                @endif
                {{-- Second block --}}
                @if(!empty($featuredScheduledPosts[$indexDurationCount]))
                <h3 class="h_black">{{$featuredScheduledPosts[$indexDurationCount]->post->title}}</h3>
    
                <h3 class="h_black">{{date('M d, y', strtotime($featuredScheduledPosts[$indexDurationCount]->post->created_at))}}</h3>
    
                <p class="p_grey"></p>
                @php($indexDurationCount = $indexDurationCount + 1)
                @else
                    @if(isset($categoryOtherPosts[$indexCount]) )
                    @if(!empty($categoryOtherPosts[$indexCount]))
                    @if($categoryOtherPosts[$indexCount]->visibility != 1 || $categoryOtherPosts[$indexCount]->featured != 1)
                    @php($indexCount = $indexCount + 1)
                    @endif
                    @if(isset($categoryOtherPosts[$indexCount]->image))
                        <img src="{{asset($categoryOtherPosts[$indexCount]->image->original_image)}}" class="inline_main" alt="">
                    @else
                        <img src="{{asset('images/default-post-image.jpg')}}" class="inline_main" alt="">
                    @endif
                    <h3 class="h_black">{{$categoryOtherPosts[$indexCount]->title}}</h3>
    
                    <h3 class="h_black">{{date('M d, y', strtotime($categoryOtherPosts[$indexCount]->created_at))}}</h3>
    
                    <p class="p_grey"></p>
                    @php($indexCount = $indexCount + 1)
                    @endif
                    @endif
                @endif
                {{-- Third Block --}}
                @if(!empty($featuredScheduledPosts[$indexDurationCount]))
                <h3 class="h_black">{{$featuredScheduledPosts[$indexDurationCount]->post->title}}</h3>
    
                <h3 class="h_black">{{date('M d, y', strtotime($featuredScheduledPosts[$indexDurationCount]->post->created_at))}}</h3>
    
                <p class="p_grey"></p>
                @php($indexDurationCount = $indexDurationCount + 1)
                @else
                    @if(isset($categoryOtherPosts[$indexCount]) )
                    @if(!empty($categoryOtherPosts[$indexCount]))
                    @if($categoryOtherPosts[$indexCount]->visibility != 1 || $categoryOtherPosts[$indexCount]->featured != 1)
                    @php($indexCount = $indexCount + 1)
                    @endif
                    @if(isset($categoryOtherPosts[$indexCount]->image))
                        <img src="{{asset($categoryOtherPosts[$indexCount]->image->original_image)}}" class="inline_main" alt="">
                    @else
                        <img src="{{asset('images/default-post-image.jpg')}}" class="inline_main" alt="">
                    @endif
                    <h3 class="h_black">{{$categoryOtherPosts[$indexCount]->title}}</h3>
    
                    <h3 class="h_black">{{date('M d, y', strtotime($categoryOtherPosts[$indexCount]->created_at))}}</h3>
    
                    <p class="p_grey"></p>
                    @php($indexCount = $indexCount + 1)
                    @endif
                    @endif
                @endif
                <hr class="hr_grey">
            </div>    
            @endif
            @endif
        @endforeach
        @endif

    </div>
   
</div>



<!-- section one main ends overe here.... -->

<!-- section two vids start over here... -->
@if(@count($galleryVideos) > 0)
@if($language->text_direction == "LTR")
@php($slug = "videos")
@else
@php($slug = "ویڈیوز" )
@endif
<div class="videos_section">
    <div class="top_area">
        <div class="h_left">
            <h2 style="font-weight:bolder;font-size:large;" class="h_red">videos</h2>

        </div>
        <div class="h_right">
            <a class="top_btn" style="padding-top: 5px;font-size: 11px;padding-bottom: 3px;padding-left: 4px;padding-right: 4px;" href="{{route('site.category', ['slug' => $slug])}}">view page</a>
        </div>
    </div>
    <div class="custom_all" >
        @foreach ($galleryVideos  as $item)
        {{-- <div class="mobile_element">
            @if(!empty($item->video))
            <a data-fancybox="video-gallery" href="{{asset($item->original)}}"  id="openPopUp" class="profile pop">
            @else
            <a href="#popUp" data-title="{{$item->title}}" data-video-url="" id="openPopUp" class="profile pop">
            @endif 
            @if(isset($item->og_image))
            <img alt="" src="{{asset($item->og_image)}}"  class="video_section_img" />
            <img alt="" class="customestyle" src="{{asset('images/video_playicon.png')}}"/>
            @else
            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
            @endif
        </a>
        <h4 class="h_black">{{ $item->title }}</h4>
        <p style="padding-top: 10px;">{{ $item->description }}</p>
        </div> --}}
        <a href="{{ route('video.detail',$item->video_id) }}">
            {{-- {{ dd($item) }} --}}
            <div class="custom_content">
              <img src="{{ asset($item->og_image) }}" alt="{{ $item->title }}" class="video_section_img">
              <h4 class="h_black">{{ $item->title }}</h4>
              <p class="h_black" style="padding-top: 10px;">{{ $item->description }}</p>
          </div>   
        </a>    
        {{-- <div style="width:30% ;padding:1vw;" class="video_element">
            <a href="{{ route('video.detail',['id'=>Crypt::encrypt($video->id)]) }}" class="img_block">
                @if(isset($video->videoThumbnail->original_image))
                    <img src="{{asset($video->videoThumbnail->original_image)}}" alt="" lass="video_section_img">
                @endif
            </a>
            <h4 class="h_black">{{$video->title}}</h4>
            <p class="p_grey">@if(isset($video->ytapi->statistics->viewCount)){{ ($video->ytapi->statistics->viewCount) }} views @endif</p>
        </div> --}}
        @endforeach
       
    </div>
</div>
@endif
<!-- section two vids ends over here.... -->
@if(@count($galleryImages) > 0)
@if($language->text_direction == "LTR")
@php($slug = "photos")
@else
@php($slug = "تصاویر" )
@endif
<!-- section two photos start over here... -->
<div class="videos_section">
    <div class="top_area">
        <div class="h_left">
            <h2 style="font-weight:bolder;font-size:large;" class="h_red">photos</h2>

        </div>
        <div class="h_right">
            <a class="top_btn" href="{{route('site.category', ['slug' => $slug])}}" style="padding-top: 5px;font-size: 11px;padding-bottom: 3px;padding-left: 4px;padding-right: 4px;">view page</a>

        </div>
    </div>
   
    <div class="custom_all" >
        @foreach($galleryImages  as $images)
        <div class="custom_content" class="video_element">
            <img src="{{asset($images->original_image)}}" alt="" class="video_section_img">
            <h4 class="h_black">{{ $images->title }}</h4>
            <p class="p_grey"></p>
        </div>
        @endforeach
    </div>

</div>
@endif
<!-- section two photos ends over here.... -->

<!-- section podcast starts over here... -->
<div class="general">
    <div class="top_area">
        <div class="h_left">
            <h2 style="font-weight:bolder;font-size:large;" class="h_red">podcast</h2>


        </div>
        <div class="h_right">
            <a class="top_btn" href="{{route('site.category', ['slug' => $slug])}}" style="padding-top: 5px;font-size: 11px;padding-bottom: 3px;padding-left: 4px;padding-right: 4px;">view page</a>

        </div>
    </div>

    <div  class="podcast_grid">
        
        
        {{-- <div class="podacts_pg_element"> --}}
            @foreach ($audios as $index => $item)
   

                {{-- <div class="custom_content"  class="podacts_pg_element">
                    <img data-toggle="modal" data-target="#myModal_{{ $item->id }}" src="{{ asset($item->banner) }}" alt="" class="openButton podcast_pg_img" style="height: 20vh">
                    <h6 class="h_black">{{ $item->title }}</h6>                
                      
                </div>  --}}

                <div class="podcast_element custom_podcast">
                    <img data-toggle="modal" data-target="#myModal_{{ $item->id }}" src="{{ asset($item->banner) }}" alt="" class="openButton podcast_img">
                    <div class="podcast_element_inner">
                        <h6 
                        style="font-weight: bolder; font-size:x-small;" class="h_black">{{ $item->title }}
                        </h6>
                        <p style="font-size: xx-small; margin-top: 0%;" class="p_grey">
                            Lorem ipsum dolor sit, amet consectetur adipisicing elit. Facere, maxime veniam. Reprehenderit labore illum recusandae!
                        </p>
                    </div>
                </div>
               
    
                <div class="modal fade" id="myModal_{{ $item->id }}">
                    <div class="modal-dialog">
                      <div class="modal-content">
                  
                        <!-- Modal Header -->
                        <div class="modal-header">
                          <h4 class="modal-title"> </h4>
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                  
                        <!-- Modal Body -->
                        <div class="modal-body">
                            <img id="openButton" src="{{ asset($item->banner) }}" alt="" class="podcast_pg_img">
                            <h6 style="text-align: center" class="h_black">{{ $item->title }}</h6>
                            <h6 class="p_grey">Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto, sed.</h6>
                            <h4 style="margin-bottom: 1vw"  class="h_black">22/12/2023</h4>
                            <audio controls class="audio-player" style="width:100%">
                                <source src="{{ asset($item->original) }}" type="audio/mpeg">
                                    <source src="{{ asset($item->original) }}" type="audio/wav">
                                        <source src="{{ asset($item->original) }}" type="audio/mp3">
            
                                    Your browser does not support the audio element.
            
                            </audio>
                        </div>
                  
                        <!-- Modal Footer -->
                      
                  
                      </div>
                    </div>
                  </div>
                  
             

            @endforeach

    

</div> 

</div>



</section>