@extends('site.layouts.app')
@push('style')
    <link rel="stylesheet" href="{{ asset('css/stylefinal.css') }}">
@endpush
@section('content')
<div class="since_1996">
    <h3 class="h_black">
        <span style="text-transform: lowercase;" class="h_red">i</span>NDEPENDANT NEWS PAKISTAN
        <span class="h_red"> (INP)</span>
         1996
    </h3>

    <br>

    <p class="h_black">In the world where distances are diminishing at a fast pacethe challenge of information and communications has become intense. One has to be Quick, Accurate and Credible at same time within secons!</p>

    <br>

    <h3 class="h_red">establised in 1996 <span style="text-transform: lowercase;" class="h_black">i</span>ndependant news pakistan - <span  style="font-weight: bolder" class="h_black">Inp is doing it everyday, nonstop.</span> </h3>

    <br>

    <p class="h_black">In order to achieve news' milestones INP has set up an exclusive <span style="font-weight: bolder" class="h_red">pak-china desk</span> at its headquarters to focus on China in particular. Always wishing to serve the Chinese Embassy as their Media Partners and on the other hand INP works tirelessly to make sure of a comprehensive coverage on <span style="font-weight: bolder" class="h_red">one belt, one road (obor) initiative</span> and <span style="font-weight: bolder" class="h_red">china-pak economic corridor (cpec)</span> project</p>

    <br>

    <p class="h_black">At INP, we are committed to live up to the highest standards of journalism without compromising to any Political, Commercial or Ideological influence or discrimination.</p>

    <br>

    <h3 style="font-style: italic;" class="h_red">as part of our values we are beyond borders and boundaries</h3>

    <br>

    <h4 class="h_black">INDEPENDENT NEWS PAKISTAN (INP) IS A MAJOR PRIVATE SECTOR TREND-SETTING NEWS AGENCY IN THE COUNTRY</h4>

    <br>

    <img src="{{asset('images/aboutus_banner.jpg')}}" class="since_1996_img" alt="">

    {{-- <img src="testimg.jpg" alt="" class="since_1996_img"> --}}

    <br>

    <h3 style="margin-top: 1vw" class="h_red">in media and public sector inp rightly claimed itself as... number one news provider in the country</h3>

    <br>

    <img  src="{{asset('images/Logo1.png')}}"  alt="" style="width: 15%;margin-bottom: 1vw; margin-top:40px;">

    <br>

    <h3 class="h_red">china pakistan news service</h3>
    <p class="h_black">In our efforts to lay special focus on promoting China-Pakistan and news about China, the Independant News Pakistan (INP) 15 years back set up special Pak-China NewsDesk at its headquarters</p>

    <br>

    <p class="h_black">Through this desk, around 10 to 15 stories are released to Pakistani Urdu and English newspapers.</p>


    <br>

    <img src="{{asset('images/Logo-2.png')}}"  alt="" style="width: 15%; margin-top:40px;">

    {{-- <h3 class="h_red">xinhua news service</h3> --}}
    <p class="h_black">As a major Agency in the private sector of Pakistan, Independant News Pakistan (INP) has the privilege of having exclusive rights to promote Urdu and English news, pictures and videos of China State-run News Agency XINHUA, through Pakistani mediaNetwork. There are only four-five countries in the region which have such kind of pertnership between INP and XINHUA.</p>

    <br>

    <p class="h_black">For the last three years we are successfully running this service, enjoying the confidence of our partners.</p>

    <br>

    <img src="{{asset('images/Logo-3.png')}}"  alt="" style="width: 12%;margin-bottom: 1vw; margin-top:40px;">

    <br>

    <h3 class="h_red">economy articles writing</h3>

    <p class="h_black">The INP is proud of launching the WealthPK project with collaboration of our Chinese Partners I.e China Economic Net. We started it from the scratch in the middle of last year, laying foundation of its own furnished office in the Stock Exchange Tower.</p>

    <br>

    <p class="h_black">The INP_WealthPK is a unique project in its nature as it exclusively focuses on economic news, articles and videos, especially those relating pt the interest of Pakistan and China.</p>

    <br>

    <img src="{{asset('images/Logo-4.png')}}"  alt="" style="width: 12%;margin-bottom: 1vw; margin-top:40px;">


    <h3 class="h_red">adgroup advertising and public relations</h3>
    <p class="h_black">Established in 1996, the Adgrpup portfolio encompasses a rich experience of over 50 years in Advertising, Communications, and PR. We gather our strengths from creative thought processing, strategic marketing techniques, and team of talented individual.</p>
</div>

{{-- <div class="main_container">
    <div class="news_container">
        <h2 class="primary_title custom-title">{{ __('app_full_name')}} ({{ __('app_name') }}) - {{ __('since_1996') }}</h2>
        <div class="page_banner">
            <div class="banner_inner">
                <div class="image_block">
                    <img src="{{asset('images/aboutus_banner.jpg')}}" alt="">
                </div>

                
            </div>
        </div>
        <div class="aboutus_content">
            
            @if(isset($aboutUs->para1)) 
                <p class="text">{{$aboutUs->para1}}</p>
            @endif
        
            @if(isset($aboutUs->para2))
                <p class="text">{{$aboutUs->para2}}</p>
            @endif
            
            
            @if(isset($aboutUs->para3))
                <p class="text">{{$aboutUs->para3}}</p>
            @endif
        
           
        </div>

    </div>
</div> --}}

@endsection