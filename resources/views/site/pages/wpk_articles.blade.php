@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
<style>
    .custom_article{
     display: flex;
     flex-wrap: wrap
    }
 
    .custom_article_element{
     width:50%;
     padding:1vw;
 
    }
 
    @media (max-width: 768px) {
   .custom_article{
     flex-direction: column
   }
   .custom_article_element{
     width: 90%;
     margin: auto;
     
 }
 }
 
 </style>
@endsection
@section('content')
<div class="general" style="margin-top: 1rem">
    <div class="top_area">
        <h1 class="h_red" style="font-size: 1.5rem">{{ucwords($category->category_name)}}</h1>
    </div>
    @if(isset($category->video) || isset($category->original_image))
        @if(isset($category->video) && $category->is_video==1)
        <video class="embed-responsive-item embedded-video embedded-video-style" width="100%" loop="true" autoplay="autoplay" controls="false" muted>
            <source src="{{asset($category->video->original)}}"/>
        </video>
        @else
        <img class="top_img"  src="{{asset('images/20221110170155_galleryImage_big10.jpg')}}" alt=""> 
        @endif
    @endif
</div>
<div class="general" style="margin-top: 3rem">
    <div class="top_area">
        <h2 class="h_black_caps" style="font-size: 1.5rem">{{ucwords($category->category_name)}} <span class="h_red">/articles</span></h2>
        <button style="font-size: 11px !important;" class="top_btn">view page</button>
    </div>
    @if(@count($otherPosts) > 0)
    <div class="general_news">
        <div class="custom_article">
            @foreach($otherPosts as $rows)
            @if($rows->post->visibility == 1)
            <div class="custom_article_element">
                <div class="articles_inner_top">
                    @if(isset($rows->post->image))
                        <img class="articles_img" src="{{asset($rows->post->image->original_image)}}" alt="">
                    @else
                        <img class="articles_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    @endif
                </div>
                <div class="article_inner_bottom">

                    <div style="justify-content: space-evenly;" class="flex">
                        <div class="article_lower_left">
                            <h3 class="h_black">{{$rows->post->title}}</h3>
                        </div>
                        <div class="article_lower_right">
                            <a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="custom-btn btn-5"><span>{{ __('view_more') }}</span></a>
                        </div>
                    </div>


                    <div style="justify-content: space-between;" class="flex">
                        <div class="article_lower_left">
                            <h6 class="h_black">{{$rows->post->title}}</h6>
                        </div>
                        <div class="article_lower_right">
                            <p class="h_black">{{date('M d, y', strtotime($rows->post->created_at))}}</p>
                        </div>
                    </div>
                </div>
            </div>

            @endif
            @endforeach
        </div>

    </div>
    @endif
</div> 

@endsection

@section('script')


@endsection





