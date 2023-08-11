@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous"> --}}
<style>
    .custom_all{
     display: flex;
     flex-wrap: wrap
    }
 
    .custom_content{
     width:30%;
     padding:1vw;
 
    }
 
    @media (max-width: 768px) {
   .custom_all{
     flex-direction: column
   }
   .custom_content{
     width: 90%;
     margin: auto;
     
 }
 }
 
 </style>

@endsection

@section('content')
<!-- inp-wealthpk articles section starts here.... -->
<div class="general">
    <div class="top_area">
        <h2 class="h_red">INP-WEALTHPK</h2>
    </div>
    {{-- <img class="top_img" src="testimg.jpg" alt=""> --}}
    <img class="top_img" src="{{ asset('images/20221110170155_galleryImage_big10.jpg') }}" alt=""> 
</div>

<div class="general">
    <div class="top_area">
        <h2 class="h_black_caps">inp-wealthpk <span class="h_red">/podcast</span></h2>
        {{-- <button class="top_btn">view page</button> --}}
    </div>
</div>

<div class="general">
    <div class="custom_all">
        
        
            {{-- <div class="podacts_pg_element"> --}}
                @foreach ($audios as $index => $item)
       
    
                    <div  style="width: 20% !important; padding:1vw; " class="podacts_pg_element custom_content">
                        <img data-toggle="modal" data-target="#myModal_{{ $item->id }}" src="{{ asset($item->banner) }}" alt="" class="openButton podcast_pg_img" style="height: 20vh">
                        <h6 class="h_black">{{ $item->title }}</h6>
                        {{-- <h6 style="margin-bottom: 2vw" class="p_grey">lemonada media</h6> --}}
                       
                          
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


@endsection
