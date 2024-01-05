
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
{{-- {{ dd($albums) }} --}}

{{-- {{ dd($galleryVideos) }} --}}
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
                @foreach($sub_category as $item)
            
                {{-- <a href="{{ route('video.categories',$item->id) }}">
                    <div class="vid_element_responsive"> --}}
                    {{-- @if(!empty($item->video))
                    <a data-fancybox="video-gallery" href="{{asset($item->original)}}"  id="openPopUp" class="profile pop">
                    @else
                    < href="#popUp" data-title="{{$item->title}}" data-video-url="" id="openPopUp" class="profile pop">
                    @endif  --}}
                    {{-- <p>{{$item->title}}</p> --}}
                    {{-- @if(isset($item->original_image))
                    <img class="vidimg" alt="" src="{{asset($item->original_image)}}" /> --}}
                    <!--<img class="vidimg" alt="" class="customestyle" src="{{asset('images/video_playicon.png')}}"/>-->
                    {{-- @else
                        <img class="vidimg" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    @endif
                
                <h4 class="h_black">{{ $item->name }}</h4>
                <p class="h_black" style="padding-top: 10px;">{{ $item->name }}</p>
            
                </div>
            </a> --}}
            <a href="{{ route('site.video-category', ['category' => $item->category_id, 'slug' => $item->slug]) }}">
                <div class="custom_content">
                    <img src="{{ asset($item->original_image) }}" alt="{{ $item->sub_category_name }}" class="video_section_img hov height_adjustment">
                    <h2 style="font-size: larger" class="h_black">{{ $item->sub_category_name }}</h2>
                </div>
            </a>
                @endforeach

            </div>
        </div>
       

    </div>

    