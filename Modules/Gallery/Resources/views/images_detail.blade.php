@extends('site.layouts.app')
 <link rel="canonical" href="{{ $canonicalUrl }}">
@push('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
<style>
    .h_left{
    width: 50%
}
.h_right{
    width: 50%
}
   

.custom_all{
        display: grid;
     grid-template-columns: 1fr 1fr 1fr; 
     row-gap: 1vw;
     column-gap: 1vw;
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
 }

    
</style>
@endpush

@section('content')

<div class="">
      
    <div class="general">
        <div class="top_area">
            {{-- {{ dd($galleryImages) }} --}}
            <h2 style="font-weight: bolder" class="h_red">{{ $galleryImages->sub_category_name }}</h2>
        </div>
    </div>

    <div class="general post_shadow">
        <!--<div class="buttons_onpost">-->
        <!--    <button class="share_btn">-->
        <!--        share-->
        <!--    </button>-->

        <!--    <button class="download_btn">-->
        <!--        download free-->
        <!--    </button>-->

        <!--</div>-->

        <br>
        <br>
        <br>

        <div class="post">
            <div class="post_upper">
                <img class="post_img" src="{{asset($galleryImages->original_image)}}" alt="">

            </div>
            <div class="post_lower">
                                @if($language == "en")

                <div class="post_left">
                    <p style="font-weight: bolder" class="h_black">{{$galleryImages->title}}</p>
                </div>

                <!--<div class="post_right">-->
                <!--    <p style="font-weight: bolder" class="p_grey">-->
                <!--        singapore-->
                <!--    </p>-->
                <!--    <p style="font-weight: bolder" class="p_grey">-->
                <!--        published 6 hours ago-->
                <!--    </p>-->
                <!--</div>-->
                                @else


                <div>
                    <p style="font-weight: bolder; text-align:right" class="h_black">{{$galleryImages->title}}</p>
                </div>

                <!--<div class="post_left">-->
                <!--    <p style="font-weight: bolder" class="p_grey">-->
                <!--        singapore-->
                <!--    </p>-->
                <!--    <p style="font-weight: bolder" class="p_grey">-->
                <!--        published 6 hours ago-->
                <!--    </p>-->
                <!--</div>-->
                @endif


            </div>
        </div>

        <!--<div class="post">-->
        <!--    <div class="post_upper">-->
        <!--        <img class="post_img" src="{{asset($galleryImages->original_image)}}" alt="">-->

        <!--    </div>-->
        <!--                @if($language == "en")-->
        <!--    <div class="post_lower">-->
        <!--        <div class="post_left">-->
        <!--            <p style="font-weight: bolder" class="h_black">{{$galleryImages->title}}</p>-->
        <!--        </div>-->

        <!--    </div>-->
        <!--     @else-->
        <!--    <div class="post_lower">-->
        <!--        <div class="post_left">-->
        <!--            <p style="font-weight: bolder; text-align:right;" class="h_black">{{$galleryImages->title}}</p>-->
        <!--        </div>-->

        <!--    </div>-->
        <!--    @endif-->
        <!--</div>-->


        
    </div>

    <div class="general">
        <div class="top_area">
            <h2 style="font-weight: bolder;margin-top:2vw;" class="h_red">RELATED PHOTOS:</h2>
        </div>
    </div>

    <div class="general">
        
            <div class="custom_all">
                @foreach ($other_images as $item)
                <div class="custom_content">
                    <a href="{{ route('image.detail', $item->id) }}">
                        <img src="{{ asset($item->original_image) }}" class="video_section_img">
                    </a>
                   
                </div>   
                @endforeach
            </div>
    </div>


   
   

        
@endsection