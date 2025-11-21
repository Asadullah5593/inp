
<footer>
    <div class="footer_bg">
        <div class="main_container">
            <div class="footer_container">
                <div class="footer_inner">

                    <div class="footer_blocks footer_col1">
                        {{-- @if($language->text_direction == "RTL")

                        <div class="footer_logo">
                            <a href="{{ route('home') }}">
                                <img src="{{asset('images/2nd-1.png')}}" alt="">
								<img class="resp_foot_logo" src="{{asset('images/Logo_fo.png')}}" alt="">

                            </a>
                        </div>
                        @else --}}
                        <div class="footer_logo">
                            <a href="{{ route('home') }}">
                                <img src="{{asset('images/inp_black_v1.png')}}" alt="">
								<img class="resp_foot_logo" src="{{asset('images/Logo_fo.png')}}" alt="">

                            </a>
                        </div>
                        {{-- @endif --}}
                        
                        <ul class="footer_links social_icons">
							<li>
                                <a href="https://pk.linkedin.com/company/independent-news-pakistan-inp" target="_blank">
                                    <img class="icon" src="{{asset('images/updated_Linkedin_v1.png')}}" alt=""> 
                                   
                                </a>
                            </li>
                            <li>
                                <a href="{{SettingHelper('facebook_url')}}" target="_blank">
                                    <img class="icon" src="{{asset('images/updated_Facebook_v1.png')}}" alt=""> 
                                   
                                </a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/inpakistan_/" target="_blank">
                                    <img class="icon" src="{{asset('images/updated_Instagram_v1.png')}}" alt=""> 
                                    
                                </a>
                            </li>
                            <li>
                                <a href="{{SettingHelper('twitter_url')}}" target="_blank">
                                    <img class="icon" src="{{asset('images/updated_Twitter_v1.png')}}" alt=""> 
                                    
                                </a>
                            </li>
                            <li>
                                <a href="{{SettingHelper('youtube_url')}}" target="_blank">
                                    <img class="icon" src="{{asset('images/updated_Tiktok_v1.png')}}" alt=""> 
                                    
                                </a>
                            </li>
                            {{--
                                <li>
                                    <a href="{{route('rss.feeds')}}">
                                        <img class="icon" src="{{asset('images/tiktok_footer_1.png')}}" alt=""> 
                                        
                                    </a>
                                </li>
                            --}}
                            <li>
                                <a href="{{SettingHelper('youtube_url')}}" target="_blank">
                                    <img class="icon" src="{{asset('images/updated_Youtube_v1.png')}}" alt=""> 
                                    
                                </a>
                            </li>
                        </ul>
                    </div>
					<div class="footer_tabs">
						<ul>
							<li data-tab="1" class="foot_tab_link"><img src="{{asset('images/drop_icon_foot_v1.png')}}" alt=""><img src="{{asset('images/drop_icon_foot_Up_v1.png')}}" alt="">{{ __('home') }} </li>
							<li data-tab="2" class="foot_tab_link"><img src="{{asset('images/drop_icon_foot_v1.png')}}" alt=""><img src="{{asset('images/drop_icon_foot_Up_v1.png')}}" alt="">{{ __('news')}}</li>
							<li data-tab="3" class="foot_tab_link"><img src="{{asset('images/drop_icon_foot_v1.png')}}" alt=""><img src="{{asset('images/drop_icon_foot_Up_v1.png')}}" alt="">{{__('about_inp')}}</li>
						</ul>
					</div>
                    <div class="footer_blocks footer_col2">
						<!--<div id="foot_lnk_1" class="footer_links other_category_links">
                            <h2 class="footer_title">{{ __('other_categories') }} </h2>
                            <ul class="footer_list">

                                @if($language->text_direction == "LTR")
                                    @php($categoriesLists = ["economy","culture","human-rights"])
                                @else
                                    @php($categoriesLists = ["معیشت","ثقافت","انسانی-حقوق"])
                                @endif

                                @foreach($categories->whereIn('slug',$categoriesLists) as $rows)
                                    <li><a href="{{route('site.category', ['slug' => $rows->slug])}}">{{$rows->category_name}}</a></li>
                                @endforeach
                                
                            </ul>
                        </div>  -->
                        <div id="foot_lnk_1" class="footer_links category_links">
                            <h2 class="footer_title">{{ __('news_categories') }} </h2>
                            <ul class="footer_list">
                                

                       @if($language->text_direction == "LTR")
                        @php($categoriesLists = ["xinhua-pakistan-service","videos","photos","economy","culture","human-rights"])
                       @else
                        @php($categoriesLists = ["ویڈیوز","تصاویر","شِنہوا-پاکستان-سروس","معیشت","ثقافت","انسانی-حقوق"])
                       @endif
						@if($language->text_direction == "LTR")
                        @php($categoryLists = ["economy","culture","human-rights"])
                       @else
                        @php($categoryLists = ["معیشت","ثقافت","انسانی-حقوق"])
                       @endif
								
								

                                {{-- @foreach($categories->whereNotIn('slug', $categoriesLists) as $rows) --}}
                                @foreach($categories->whereNotIn('slug', array_merge($categoriesLists, ['pak-saudi-service','پاک-سعودی-سروس'])) as $rows)
                                @if($rows->slug == 'pak-saudi-service' || $rows->slug == 'پاک-سعودی-سروس')
                                    <li><a href="{{route('site.category', ['slug' => $rows->slug])}}">{{$rows->category_name}}</a></li>
                                @elseif($rows->slug == 'inp-wealthpk')
                                @else
                                    <li><a href="{{route('site.category', ['slug' => $rows->slug])}}"><span class="foot_color_">i</span>{{$rows->category_name}}</a></li>
                                @endif
                                @endforeach
                                <li><a href="{{route('site.category', ['slug' => $wpk->slug])}}" ><span class="foot_color_">i</span>{{$wpk->category_name}}</a></li>
                                {{-- {{ dd($wpksubCategories) }} --}}
                                @php($podcasts = ["podcast","پوڈ-کاسٹ"])
								@foreach($wpksubCategories->whereNotIn('slug', $podcasts) as $row)
								<li><a href="{{route('site.sub-category', ['category' => $wpk->slug,'slug'=> $row->slug])}}" >{{$row->sub_category_name}}</a></li>
								@endforeach
								@foreach($categories->whereIn('slug',$categoryLists) as $rows)
								<li><a href="{{route('site.category', ['slug' => $rows->slug])}}"><span class="foot_color_">i</span>{{$rows->category_name}}</a></li>
								@endforeach
                            </ul>
                        </div> 
						<!--<div id="foot_lnk_2" class="footer_links other_category_links chan_link_foot">-->
      <!--                      <h2 class="footer_title">{{ __('other_categories') }} </h2>-->
      <!--                      <ul class="footer_list">-->
      <!--                          <li><a href="{{route('site.category', ['slug' => $xhinu->slug])}}" >{{$xhinu->category_name}}</a></li>-->
						<!--		@foreach($xhinusubCategories as $row)-->
						<!--		<li><a href="{{route('site.sub-category', ['category' => $xhinu->slug,'slug'=> $row->slug])}}" >{{$row->sub_category_name}}</a></li>-->
						<!--		@endforeach-->
                                
      <!--                      </ul>-->
      <!--                  </div>  -->

                        <div id="foot_lnk_3" class="footer_links footer_about">
                            <h2 class="footer_title">{{ __('about_inp') }} </h2>
                            <ul class="footer_list">
								<li><a href="{{route('about-us')}}" class="foot_color">News with us</a></li>
								<li><a href="{{route('about-us')}}" class="foot_color">Advertise with us</a></li>
                                @if($language->text_direction == "LTR")
                                    <li><a href="{{route('about-us')}}">Since 1996</a></li>
                                @else
                                    <li><a href="{{route('about-us')}}"> <strong>{{__('about_us')}}</strong></a></li>
                                @endif
 								<li><a href="{{route('rss.feeds')}}">{{__('news_feed')}}</a></li>
								<li><a target="_blank" href="{{route('termsconditions')}}">{{__('privacy_policy')}}</a></li>
								<li><a href="{{route('termsconditions')}}">{{__('terms&condition')}}</a></li>
                                 <li><a href="{{route('contact-us')}}">{{__('contactus')}}</a></li>
                                
                              <!--  @if($language->text_direction == "LTR")
                                    @php($categoriesLists = ["videos","photos"])
                                @else
                                    @php($categoriesLists = ["ویڈیوز","تصاویر"])
                                @endif
                                @foreach($categories->whereIn('slug',$categoriesLists) as $rows)
                                    <li><a href="{{route('site.category', ['slug' => $rows->slug])}}">{{$rows->category_name}}</a></li>
                                @endforeach
                                <li><a href="{{route('rss.feeds')}}">{{__('news_feed')}}</a></li> -->

                            </ul>
                        </div>  
						<div class="footer_blocks resp_social_foot">
							<ul class="footer_links social_icons">
							<li>
                                <a href="https://pk.linkedin.com/company/independent-news-pakistan-inp" target="_blank">
                                    <img class="icon" src="{{asset('images/updated_Linkedin_v1.png')}}" alt=""> 
                                   
                                </a>
                            </li>
                            <li>
                                <a href="{{SettingHelper('facebook_url')}}" target="_blank">
                                    <img class="icon" src="{{asset('images/updated_Facebook_v1.png')}}" alt=""> 
                                   
                                </a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/inpakistan_/" target="_blank">
                                    <img class="icon" src="{{asset('images/updated_Instagram_v1.png')}}" alt=""> 
                                    
                                </a>
                            </li>
                            <li>
                                <a href="{{SettingHelper('twitter_url')}}" target="_blank">
                                    <img class="icon" src="{{asset('images/updated_Twitter_v1.png')}}" alt=""> 
                                    
                                </a>
                            </li>
                            <li>
                                <a href="{{SettingHelper('youtube_url')}}" target="_blank">
                                    <img class="icon" src="{{asset('images/updated_Tiktok_v1.png')}}" alt=""> 
                                    
                                </a>
                            </li>
                            {{--
                                <li>
                                    <a href="{{route('rss.feeds')}}">
                                        <img class="icon" src="{{asset('images/rss.png')}}" alt=""> 
                                        
                                    </a>
                                </li>
                            --}}
                            <li>
                                <a href="{{SettingHelper('youtube_url')}}" target="_blank">
                                    <img class="icon" src="{{asset('images/Youtube-White.png')}}" alt=""> 
                                    
                                </a>
                            </li>
                        </ul>
						</div>
                    </div>                           
                    
                </div>
            </div>
        </div>
    </div>
    <div class="footer_bottom desk_bottom_foot">
        <div class="main_container">
            <div class="footer_content">
                <div class="footer_copy_right_container">
                   
                    <div class="copy_by"><span class="text"><span>&copy; </span>{{__('copyright_text')}} inp.net.pk 2022, All Rights <!--</span> <a href="{{route('termsconditions')}}">{{__('terms&condition')}}</a>-->  
                        <!-- <a target="_blank" href="{{route('termsconditions')}}">{{__('privacy_policy')}}</a> -->
						<span class="nw_txt"><strong>I</strong>NDEPENDENT NEWS PAKISTAN</span>
                    </div>
                    
                    <!--<div class="developed_by"><span class="text"> {{__('developed_by')}} <a target="_blank" href="https://www.unitedsol.net/"> UnitedSol </a></span></div>-->
                </div>
            </div>
        </div>
    </div>
	<div class="footer_bottom resp_bottom_foot">
        <div class="main_container">
            <div class="footer_content">
                <div class="footer_copy_right_container">
                   
                    <div class="copy_by"><span class="text"><span>&copy; </span>{{__('copyright')}} 2022, <span class="nw_txt"><strong>I</strong>NDEPENDENT NEWS PAKISTAN</span> All Rights <!--</span> <a href="{{route('termsconditions')}}">{{__('terms&condition')}}</a>-->  
                        <!-- <a target="_blank" href="{{route('termsconditions')}}">{{__('privacy_policy')}}</a> -->
						
                    </div>
                    
                    <!--<div class="developed_by"><span class="text"> {{__('developed_by')}} <a target="_blank" href="https://www.unitedsol.net/"> UnitedSol </a></span></div>-->
                </div>
            </div>
        </div>
    </div>
</footer>