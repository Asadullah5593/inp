@extends('site.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('css/article_styles_final.css') }}">
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous"> --}}

<style>
    

#popup {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: #f9f9f9;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    z-index: 9999;
}


.close {
    position: absolute;
    top: 10px;
    right: 10px;
    font-size: 18px;
    cursor: pointer;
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
    <div class="podcast_pg_row" style="display:flex;flex-wrap:wrap;">
        
        <div>
            <div class="podacts_pg_element">
                <img id="openButton" src="{{ asset('images/default-post-image.jpg') }}" alt="" class="podcast_pg_img">
                <h6 class="h_black">blind plea</h6>
                <h6 style="margin-bottom: 2vw" class="p_grey">lemonada media</h6>
            </div> 
    
            <div id="popup">
                <span class="close" onclick="closePopup()">&times;</span>
                <img id="openButton" src="{{ asset('images/default-post-image.jpg') }}" alt="" class="podcast_pg_img">
                <h6 style="text-align: center" class="h_black">blind plea</h6>
                <audio controls style="width:100%">
                    <source src="path/to/audio_file.mp3" type="audio/mpeg">
                    Your browser does not support the audio element.
                </audio>
            </div>
        </div>
        

    </div> 
</div>


@endsection
