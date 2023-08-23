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
 
    
 
    @media (max-width: 768px) {
   .custom_all{
     display: flex;
     flex-direction: column;
   } 
   .custom_podcast{
     width: 100%;
     margin: auto;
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
    
        

    </di> 
</div>


@endsection
