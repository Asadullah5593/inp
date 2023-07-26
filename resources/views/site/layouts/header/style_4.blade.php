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
                                    <li><img src="{{asset('images/cloud_icon.png')}}" alt=""> <a href="#!" class="status_txt temp">{{ isset($currentUserInfo->temp) ? $currentUserInfo->temp : '-'}}<span class="super_text">c</span></a></li>
                                    <li><!--<img src="{{asset('images/current_location.png')}}" alt="">--> <span class="status_txt">{{ isset($currentUserInfo->cityName) ? $currentUserInfo->cityName : '-'}}, {{ isset($currentUserInfo->countryName) ? $currentUserInfo->countryName : '-'}}</span></li>
                                    <li><!--<img src="{{asset('images/calender.png')}}" alt="">--> <span class="status_txt">{{date('l, jS, F y')}}</span></li>
                                </ul>
                            </div>
                            <div class="bottom_content">
                                <div>
                                    <a href="#" class="news_with_us">{{__('news_with_us')}}</a>
                                    <a href="#" class="add_banner">+{{__('add_banner')}}</a>
                                </div>
                            </div>
                        </div>

                        <div class="logo_col">
                            <a href="{{ route('home') }}" class="main_logo">
                                <img class="desk_logo" src="{{asset('images/INP-Logo-SVG.svg')}}" alt="">
                                <img class="resp_logo" src="{{asset('images/INP_resp_logo.svg')}}" alt="">
                            </a>
                            @if($language->text_direction == "LTR")
                            <ul class="sub_text">
                                <li><a href="{{route('site.category',['slug' => 'economy'])}}" class="logo_btm_txt">Economy</a></li>
                                <li><a href="{{route('site.category',['slug' => 'culture'])}}" class="logo_btm_txt">Culture</a></li>
                                <li><a href="{{route('site.category',['slug' => 'human-rights'])}}" class="logo_btm_txt">Human Rights</a></li>
                            </ul>
                            @else
                            <ul class="sub_text">
                                <li><a href="{{route('site.category',['slug' => 'معیشت'])}}" class="logo_btm_txt">معیشت</a></li>
                                <li><a href="{{route('site.category',['slug' => 'ثقافت'])}}" class="logo_btm_txt">ثقافت</a></li>
                                <li><a href="{{route('site.category',['slug' => 'انسانی-حقوق'])}}" class="logo_btm_txt">انسانی حقوق</a></li>
                            </ul>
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
                                    @else
                                        <li><a href="{{route('about-us')}}"> <strong>{{__('about_us')}}</strong></a></li>
                                    @endif

                                    @if($language->text_direction == "LTR")
                                 {{--   <li><a href="{{route('site.category', ['slug' => 'international'])}}" class="international"> <img src="{{asset('images/international_icon.png')}}" alt=""></a></li> --}}
                                        <li><a href="{{route('site.category', ['slug' => 'pak-saudi-service'])}}" class="pk_sd"> <img src="{{asset('images/pak_saudi_icon.png')}}" alt=""></a></li>
                                        <li><a href="{{route('site.category', ['slug' => 'xinhua-pakistan-service'])}}" class="pa_ch"> <img src="{{asset('images/pak_china_logo.png')}}" alt=""></a></li>
                                        <li><a href="{{route('site.category', ['slug' => 'inp-wealthpk'])}}" class="pk_tk"> <img src="{{asset('images/pak_tick_icon.png')}}" alt=""></a></li>
                                    @else
                                {{--    <li><a href="{{route('site.category', ['slug' => 'بین-اقوامی'])}}" class="international"> <img src="{{asset('images/international_icon.png')}}" alt=""></a></li>  --}}
                                        <li><a href="{{route('site.category', ['slug' => 'پاک-سعودی-سروس'])}}" class="pk_sd"> <img src="{{asset('images/pak_saudi_icon.png')}}" alt=""></a></li>
                                        <li><a href="{{route('site.category', ['slug' => 'شِنہوا-پاکستان-سروس'])}}" class="pa_ch"> <img src="{{asset('images/pak_china_logo.png')}}" alt=""></a></li>
                                        <li><a href="{{route('site.category', ['slug' => 'آئی-این-پی-دولت'])}}" class="pk_tk"> <img src="{{asset('images/pak_tick_icon.png')}}" alt=""></a></li>
                                    @endif
                                </ul>
                            </div>
                            <div class=" bottom_content">
                                <div class="headersearch">
                                <a id="search_icon"><img src="{{asset('images/search_icon.png')}}" alt=""></a>
                                <div class="search">
                                    <div class="search_inner">
                                        <input type="text" onKeyUp="searchWord(event,this)" id="search_word" placeholder="{{ __('search_here') }}..">
                                        <a class="close_search"> <img src="{{asset('images/search_icon.png')}}" alt=""></a>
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
                                @if($language->text_direction == "LTR")
                                    <li class="nav_list"><a href="{{route('home')}}" class="nav_item">Home</a></li>
                                @else
                                    @php($home = $primaryMenu->where('source','custom')->pluck('label'))
                                    @if(isset($home[0]))
                                        <li class="nav_list"><a href="{{route('home')}}" class="nav_item">{{$home[0]}}</a></li>
                                    @endif
                                @endif
                                
                                @foreach($subCategories as $child)
                                    <li class="nav_list"><a href="{{ url('sub-category/'.$child->category->slug.'/'.$child->slug)}}" class="nav_item">{{$child->sub_category_name}}</a></li>
                                @endforeach
                            </ul>

                            
                            {{--
                            <ul class="nav_bar">
                                <li class="nav_list"><a href="{{route('home')}}" class="nav_item">Home</a></li>
                                @php($url = currentUrl())
                                @php($category = explode("/",$url))
                                @php($category_name = $category[4])

                                @php($category_list = Modules\Post\Entities\Category::get())
                                
                                @foreach($category_list->where('label', 'like', '%' . $category_name . '%') as $mainMenu)
                                
                                    @foreach($mainMenu->children as $child)
                                        <li class="nav_list"><a href="{{menuUrl($child)}}" class="nav_item">{{$child->label}}</a></li>
                                    
                                    @endforeach
                                @endforeach
                            </ul>
                            --}}
                        </div>
                        
                    </aside>
                </nav>
                
            </div>
        </div>
    </div>
</header>
