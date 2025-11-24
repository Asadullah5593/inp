<header class=" saudi_header">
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
                                  <li><img src="{{asset('images/cloud_icon.png')}}" alt=""> <a href="#!" class=" status_txt temp">{{ isset($currentUserInfo->temp) ? $currentUserInfo->temp : '-'}}<span class="super_text">c</span></a></li>
									<li class="separator">|</li>
                                    <li><!--<img src="{{asset('images/current_location.png')}}" alt="">--> <span class="status_txt">{{ isset($currentUserInfo->cityName) ? $currentUserInfo->cityName : '-'}}, {{ isset($currentUserInfo->countryName) ? $currentUserInfo->countryName : '-'}}</span></li>
									<li class="separator">|</li>
                                    <li><!--<img src="{{asset('images/calender.png')}}" alt="">--> <span class="status_txt">{{date('M, jS, y')}}</span></li>
                                </ul>
                            </div>
                        </div>

                        <div class="logo_col">
                            @if($language->text_direction == "LTR")
                                <a href="{{ route('site.category',['slug' => 'pak-saudi-service']) }}" class="main_logo">
                                    <img class="desk_logo" src="{{asset('images/Pak_Saudi_logo.jpg')}}" alt="">
                                    <img class="resp_logo" src="{{asset('images/pak_saudi_resp_logo.svg')}}" alt="">
                                </a>
                            @else
                                <a href="{{ route('site.category',['slug' => 'پاک-سعودی-سروس']) }}" class="main_logo">
                                    <img class="desk_logo" src="{{asset('images/Pak_Saudi_logo.jpg')}}" alt="">
                                    <img class="resp_logo" src="{{asset('images/pak_saudi_resp_logo.svg')}}" alt="">
                                </a>
                            @endif
                        </div>

                        <div class=" top_bar_block right_col">
                            <div class="top_content">
                                <ul class="useful_links">
                                    @if($language->text_direction == "LTR")
                                        <li><a href="{{route('update-site-language',['lang'=>'ur'])}}"> اردو</a></li>
                                    @else
                                        <li><a href="{{route('update-site-language',['lang'=>'en'])}}"> English</a></li>
                                    @endif
                                    
                                    {{--
                                        <li><a href="{{route('contact-us')}}">{{__('contactus')}}</a></li>
                                    --}}
                                    
                                    @if($language->text_direction == "LTR")
                                        <li><a href="{{route('about-us')}}"> <strong>Since 1996</strong></a></li>
                                        {{-- <li><a href="{{route('site.category', ['slug' => 'international'])}}" class="international"> <img src="{{asset('images/international_icon_xinhua.png')}}" alt=""></a></li> 
                                    
                                        <li><a href="{{route('site.category', ['slug' => 'xinhua-pakistan-service'])}}" class="pk_sd"> <img height="20px" src="{{asset('images/pakchina_xinhua.png')}}" alt=""></a></li>
                                        
                                        @php($curr_category = Modules\Post\Entities\Category::where('slug', 'like', '%' . "xinhua" . '%')->first())
                                    
                                        <li><a href="{{route('site.sub-category', ['category'=> $curr_category->slug,'slug' => 'globalink'])}}" class="pa_ch"> <img src="{{asset('images/globalink_xinhua.jpg')}}" alt=""></a></li>
                                        <li><a href="{{route('site.sub-category', ['category'=> $curr_category->slug,'slug' => 'belt-road-initiative'])}}" class="pk_tk"> <img src="{{asset('images/belt_road_xinhua.png')}}" alt=""></a></li> --}}
                                    @else
                                        <li><a href="{{route('about-us')}}"> <strong>{{__('about_us')}}</strong></a></li>
                                        {{-- <li><a href="{{route('site.category', ['slug' => 'بین-اقوامی'])}}" class="international"> <img src="{{asset('images/international_icon_xinhua.png')}}" alt=""></a></li> 
                                        
                                        <li><a href="{{route('site.category', ['slug' => 'شِنہوا'])}}" class="pk_sd"> <img height="20px" src="{{asset('images/pakchina_xinhua.png')}}" alt=""></a></li>
                                        
                                        @php($curr_category = Modules\Post\Entities\Category::where('slug', 'like', '%' . "شِنہوا" . '%')->first())
                                    
                                        <li><a href="{{route('site.sub-category', ['category'=> $curr_category->slug,'slug' => 'گلوبل'])}}" class="pa_ch"> <img src="{{asset('images/globalink_xinhua.jpg')}}" alt=""></a></li>
                                        <li><a href="{{route('site.sub-category', ['category'=> $curr_category->slug,'slug' => 'بیلٹ-روڈ'])}}" class="pk_tk"> <img src="{{asset('images/belt_road_xinhua.png')}}" alt=""></a></li>
                                        --}}
                                    @endif
                                   
                                </ul>
                            </div>
                            <div class=" bottom_content">
                            <div class="headersearch">
                                <a id="search_icon"><img src="{{asset('images/search_icon_xinhua.png')}}" alt=""></a>
                                <div class="search">
                                    <div class="search_inner">
                                        <input type="text" onKeyUp="searchWord(event,this)" id="search_word" placeholder="{{ __('search_here') }}..">
                                        <a class="close_search"> <img src="{{asset('images/search_icon_xinhua.png')}}" alt=""></a>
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
                            <a href="{{route('home')}}" class="nav_logo"><img src="{{asset('images/INP_nav_icon.svg')}}" alt=""></a>
                            
                            <ul class="nav_bar">

                               
                                @foreach($primaryMenu as $mainMenu)

                                <li class="nav_list simple_dropdown" data-tab="nav-1"> <a href="{{menuUrl($mainMenu)}}" class="nav_item">{{$mainMenu->label}} @if(!blank($mainMenu->children))<span class="drop_icon"></span> @endif</a>
                                    <div class="mega_menu_continer">
                                        <ul class="mega_menu">
                                            @foreach($mainMenu->children as $child)
                                                <li><a href="{{menuUrl($child)}}">{{$child->label}}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </li>
                                @endforeach

                                {{--
                                @foreach($primaryMenu->where('label','=','Pak-saudi Service') as $mainMenu)
                                    @foreach($mainMenu->children as $child)
                                        <li class="nav_list"><a href="{{menuUrl($child)}}" class="nav_item">{{$child->label}}</a></li>
                                    @endforeach
                                @endforeach
                                --}}
                            </ul>
                        </div>
                    </aside>
                </nav>
            </div>
        </div>
    </div>
    
</header>