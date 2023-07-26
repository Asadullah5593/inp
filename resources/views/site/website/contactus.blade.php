@extends('site.layouts.app')

@section('content')
  
<div class="main_container">
    <div class="news_container contact_us_pg">
        <h2 class="primary_title custom-title">{{ __('app_full_name')}} ({{ __('app_name') }}) - {{ __('contactus') }}</h2>
        <div class="page_banner">
            <div class="banner_inner">
                <div class="image_block">
                    <img src="{{asset('images/contactus_banner.jpg')}}" alt="">
                </div>
            </div>
        </div>
        
        <div class="main_container news_container">
    
            <div class="block_two contact_us">

                <div class="inner_container">

                    <div class="tabset">
                        @if(@count($contactUs) > 0)
                            @foreach($contactUs as $key => $rows)    
                                
                                <!-- Tab -->
                                <input type="radio" name="tabset" id="tab{{$key}}" aria-controls="{{$rows->title}}">
                                <label for="tab{{$key}}">{{$rows->title}}</label>

                            @endforeach 
                        @endif
                                        
                        <div class="tab-panels">
                        @if(@count($contactUs) > 0)
                            @foreach($contactUs as $key => $rows)    
                            <section id="{{$rows->title}}" class="tab-panel">
                                <div class="static_three_col_top_section">
                                    <ul>
                                        <li>
                                            <span>{{$rows->title}}</span> Beueru/Station
                                        </li>
                                        <li>
                                        <span>Incharge</span> {{$rows->incharge}}
                                        </li>
                                        <li>
                                        <span>Whatsapp</span> {{$rows->whatsapp}}
                                        </li>	
                                    </ul>
                                </div>
                
                                <div class="static_three_col">
                                    <ul>
                                        <li>
                                            <div class="circle">
                                                <img src="{{asset('images/email_icon.png')}}" alt="">
                                            </div>
                                            <span>info@inp.net.pk <br>
                                            inp@dsl.net.pk</span>
                                        </li>
                                        <li>
                                            <div class="circle">
                                                <img src="{{asset('images/locator_icon.png')}}" alt="">
                                            </div>
                                            <span>{{ucwords($rows->address)}}</span>
                                        </li>
                                        <li>
                                            <div class="circle">
                                                <img src="{{asset('images/telephone_icon.png')}}" alt="">
                                            </div>
                                            <span>{{$rows->contact}}</span>
                                        </li>	
                                    </ul>
                                </div>
                            </section>
                            @endforeach 
                        @endif
                           
                        </div>
                    
                    </div>
                                            
                    <div class="contact_us_block">
                    
                   
                    <form method="POST" action="{{route('contactusform')}}" id="main_contact_form">
                        @csrf
                            @if(Session::has('success'))
                            <div class="alert alert-success">
                                <p style="color:green;padding:10px">{{ Session::get('success') }}</p> 
                            </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    @foreach ($errors->all() as $error)
                                        <p style="color:red;padding:10px">{{ $error }}</p>
                                    @endforeach
                                </div>
                            @endif


                        <div class="forms">
                            <div class="fields margin_btm">
                                <input name="name" placeholder="{{ __('name') }}" class="full_width">
                                <input name="email" placeholder="{{ __('email') }}" class="half_width">
                                <input name="contact" placeholder="{{ __('phone_no') }}" class="half_width">
                            </div>
                            
                            <div class="text_area margin_btm">	
                                <textarea name="message" placeholder="{{ __('please_describe_your_enquiry') }}"></textarea>
                            </div>
                            
                            @if(settingHelper('captcha_visibility') == 1 )
                                <div class="recaptcha margin_btm" >
                                    {!! NoCaptcha::renderJs() !!}
                                    {!! NoCaptcha::display() !!}
                                </div>
                            @endif

                            
                            <div class="submit ">
                                <button>{{ __('submit') }}</button>
                            </div>
                            
                        </div>
                    </form>

                        @php($address = "2ND FLOOR, KASHMIR COMMERCIAL COMPLEX, FAZAL E HAQ ROAD, BLUE AREA")
                        <div class="map ">
                        <iframe src="https://maps.google.com/maps?q={{$address}}&t=&z=13&ie=UTF8&iwloc=&output=embed" ></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
            
    </div>

</div>
@endsection