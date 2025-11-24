@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
<style>

@font-face {
  font-family: 'avenir'; 
  src: url('../fonts/AVENIRLTSTD-BLACK.otf') format('opentype');
}

body {
  font-family: 'avenir', 'AVENIRLTSTD-BLACK' !important;
}
    .custom_article{
     display: grid;
     grid-template-columns: 1fr 1fr; 
     row-gap: 1vw;
     column-gap: 1vw;
     
    }
    .view_secondary_cta{
        /* font-size: 13px;
        padding: 0px 8px; */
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
        width: 11.5%;
        margin-right:29px;
    }
    .articles_button{
        float: right;
        margin-bottom:5px;
        margin-right:29px;
    }
 
    
    
 
    @media (max-width: 768px) {
   .custom_article{
     display: flex;
     flex-direction: column;
   }
    .custom_article_element{
     width: 100%;
     margin: auto;
     margin-bottom: 2vw;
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


    .vm_btn{display: none;}
 }
 
 </style>
@endsection
@section('content')
<div class="general" >
    <div class="top_area">
        <h1 class="h_red primary_title">{{ucwords($category->category_name)}}</h1>
    </div>
    @if(isset($category->video) || isset($category->original_image))
        @if(isset($category->video) && $category->is_video==1)
        <video class="embed-responsive-item embedded-video embedded-video-style" width="100%" loop="true" autoplay="autoplay" controls="false" muted>
            <source src="{{asset($category->video->original)}}"/>
        </video>
        {{-- @else
        <img class="top_img"  src="{{asset('images/20221110170155_galleryImage_big10.jpg')}}" alt="">  --}}
        @endif
    @endif
</div>
<div class="general" >
    <div class="top_area">
        <h2 style="font-weight:bolder;font-size: 20px;" class="h_black_caps" ><a class="h_black_caps" href="{{ route('site.category', ['slug' => 'inp-wealthpk']) }}">
            {{ __(ucwords($category->category_name)) }}/
            <span style="font-weight:bolder;" class="h_red">{{ __('Articles') }}</span>
            </a>
        </h2>
        <!--<h2 class="h_black_caps primary_title" >{{ucwords($category->category_name)}}/ <span  style="font-weight:bolder;" class="h_red">articles</span></h2>-->
        {{-- <button class="top_btn">view page</button> --}}
    </div>
    @if(@count($otherPosts) > 0)
    <div class="general_news">
        <div class="custom_article">
            @foreach($otherPosts as $rows)
            @if($rows->post->visibility == 1)
            <div style="border: 1px solid #dedede;" class="custom_article_element">
                <div class="articles_inner_top">
                    @if(isset($rows->post->image))
                     <a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}">
                        <img style="max-width: 100%;" class="articles_img" src="{{asset($rows->post->image->custom_medium_image)}}" alt="">
                    </a>
                    @else
                        <img style="max-width: 100%;" class="articles_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    @endif
                </div>


                <div class="article_inner_bottom">
                    <div>
                        <div style="display: flex; justify-content: space-between;" class="article_lower_left">
                            <h2 style="margin-left:18px; width:100%;" class="secondary_title"><a style="display: -webkit-box; -webkit-line-clamp:3;-webkit-box-orient:vertical; width:85%;">{{$rows->post->title}}</a></h2>
                            <span class="date articles_date">{{date('M d, y', strtotime($rows->post->duration ? $rows->post->duration : $rows->post->created_at ))}}</span>
                        </div>
                        <div class="view_secondary_btn">
                            <a href="{{ route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="view_secondary_cta articles_button">{{ __('view_more') }}</a>
                        </div> 
                    </div>
                </div>



                {{-- <div style="padding: 1vw;" class="article_inner_bottom">

                    <div style="justify-content: space-evenly;" class="flex">
                        <div class="article_lower_left">
                            <h1 style="font-size: large ;font-weight: 600;overflow: hidden;text-overflow: ellipsis;" class="h_black">{{$rows->post->title}}</h1> --}}
                            {{-- <h6 class="p_grey">{{$rows->post->title}}</h6> --}}

                        {{-- </div>
                        <div class="article_lower_right">
                            <p style="padding-bottom: 10px; font-size: 14px;">{{date('M d, y', strtotime($rows->post->created_at))}}</p>
                            <a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="view_secondary_cta_custom"><span>{{ __('view_more') }}</span></a>

                        </div>
                    </div> --}}


                    {{-- <div style="justify-content: space-between;" class="flex">
                        <div class="article_lower_left">
                            <h6 class="p_grey">{{$rows->post->title}}</h6>
                        </div> --}}
                        {{-- <div class="article_lower_right">
                            <p class="h_black">{{date('M d, y', strtotime($rows->post->created_at))}}</p>
                        </div> --}}
                    {{-- </div> --}}
                {{-- </div> --}}
            </div>

            @endif
            @endforeach
        </div>

    </div>
    <div class="pagination" style="margin-top: 25px">
        {!! $otherPosts->links('vendor.pagination.default') !!}
    </div>
    @endif
</div> 

@endsection

@section('script')


@endsection



