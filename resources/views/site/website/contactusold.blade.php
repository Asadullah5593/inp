@extends('site.layouts.app')

@section('content')
  
<div class="main_container">
<div class="contact_us_pg">
    <h2 class="primary_title"><span> {{settingHelper('application_name')}} - Contact US</span></h2>
    <div class="contact_us_banner">
        <div class="contact_us_inner">
            <div class="image_block">
                <img class="contact_pg_desk" src="{{asset('images/contact_us_banner.jpg')}}" alt="">
                <img class="contact_pg_resp" src="{{asset('images/contact_us_banner_resp.jpg')}}" alt="">
            </div>

            <div class="contact_us_banner_cnt">
                <div class="contact_us_banner_cnt_inner">
                    <div class="banner_logo">
                        <img src="{{asset('images/contact_us_banner_logo.png')}}" alt="">
                    </div>
                </div>
                
            </div>
            
        </div>
    </div>
    
    @if(@count($contactUs) > 0)
    <div class="contact_address">
        @foreach($contactUs as $rows)
        <div class="contact_address_block">
            <div class="left_col">
                <div class="title">{{$rows->title}}</div>
                <span class="sub_txt">@isset($rows->incharge){{$rows->sub_title}} @endif</span>
                <ul class="address_info">
                    <li>
                        <span>Incharge:</span> <span>@isset($rows->incharge){{$rows->incharge}} @endisset</span>
                    </li>
                    <li>
                        <span>PHONE: </span> <span>@isset($rows->contact){{$rows->contact}} @endif</span>
                    </li>
                    <li>
                        <span>WHATSAPP:</span> <span>@isset($rows->whatsapp){{$rows->whatsapp}}@endif</span>
                    </li>
                    <li>
                        <span>Address:</span> <span>@isset($rows->address){{$rows->address}}@endif</span>
                    </li>
                </ul>
            </div>
            <div class="right_col">
                <img src="{{asset($rows->image)}}" alt="">
            </div>
        </div>
        @endforeach

    </div>
    @else
        <center>NO RECORD</center>
    @endif
</div>

</div>
@endsection