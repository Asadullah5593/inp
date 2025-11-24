@extends('site.layouts.app')
@push('style')
    <link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
    <style>

@font-face {
  font-family: 'avenir'; 
  src: url('../fonts/AVENIRLTSTD-BLACK.otf') format('opentype');
}

body {
  font-family: 'avenir', 'AVENIRLTSTD-BLACK';
}

        .articles_grid{
            display: grid;
            grid-template-columns: 1fr 1fr; 
            row-gap: 1vw;
            column-gap: 1vw;
        }

        .grid_all{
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
    .articles_date{
        padding-top: 7px;
        font-size:11px;
        width: 11.5%;
        margin-right:29px;
    }
    .articles_button{
        float: right;
        margin-bottom:5px;
        margin-right:29px;
    }
    .titles{
        margin-left:18px;
        width:100%;
        font-size:19px;
    }
    .videos_date{
        padding-top: 7px;
        font-size:11px;
        width: 17.5%;
        margin-right:-3px;
        color: gray;
    }

.h_left{
    width: 50%
}
.h_right{
    width: 50%
}

    @media (max-width: 768px) {
   .all_mobile{
     display: flex;
     flex-direction: column;
   } 
   .mobile_element{
     width: 100%;
     margin: auto;
   }
   .article_mobile{
    margin-bottom: 2vw;
   }

    .vm_btn{
        display: none;
    }
    .video_section_img{
        height: 100% !important;
    }
    .view_secondary_cta{
        font-size: 13px;
        padding: 0px 8px;
        line-height: 20px; 
        font-weight: 400; 
        color: #000; 
        background-color:#d1d2d4; 
        text-transform: uppercase; 
        letter-spacing: .5px; 
        border:1px solid #a9a9a9; 
        display: inline-block; 
        padding-top:0px; 
        box-sizing: border-box; 
        transition: .3s ease-in-out;
    }

    .articles_date{
        padding-top: 7px;
        font-size:11px;
        width: 23.5%;
        margin-right:10px;
        color: #000;
    }
    .articles_button{
        float: right;
        margin-bottom:5px;
        margin-right:10px;
        font-size: 9px;
        padding: 0px 2px;
    }
    .primary_title{
        font-weight:bolder;
        font-size: 15px;
        width: 125%;
    }
    .titles{
        margin-left:8px;
        width:100%;
        font-size:14px;
    }
    .videos_date{
        padding-top: 7px;
        font-size:11px;
        width: 23.5%;
        margin-right:5px;
        color: gray;
    }

}

    
        
    </style>
@endpush
@section('content')
@include('site.partials.breaking_news')

{{-- <div class="general" >
    <div class="top_area">
        <h1 style="font-weight:bolder;font-size:x-large;" class="h_red" >{{ucwords($category->category_name)}}</h1>
    </div>
    @if(isset($category->video) || isset($category->original_image))
        @if(isset($category->video) && $category->is_video==1)
        <video class="embed-responsive-item embedded-video embedded-video-style" width="100%" loop="true" autoplay="autoplay" controls="false" muted>
            <source src="{{asset($category->video->original)}}"/>
        </video>
        @endif
    @endif
</div> --}}
<div class="general" >
    <div class="top_area">
        <div class="h_left" style="padding-bottom: 15px;">
            @if($language == "en")
        @php($slug = "articles")
    @else
        @php($slug = "مضامین" )
    @endif
    @if($language == "en")
        @php($cat = "inp-wealthpk")
    @else
        @php($cat = "آئی-این-پی-ویلتھ-پی-کے" )
    @endif
            <h2 class="primary_title h_black_caps">
                <a class="h_black_caps" href="{{ route('site.sub-category', ['category' => $cat, 'slug' => $slug]) }}">
                    {{ __(ucwords($category->category_name)) }}/
                    <span style="font-weight:bolder;" class="h_red">{{ __('Articles') }}</span>
                </a>
            </h2>
        </div>
        <div class="view_all_btn h_right">
            <a href="{{ route('site.sub-category', ['category' => $cat, 'slug' => $slug]) }}"> <button class="view_primary_cta top_btn">{{ __('view_page') }}</button> </a>
        </div>
    </div>


    {{-- articles starts here.... --}}

    @if(@count($otherPosts) > 0)
    <div >
        <div class="articles_grid all_mobile">
            @foreach($otherPosts as $rows)
            @if($rows->post->visibility == 1)
            <div style="border: 1px solid #dedede;" class="mobile_element article_mobile">
                <div class="articles_inner_top">
                    @if(isset($rows->post->image))
                    <a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}">
                        <img style="max-width: 100%" class="articles_img" src="{{asset($rows->post->image->custom_medium_image)}}" alt="">
                    </a>
                    @else
                        <img style="max-width: 100%" class="articles_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    @endif
                </div>



                <div class="article_inner_bottom">
                    <div>
                        <div style="display: flex; justify-content: space-between;" class="article_lower_left">
                            <h2 class="secondary_title titles"><a style="display: -webkit-box; -webkit-line-clamp:3;-webkit-box-orient:vertical; width:85%;" href="{{ route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}">{{$rows->post->title}}</a></h2>

                            {{-- <h2 style="margin-left:8px;" class="secondary_title"><a style="overflow: hidden; text-overflow:ellipsis; width:85%;">{{$rows->post->title}}</a></h2> --}}
                            <span class="date articles_date">{{date('M d, y', strtotime($rows->post->duration ? $rows->post->duration : $rows->post->created_at ))}}</span>
                        </div>
                        <div class="view_secondary_btn">
                            <a href="{{ route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="view_secondary_cta articles_button">{{ __('view_more') }}</a>
                        </div> 
                    </div>
                </div>



                {{-- <div style="padding: 1vw;"  class="article_inner_bottom"> --}}

                    {{-- <div style="justify-content: space-evenly;" class="flex">
                        <div class="article_lower_left">
                            <h1 style="font-size: large;font-weight: 600;" class="secondary_title h_black">{{$rows->post->title}}</h1>
                        </div>
                        <div class="article_lower_right">
                            <p style="padding-bottom: 10px; font-size: 14px;">{{date('M d, y', strtotime($rows->post->duration ? $rows->post->duration : $rows->post->created_at ))}}</p>
                            <a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="view_secondary_cta_custom"><span>{{ __('view_more') }}</span></a>

                        </div>
                    </div> --}}


                    {{-- <div style="justify-content: space-between;" class="flex">
                        <div class="article_lower_left">
                            <h6 class="p_grey">{{$rows->post->title}}</h6>
                        </div>
                        <div class="article_lower_right">
                            <p class="h_black">{{date('M d, y', strtotime($rows->post->created_at))}}</p>
                        </div>
                    </div>
                </div> --}}
            </div>

            @endif
            @endforeach
        </div>

    </div>
    @endif
</div> 

<!-- News Blocks -->

    <!-- section two vids start over here... -->
    <div class="general" >
        <div style="margin-top:2vw;" class="top_area">
                        @if($language == "en")
            @php($slug = "videos_wpk")
        @else
            @php($slug = "ویڈیوز" )
        @endif
        @if($language == "en")
            @php($cat = "inp-wealthpk")
        @else
            @php($cat = "آئی-این-پی-ویلتھ-پی-کے" )
        @endif
            <div class="h_left" style="padding-bottom: 15px;">
                <h2 class="primary_title h_black_caps"><a class="h_black_caps" href="{{ route('site.sub-category', ['category' => $cat, 'slug' => $slug]) }}">{{__(ucwords($category->category_name))}}/ <span style="font-weight:bolder;" class="h_red">{{ __('Videos') }}</span></a></h2>

            </div>
            <div class="h_right">
                <a href="{{ route('site.sub-category', ['category' => $cat, 'slug' => $slug]) }}"> <button class="view_primary_cta top_btn">{{ __('view_page') }}</button> </a>
            </div>
        
        </div>
        <div class="grid_all all_mobile">
                @foreach($galleryVideos as $item)
                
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
                <h2 class="h_black" style="font-weight: 600;">{{ $item->title }}</h2>
                <p style="padding-top: 10px;">{{ $item->description }}</p>
                </div> --}}

                <a href="{{ route('video.detail',[$item->video_id,"videos_wpk"]) }}">
                    {{-- {{ dd($item) }} --}}
                    <div class="custom_content">
                      <img src="{{ asset($item->og_image) }}" alt="{{ $item->title }}" class="video_section_img">
                      <!--<img alt="" class="customestyle" src="{{asset('images/video_playicon.png')}}"/>-->
                      <div style="display: flex;">
                        <h2 class="h_black titles">{{ $item->title }}</h2>
                        <span class="date videos_date">{{ date('M d, y', strtotime($item->created_at)) }}</span>
                    
                    </div>
                      {{-- <h4 class="h_black">{{ $item->title }}</h4> --}}
                      {{-- <p class="h_black">{{ $item->description }}</p> --}}
                  </div>   
                </a>                        
                
                @endforeach                
        </div>


    </div>

    <!-- section two vids ends over here.... -->

    <!-- section two photos start over here... -->
    <div class="general" >
        <div style="margin-top:2vw;" class="top_area">
            @if($language == "en")
            @php($slug = "photos_wpk")
        @else
            @php($slug = "تصاویر" )
        @endif
        @if($language == "en")
            @php($cat = "inp-wealthpk")
        @else
            @php($cat = "آئی-این-پی-ویلتھ-پی-کے" )
        @endif
            <div class="h_left" style="padding-bottom: 15px;">
                <h2 class="primary_title h_black_caps"><a class="h_black_caps" href="{{ route('site.sub-category', ['category' => $cat, 'slug' => $slug]) }}">{{__(ucwords($category->category_name))}}/ <span style="font-weight: bolder;" class="h_red">photos</span></a></h2>
            </div>
            <div class="h_right">
                <a href="{{ route('site.sub-category', ['category' => $cat, 'slug' => $slug]) }}"> <button class="view_primary_cta top_btn">{{ __('view_page') }}</button> </a>
            </div>
            
        </div>
        <div class="grid_all all_mobile">
            {{-- {{ dd($galleryImages) }} --}}
            @foreach ($galleryImages as $item)
            <div class="custom_content">
                <a href="{{ route('site.sub_category_name_photos_wpk', ['category' => $item->category_id, 'slug' => $item->slug]) }}">

                <!--<a href="{{ asset($item->original_image) }}" data-fancybox="gallery-images" data-caption="{{ $item->sub_category_name }}">-->
                    <img src="{{ asset($item->original_image) }}" alt="{{ $item->sub_category_name }}" class="video_section_img" style="height:14vw">
                </a>
                                @if($language == "en")
                <h2 class="h_black" style="font-weight: 600;"><a class="h_black" href="{{ route('site.sub_category_name_photos_wpk', ['category' => $item->category_id, 'slug' => $item->slug]) }}">{{ $item->sub_category_name }}</a></h2>
                            @else
                <h2 class="h_black" style="font-weight: 600;text-align:right;"><a class="h_black" href="{{ route('site.sub_category_name_photos_wpk', ['category' => $item->category_id, 'slug' => $item->slug]) }}">{{ $item->sub_category_name }}</a></h2>

                @endif
            </div>   
            @endforeach
        </div>

    </div>

    <!-- section two photos ends over here.... -->





    <!-- section podcast starts over here... -->
    <div  class="general" >
        <div class="podcast_section">
                        @if($language == "en")
                @php($slug = "podcast")
                @else
                    @php($slug = "پوڈ-کاسٹ" )
                @endif
                @if($language == "en")
                    @php($cat = "inp-wealthpk")
                @else
                    @php($cat = "آئی-این-پی-ویلتھ-پی-کے" )
                @endif
            <div style="margin-top:2vw;" class="top_area">
                <div class="h_left" style="padding-bottom: 15px;">
                    <h2 class="primary_title h_black_caps"><a class="h_black_caps" href="{{ route('site.sub-category', ['category' => $cat, 'slug' => $slug]) }}">{{__(ucwords($category->category_name))}}/ <span style="font-weight:bolder;" class="h_red">podcast</span></a></h2>

                </div>
                <div class="h_right">
                    <a  href="{{ route('site.sub-category', ['category' => $cat, 'slug' => $slug]) }}"> <button  class="view_primary_cta top_btn">{{ __('view_page') }}</button> </a>
                </div>
           
            </div>

            <div class="podcast_grid all_mobile" >
        
        
                {{-- <div class="podacts_pg_element"> --}}
                    @foreach ($audios as $index => $item)
           
        
                        {{-- <div class="mobile_element">
                            <img data-toggle="modal" data-target="#myModal_{{ $item->id }}" src="{{ asset($item->banner) }}" alt="" class="openButton podcast_pg_img" style="height: 20vh">
                            <h6 style="font-weight: bolder; font-size:x-small;" class="h_black">{{ $item->title }}</h6>
                            
                            <p style="font-size: xx-small; margin-top: 0%;" class="p_grey">
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Facere, maxime veniam. Reprehenderit labore illum recusandae!
                            </p>
                           
                              
                        </div>  --}}

                        <div class="podcast_element mobile_element">
                            <img data-toggle="modal" data-target="#myModal_{{ $item->id }}" src="{{ asset($item->banner) }}" alt="" class="openButton podcast_img">
                            <div class="podcast_element_inner">
                                <h6 
                                style="font-weight: 600; font-size:x-small; " class="h_black">{{ $item->title }}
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
                                    <h6 style="margin-bottom: 1vw" class="p_grey">Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto, sed.</h6>
                                    <h4 style="margin-bottom: 1vw"  class="h_black">22/12/2023</h4>
                                    <audio controls class="audio-player"[] style="width:100%">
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
    </div>


    {{-- Git commit --}}

    <!-- section podcast ends over here..... -->

<div class="main_container" style="margin-top: 20px">
    <!-- Wealth news block -->
    {{-- @if(@count($otherPosts) > 0)

    <div id="wealth-news" class="news_container">
        <div class="pagination">
                {!! $otherPosts->links('vendor.pagination.default') !!}
        </div>
    </div>
    
    @endif --}}
</div>
@endsection
@push('custom-scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function() {
    $('#articlePageBtn').click(function() {
    //   var category = 'your_category'; // Replace 'your_category' with the actual category value
    //   var slug = 'your_slug'; // Replace 'your_slug' with the actual slug value
    //   var url = "{{ route('site.sub-category', ['category' => ':category', 'slug' => ':slug']) }}";
    //   url = url.replace(':category', category).replace(':slug', slug);
    //   window.location.href = url;
    });
  });
</script>
@endpush