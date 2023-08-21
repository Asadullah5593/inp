<header>
    <div class="header_wraper">
        <!-- Header Top Bar -->
        <div class="top_bar_bg">
            <div class="main_container">
                <div class="top_bar">
                    <div class="top_bar_inner">
                        <div class="top_bar_block left_col">
                            <div class="menu_icon">
                                <a href="#" data-pushbar-target="right"> <img src="{{asset('images/menu_icon.png')}}" alt=""></a>
                                
                            </div>
                            <div class="top_content">
                                <ul class="current_status">
                                    
                                    <li><img src="{{asset('images/cloud_icon.png')}}" alt=""> <a href="#!" class=" status_txt temp">{{$currentUserInfo->temp}}<span class="super_text">c</span></a></li>
                                    <li><img src="{{asset('images/current_location.png')}}" alt=""> <span class="status_txt">{{$currentUserInfo->cityName}}, {{$currentUserInfo->countryName}}</span></li>
                                    <li><img src="{{asset('images/calender.png')}}" alt=""> <span class="status_txt">{{date('l, F Y')}}</span></li>
                                </ul>
                            </div>
                            <div class="bottom_content">
                                <div>
                                    <a href="#" class="news_with_us">News with us</a>
                                    <a href="#" class="add_banner">+Add Banner</a>
                                </div>
                            </div>
                        </div>

                        <div class="logo_col">
                            <a href="{{ route('home') }}" class="main_logo">
                                <img class="desk_logo" src="{{asset('images/INP-Logo-SVG.svg')}}" alt="">
                                <img class="resp_logo" src="{{asset('images/INP_resp_logo.png')}}" alt="">
                            </a>
                            <ul class="sub_text">
                                <li><a href="{{route('site.category',['slug' => 'economy'])}}" class="logo_btm_txt">Economy</a></li>
                                <li><a href="{{route('site.category',['slug' => 'culture'])}}" class="logo_btm_txt">Culture</a></li>
                                <li><a href="{{route('site.category',['slug' => 'human-rights'])}}" class="logo_btm_txt">Human Rights</a></li>
                            </ul>
                        </div>

                        <div class=" top_bar_block right_col">
                            <div class="top_content">
                                <ul class="useful_links">
                                    <li> 
                                        <select name="code" id="languges-changer">
                                        @foreach ($activeLang as $lang)
                                            <option value="{{$lang->code}}" {{ LaravelLocalization::setLocale() == ""? ( settingHelper('default_language') == $lang->code? 'selected':'' ) : (LaravelLocalization::setLocale() == $lang->code ? 'selected':'') }}>{{ $lang->name }}</option>
                                        @endforeach
                                        </select>
                                    </li>
                                    <li><a href="{{route('contact-us')}}">{{__('contact_us')}}</a></li>
                                    <li><a href="{{route('about-us')}}"> <strong>Since 1996</strong></a></li>
                                    
                                    <li><a href="{{route('site.category', ['slug' => 'international'])}}" class="international"> <img src="{{asset('images/international_icon.png')}}" alt=""></a></li>

                                    <li><a href="{{route('site.category', ['slug' => 'pak-saudi-service'])}}" class="pk_sd"> <img src="{{asset('images/pak_saudi_icon.png')}}" alt=""></a></li>
                                    <li><a href="{{route('site.category', ['slug' => 'xinhua-pakistan-service'])}}" class="pa_ch"> <img src="{{asset('images/pak_china_logo.png')}}" alt=""></a></li>
                                    <li><a href="{{route('site.category', ['slug' => 'inp-wealthpk'])}}" class="pk_tk"> <img src="{{asset('images/pak_tick_icon.png')}}" alt=""></a></li>
                                </ul>
                            </div>
                            
                            <div class=" bottom_content">
                                <div class="headersearch">
                                    <a id="search_icon"><img src="images/search_icon.png" alt=""></a>
                                    <div class="search">
                                        <div class="search_inner">
                                            <input type="text" onKeyUp="searchWord(event,this)" id="search_word" placeholder="Search here..">
                                            <a class="close_search"> <img src="images/search_close.png" alt=""></a>
                                            <div class="search_suggestion">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- nav -->
        <div class="nav_bg">
            <div class="main_container">
                <nav>
                    <aside data-pushbar-id="right" data-pushbar-direction="right">
                        <div class="navigation">
                            <a href="{{ route('home') }}" class="nav_logo"><img src="{{asset('images/INP_nav_icon.svg')}}" alt=""></a>
                            <ul class="nav_bar">
                                
                                @foreach($primaryMenu as $mainMenu)
                                    {{--
                                    @if($mainMenu->is_mega_menu == 'no')
                                    --}} 

                                        <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{menuUrl($mainMenu)}}" class="nav_item">{{$mainMenu->label}} @if(!blank($mainMenu->children))<span class="drop_icon"></span> @endif</a>

                                            <div class="mega_menu_continer">
                                                <ul class="mega_menu">
                                                    @foreach($mainMenu->children as $child)
                                                        <li><a href="{{menuUrl($child)}}">{{$child->label}}</a></li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </li>

                                    {{--
                                    @endif

                                    @if($mainMenu->is_mega_menu == 'tab')
                                   
                                        <li class="nav_list" data-tab="nav-1"><a href="{{menuUrl($mainMenu)}}" class="nav_item">{{$mainMenu->label}} @if(!blank($mainMenu->children))<span class="drop_icon"></span> @endif</a></li>
                                            <div class="mega_menu_continer">
                                                <ul class="mega_menu">
                                                    @foreach($mainMenu->children as $child)
                                                        <li><a href="{{menuUrl($child)}}">{{$child->label}}</a></li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                    @endif

                                    @if($mainMenu->is_mega_menu == 'category')
                                        <li class="nav_list simple_dropdown" data-tab="nav-1"><a href="{{menuUrl($mainMenu)}}" class="nav_item">{{$mainMenu->label}} @if(!blank($mainMenu->children))<span class="drop_icon"></span> @endif</a>
                                            <div class="mega_menu_continer">
                                                <ul class="mega_menu">
                                                    @foreach($mainMenu->children as $child)
                                                        <li><a href="{{menuUrl($child)}}">{{$child->label}} </a></li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </li>

                                    @endif
                               
                                    --}}
                                @endforeach
                             
                            </ul>
                        </div>
                        
                    </aside>
                </nav>
                
            </div>
        </div>
    </div>
</header>
