


<style>
    .vid_grid{
        display: grid;
        grid-template-columns: 1fr 1fr 1fr; 
        row-gap: 1vw;
        column-gap: 1vw;
    }

    .h_left{
        width: 50%
    }
    .h_right{
        width: 50%
    }

    .vidimg{
        max-width: 100%;
    }


   

   @media (max-width: 768px) {
  .vid_grid{
    display: flex;
    flex-direction: column;
  }
  .vid_element_responsive{
    width: 100%;
    margin: auto;
    
}

}
</style>


<!-- inp-wealthpk articles section starts here.... -->
<div style="margin-top: 2vw" class="general" >
    {{-- <div class="top_area">
        <h1 style="font-weight:800%;font-size:xx-large;" class="h_red">{{ucwords($category->category_name)}}</h1>
    </div> --}}
    @if(isset($category->video) || isset($category->original_image))
        {{-- @if(isset($category->video) && $category->is_video==1)
        <video class="embed-responsive-item embedded-video embedded-video-style" width="100%" loop="true" autoplay="autoplay" controls="false" muted>
            <source src="{{asset($category->video->original)}}"/>
        </video>
        @else
        <img class="top_img"  src="{{asset('images/20221110170155_galleryImage_big10.jpg')}}" alt=""> 
        @endif --}}
        {{-- <img src="{{asset($category->original_image)}}" alt="" class="top_img"> --}}
    @endif
</div>


<div style="margin-top: 1vw;" class="general">
    <div class="top_area">
        <h1  class="top_area">
            <h1 style="font-weight:bolder;font-size: 20px;" class="h_red">videos</h1>
    </div>
</div>
        <div class="general">
            
            <div class="vid_grid">
                @foreach($galleryVideos as $item)
{{--             
                <div class="vid_element_responsive">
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
                <h4 class="h_black">{{ $item->title }}</h4>
            
                </div> --}}       
                <a href="{{ route('video.detail',[$item->video_id,$slug]) }}">
                    {{-- {{ dd($item) }} --}}
                    <div class="custom_content">
                      <img src="{{ asset($item->og_image) }}" alt="{{ $item->title }}" class="video_section_img">
                      <h4 class="h_black">{{ $item->title }}</h4>
                      {{-- <p class="h_black" style="padding-top: 10px;">{{ $item->description }}</p> --}}
                  </div>   
                </a>
                @endforeach

            </div>
        </div>
       

    </div>

    