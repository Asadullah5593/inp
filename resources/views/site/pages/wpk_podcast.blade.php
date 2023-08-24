@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">

<style>

@font-face {
  font-family: 'avenir-custom-font'; 
  src: url('../fonts/AVENIRLTSTD-BLACK.otf') format('opentype');
}

body {
  font-family: 'avenir-custom-font', 'AVENIRLTSTD-BLACK' !important;
}
    .custom_all{
     display: grid;
     grid-template-columns: 1fr 1fr 1fr 1fr; 
     row-gap: 1vw;
     column-gap: 1vw;
     
    }
    .articles_grid{
            display: grid;
            grid-template-columns: 1fr 1fr; 
            row-gap: 1vw;
            column-gap: 1vw;
        }

    .h_left{
        width: 50%
    }
    .h_right{
        width: 50%
    }
 
    
 
    @media (max-width: 768px) {
   .custom_all{
     display: flex;
     flex-direction: column;
   } 
   .custom_podcast{
     width: 100%;
     margin: auto;
 }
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
}
 
 
 </style>

@endsection

@section('content')
<!-- inp-wealthpk articles section starts here.... -->
<div class="general">
    <div class="top_area">
        <h2 style="font-weight:800%;font-size:xx-large;" class="h_red">INP-WEALTHPK</h2>
    </div>
    {{-- <img class="top_img" src="testimg.jpg" alt=""> --}}
    <img class="top_img" src="{{ asset('images/20221110170155_galleryImage_big10.jpg') }}" alt=""> 
</div>

<div class="general">
    <div style="margin-bottom: 2vw; margin-top:2vw;" class="top_area">
        <h2 style="font-weight:800%;font-size:xx-large;" class="h_black_caps">inp-wealthpk/ <span style="font-weight:bolder;" class="h_red">podcast</span></h2>
        {{-- <button class="top_btn">view page</button> --}}
    </div>
</div>

<div class="general">
    <div class="custom_all">
        
                @foreach ($audios as $index => $item)
       
    
                    <div class="podacts_pg_element">
                        <img data-toggle="modal" data-target="#myModal_{{ $item->id }}" src="{{ asset($item->banner) }}" alt="" class="openButton podcast_pg_img" style="height: 20vh">
                        <h6 class="h_black">{{ $item->title }}</h6>
                        <h6 style="margin-bottom: 2vw" class="p_grey">Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto, sed.</h6>
                       
                          
                    </div> 


                    {{-- <div class="podcast_element custom_podcast">
                        <img data-toggle="modal" data-target="#myModal_{{ $item->id }}" src="{{ asset($item->banner) }}" alt="" class="openButton podcast_img">
                        <div class="podcast_element_inner">
                            <h6 
                            style="font-weight: bolder; font-size:x-small;" class="h_black">{{ $item->title }}
                            </h6>
                            <p style="font-size: xx-small; margin-top: 0%;" class="p_grey">
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Facere, maxime veniam. Reprehenderit labore illum recusandae!
                            </p>
                        </div>
                    </div> --}}
            
                   
        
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
                                <audio controls style="width:100%">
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

<<<<<<< HEAD
<div class="general">
  <div style="margin-bottom: 2vw; margin-top:2vw;" class="top_area">
      <h2 style="font-weight:800%;font-size:xx-large;" class="h_black_caps">Related <span style="font-weight:bolder;" class="h_red">Articles</span></h2>
      {{-- <button class="top_btn">view page</button> --}}
  </div>
</div>
<div class="general">
  <div>
    <div class="articles_grid all_mobile">
      @foreach($otherPosts as $rows)
      @if($rows->post->visibility == 1)
      <div style="border: 1px solid #dedede;" class="mobile_element article_mobile">
          <div class="articles_inner_top">
              @if(isset($rows->post->image))
                  <img style="max-width: 100%" class="articles_img" src="{{asset($rows->post->image->original_image)}}" alt="">
              @else
                  <img style="max-width: 100%" class="articles_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
              @endif
          </div>
          <div style="padding: 1vw;"  class="article_inner_bottom">
  
              <div style="justify-content: space-evenly;" class="flex">
                  <div class="article_lower_left">
                      <h1 style="font-size: large" class="h_black">{{$rows->post->title}}</h1>
                  </div>
                  <div class="article_lower_right">
                      <a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="vm_btn"><span>{{ __('view_more') }}</span></a>
                  </div>
              </div>
  
  
              <div style="justify-content: space-between;" class="flex">
                  <div class="article_lower_left">
                      <h6 class="p_grey">{{$rows->post->title}}</h6>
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
=======
<div class="general" >
  <div class="top_area">
     
      {{-- <button class="top_btn" id="articlePageBtn">view page</button> --}}
     
      <div class="h_left">

          <h2 style="font-weight:bolder;font-size:xx-large;" class="h_red" >RELATED ARTICLES</h2>
      </div>

      <div class="h_right">
          <a href="{{ route('site.sub-category', ['category' => 'inp-wealthpk', 'slug' => 'articles']) }}"> <button   class="top_btn">view page</button> </a>


      </div>

  </div>

  <div class="general">

    @if(@count($otherPosts) > 0)
    <div class="general_news">
        <div class="custom_article">
            @foreach($otherPosts as $rows)
            @if($rows->post->visibility == 1)
            <div style="border: 1px solid #dedede;" class="custom_article_element">
                <div class="articles_inner_top">
                    @if(isset($rows->post->image))
                        <img style="max-width: 100%;" class="articles_img" src="{{asset($rows->post->image->original_image)}}" alt="">
                    @else
                        <img style="max-width: 100%;" class="articles_img" src="{{asset('images/default-post-image.jpg')}}" alt="">
                    @endif
                </div>
                <div style="padding: 1vw;" class="article_inner_bottom">

                    <div style="justify-content: space-evenly;" class="flex">
                        <div class="article_lower_left">
                            <h1 style="font-size: large" class="h_black">{{$rows->post->title}}</h1>
                        </div>
                        <div class="article_lower_right">
                            <a href="{{route('article.details',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="vm_btn"><span>{{ __('view_more') }}</span></a>
                        </div>
                    </div>


                    <div style="justify-content: space-between;" class="flex">
                        <div class="article_lower_left">
                            <h6 class="p_grey">{{$rows->post->title}}</h6>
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

  



  </div>


>>>>>>> c198395aaec5a0828fc31a409ad3fad8a12174bd

  </div>

</div>
@endsection
