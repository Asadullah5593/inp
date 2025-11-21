<header>
    <style>
    .navigation {
        position: relative;
        z-index: 100;
    }
    .sub_nav {
        width: 35%;
        margin: 0 auto;
        display: flex;
        justify-content: center;
        gap: 20px;
        background-color: #f8f9fa;
        border-top: 1px solid #e5e5e5;
        padding: 2px 0;
        position: sticky;
        top: 0;
        z-index: 1;
        border-radius: 5px;
    }

    .sub_nav a {
        text-decoration: none;
        color: #333;
        font-weight: bold;
        padding: 5px 10px;
        transition: color 0.3s;
    }

    .sub_nav a:hover {
        color: #007bff;
    }

    </style>

    <div class="header_wraper">
        <!-- Header Top Bar -->
        @php($array = topHeader())
        @php($logo = logo() )
        {{-- @if($language->text_direction == "RTL")
            <div class="top_bar_bg">
        @else --}}
            <div class="top_bar_bg" style="background-image: linear-gradient(to right,{{$array['color1']}}, {{$array['color3']}},{{$array['color2']}});">
        {{-- @endif --}}
            <div class="main_container">
                <div class="top_bar">
                    <div class="top_bar_inner">
                        <div class="top_bar_block left_col">
                            @if($language->text_direction == "RTL")
                                <div class="menu_icon" style="float: right;">
                                    <a style="color:black;" href="#" data-pushbar-target="right"> <img src="{{asset('images/menu_icon.png')}}" alt="logo"></a>
                                </div>
                            @endif
                            @if($language->text_direction == "RTL")

                                <div class="top_content">
                                    <ul class="current_status">
                                        <li><img src="{{asset('images/cloud_icon_black.png')}}" alt=""> 
                                            <a style="color:black;" href="#!" class=" status_txt temp">{{ isset($currentUserInfo->temp) ? $currentUserInfo->temp : '-'}}<span class="super_text">c</span></a></li>
                                        <li class="separator" style="color:black;">|</li>
                                        <li><!--<img src="{{asset('images/current_location.png')}}" alt="">--> <span style="color:black;" class="status_txt">{{ isset($currentUserInfo->cityName) ? $currentUserInfo->cityName : '-'}}, {{ isset($currentUserInfo->countryName) ? $currentUserInfo->countryName : '-'}}</span></li>
                                        <li class="separator" style="color:black;">|</li>
                                        <li><!--<img src="{{asset('images/calender.png')}}" alt="">--> <span style="color:black;" class="status_txt">{{date('M, jS, y')}}</span></li>
                                    </ul>
                                </div>
                            @else
                                <div class="top_content">
                                    <ul class="current_status">
                                        <li><img src="{{asset('images/cloud_icon.png')}}" alt=""> <a href="javascript:void(0)" class=" status_txt temp">{{ isset($currentUserInfo->temp) ? $currentUserInfo->temp : '-'}}<span class="super_text">c</span></a></li>
                                        <li class="separator">|</li>
                                        <li><!--<img src="{{asset('images/current_location.png')}}" alt="">--> <span class="status_txt">{{ isset($currentUserInfo->cityName) ? $currentUserInfo->cityName : '-'}}, {{ isset($currentUserInfo->countryName) ? $currentUserInfo->countryName : '-'}}</span></li>
                                        <li class="separator">|</li>
                                        <li><!--<img src="{{asset('images/calender.png')}}" alt="">--> <span class="status_txt">{{date('M, jS, y')}}</span></li>
                                    </ul>
                                </div>
                            @endif
                            
                            {{-- <a href="{{route('about-us')}}" class="news_with_us"> <strong>Since 1996</strong></a>
                            <a href="{{route('about-us')}}" class="add_banner"> <strong>Since 1996</strong></a> --}}
                            {{-- @session(['currentUserInfo' => $currentUserInfo]); --}}

                            {{-- <div class="bottom_content">
                                <div>
                                    <a href="{{ route('currencyRates') }}" class="add_banner">Gold Rates</a>
                                    <a href="{{ route('goldRates') }}" class="news_with_us">Currency Rates</a>
                                </div>
                            </div> --}}
                        </div>
                        
                        <div class="logo_col">
                            <a href="{{ route('home') }}" class="main_logo">
                                @if($logo)
                                    @if($language->text_direction == "RTL")
                                        <img class="desk_logo" src="{{asset('images/2nd-1.png')}}" alt="inp_logo">
                                    @else
                                        <img class="desk_logo" src="{{asset('images/INP_header_logo.png')}}" alt="inp_logo">
                                        {{-- <img class="desk_logo" src="{{asset($logo->value)}}" alt=""> --}}
                                    @endif
                                @else
                                <img class="desk_logo" src="{{asset('images/INP-Logo-SVG.svg')}}" alt="">
                                @endif
                                @if($language->text_direction == "RTL")
                                    <img class="resp_logo" src="{{asset('images/2nd-1.png')}}" alt="">
                                @else
                                    <img class="resp_logo" src="{{asset('images/INP_header_logo.png')}}" alt="">
                                @endif

                            </a>

                            @if($language->text_direction == "LTR")
                            <ul class="sub_text">
                                <li><a href="{{route('site.category',['slug' => 'economy'])}}" class="logo_btm_txt">Economy</a></li>
                                <li><a href="{{route('site.category',['slug' => 'culture'])}}" class="logo_btm_txt">Culture</a></li>
                                <li><a href="{{route('site.category',['slug' => 'human-rights'])}}" class="logo_btm_txt">Human Rights</a></li>
                            </ul>
                            @else
                            <ul class="sub_text">
                                <li><a style="color: black;" href="{{route('site.category',['slug' => 'معیشت'])}}" class="logo_btm_txt">معیشت</a></li>
                                <li><a style="color: black;" href="{{route('site.category',['slug' => 'ثقافت'])}}" class="logo_btm_txt">ثقافت</a></li>
                                <li><a style="color: black;" href="{{route('site.category',['slug' => 'انسانی-حقوق'])}}" class="logo_btm_txt">انسانی حقوق</a></li>
                            </ul>
                            @endif
                        </div>

                        <div class=" top_bar_block right_col">
                            <div class="top_content">
                                <ul class="useful_links">
                                    {{--
                                    <li>
                                        <div class="sg-language">
                                            <select name="code" id="languges-changer">
                                                @foreach ($activeLang as $lang)
                                                    <option value="{{$lang->code}}" {{ LaravelLocalization::setLocale() == ""? ( settingHelper('default_language') == $lang->code? 'selected':'' ) : (LaravelLocalization::setLocale() == $lang->code ? 'selected':'') }}>{{ $lang->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </li>
                                    --}}
                                    @if($language->text_direction == "LTR")
                                    <li><a href="{{route('update-site-language',['lang'=>'ur'])}}"> اردو</a></li>
                                    @else
                                    <li><a style="color:black;" href="{{ route('update-site-language', ['lang' => 'en']) }}">English</a></li>
                                    @endif
                                    {{--
                                        <li><a href="{{route('contact-us')}}">{{__('contactus')}}</a></li>
                                    --}}
                                                                        
                                    @if($language->text_direction == "LTR")
                                        <li><a href="{{route('about-us')}}"> <strong>Since 1996</strong></a></li>
                                    @else
                                        <li><a style="color:black;" href="{{route('about-us')}}"> <strong>{{__('about_us')}}</strong></a></li>
                                    @endif
                                   
                                    {{--<li><a href="{{route('site.category', ['slug' => 'international'])}}" class="international"> <img src="{{asset('images/international_icon.png')}}" alt=""></a></li>
                                        --}}
                                    @if($language->text_direction == "LTR")
                                        {{-- <li><a href="{{route('site.category', ['slug' => 'pak-saudi-service'])}}" class="pk_sd"> <img src="{{asset('images/pak_saudi_icon.png')}}" alt=""></a></li> --}}
                                        <li><a href="{{route('site.category', ['slug' => 'pak-china'])}}" class="pa_ch"> <img src="{{asset('images/pak_china_logo.png')}}" alt=""></a></li>
                                        <li><a href="{{route('site.category', ['slug' => 'inp-wealthpk'])}}" class="pk_tk"> <img src="{{asset('images/pak_tick_icon.png')}}" alt=""></a></li>
                                    @else
                                        {{-- <li><a href="{{route('site.category', ['slug' => 'پاک-سعودی-سروس'])}}" class="pk_sd"> <img src="{{asset('images/pak_saudi_icon.png')}}" alt=""></a></li> --}}
                                        <li><a href="{{route('site.category', ['slug' => 'پاک-چین'])}}" class="pa_ch"> <img src="{{asset('images/pak_china_logo.png')}}" alt=""></a></li>
                                        <li><a href="{{route('site.category', ['slug' => 'آئی-این-پی-ویلتھ-پی-کے'])}}" class="pk_tk"> <img src="{{asset('images/pak_tick_icon.png')}}" alt=""></a></li>
                                    @endif
                                </ul>
                            </div>
                            @if($language->text_direction == "RTL")
                                <div class=" bottom_content" style="display: none;">
                                    <div class="headersearch">
                                        <a id="search_icon"><img src="{{asset('images/search_icon.png')}}" alt=""></a>
                                        <div class="search">
                                            <div class="search_inner">
                                                <input type="text" onKeyUp="searchWord(event,this)" id="search_word" placeholder="{{ __('search_here') }}..">
                                                {{--<a class="close_search"> <img src="{{asset('images/search_close.png')}}" alt=""></a>--}} 
                                                <a class="close_search"> <img src="{{asset('images/search_icon.png')}}" alt=""></a>
                                                <div class="search_suggestion">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class=" bottom_content">
                                    <div class="headersearch">
                                        <a id="search_icon"><img src="{{asset('images/search_icon.png')}}" alt=""></a>
                                        <div class="search">
                                            <div class="search_inner">
                                                <input type="text" onKeyUp="searchWord(event,this)" id="search_word" placeholder="{{ __('search_here') }}..">
                                                {{--<a class="close_search"> <img src="{{asset('images/search_close.png')}}" alt=""></a>--}} 
                                                <a class="close_search"> <img src="{{asset('images/search_icon.png')}}" alt=""></a>
                                                <div class="search_suggestion">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- nav -->
        <div class="nav_bg" style="display:flex">
            <div class="main_container">
                <nav>
                    @if($language->text_direction == "LTR")
                    <aside data-pushbar-id="right" data-pushbar-direction="left">
                        <div class="navigation">
                           <a href="{{ route('home') }}" class="nav_logo"><img src="" alt=""></a>
                           
                            <ul class="nav_bar">
                                @foreach($primaryMenu as $mainMenu)
                             
                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{menuUrl($mainMenu)}}" class="nav_item">{{$mainMenu->label}}
                                            </a>
                                            @if(!blank($mainMenu->children)) <span class="drop_icon" ></span>@endif
                                            <div class="mega_menu_continer">
                                                <ul class="mega_menu">
                                                    @foreach($mainMenu->children as $child)
                                                        <li><a href="{{menuUrl($child)}}">{{$child->label}}</a></li>
                                                    @endforeach
                                                   
                                                </ul>
                                            </div>
                                        </li>

                                @endforeach
                             
                                <div class="resp_nav other_categories">

                                    @if($language->text_direction == "LTR")
                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{route('site.category',['slug' => 'economy'])}}" class="nav_item">Economy</span></a>

                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{route('site.category',['slug' => 'culture'])}}" class="nav_item">Culture</span></a>

                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{route('site.category',['slug' => 'human-rights'])}}" class="nav_item">Human Rights</span></a>

                                    @else
                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{route('site.category',['slug' => 'معیشت'])}}" class="nav_item">معیشت</span></a>

                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{route('site.category',['slug' => 'ثقافت'])}}" class="nav_item">ثقافت</span></a>

                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{route('site.category',['slug' => 'انسانی حقوق'])}}" class="nav_item">انسانی حقوق</span></a>

                                    @endif
                                </div>
                            </ul>
                        </div>
                        
                    </aside>
                    @else
                    <aside data-pushbar-id="right" data-pushbar-direction="right">
                        <div class="navigation">
                           <!-- <a href="{{ route('home') }}" class="nav_logo"><img src="{{asset('images/INP_nav_icon.svg')}}" alt=""></a>-->
                           
                            <ul class="nav_bar">
                                @foreach($primaryMenu as $mainMenu)
                             
                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{menuUrl($mainMenu)}}" class="nav_item">{{$mainMenu->label}}
                                            </a>
                                            @if(!blank($mainMenu->children)) <span class="drop_icon"></span>@endif
                                            
                                            <div class="mega_menu_continer">
                                                <ul class="mega_menu">
                                                    @foreach($mainMenu->children as $child)
                                                        <li><a href="{{menuUrl($child)}}">{{$child->label}}</a></li>
                                                    @endforeach
                                                   
                                                </ul>

                                            </div>
                                        </li>

                                @endforeach
                             
                                <div class="resp_nav other_categories">

                                    @if($language->text_direction == "LTR")
                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{route('site.category',['slug' => 'economy'])}}" class="nav_item">Economy</span></a>

                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{route('site.category',['slug' => 'culture'])}}" class="nav_item">Culture</span></a>

                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{route('site.category',['slug' => 'human-rights'])}}" class="nav_item">Human Rights</span></a>

                                    @else
                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{route('site.category',['slug' => 'معیشت'])}}" class="nav_item">معیشت</span></a>

                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{route('site.category',['slug' => 'ثقافت'])}}" class="nav_item">ثقافت</span></a>

                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{route('site.category',['slug' => 'انسانی حقوق'])}}" class="nav_item">انسانی حقوق</span></a>

                                    @endif
                                </div>
                            </ul>
                        </div>
                        
                    </aside>
                    @endif
                </nav>
                
            </div>
        </div>
        <div class="sub_nav" style="background:#f1f1f1; text-align:center; position:sticky; top:0;">
            <a href="{{ route('goldRates') }}" class="sub_nav_item">Gold Rates</a>
            <a href="{{ route('currencyRates') }}" class="sub_nav_item">Currency Exchange</a>
            <a href="{{ route('prayerTimes') }}" class="sub_nav_item">Prayer Times</a>
            <a href="{{ route('sportsData') }}" class="sub_nav_item">Sports</a>

            {{-- <a href="{{ route('gold.rates') }}" class="sub_nav_item">Gold Rates</a>
            <a href="{{ route('currency.rates') }}" class="sub_nav_item">Currency Rates</a>
            <a href="{{ route('prayer.times') }}" class="sub_nav_item">Prayer Times</a> --}}
        </div>
    </div>
</header>
