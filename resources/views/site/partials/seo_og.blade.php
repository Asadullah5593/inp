@if(\Request::route() && \Request::route()->getName() == "home")    
    @if (LaravelLocalization::setLocale() == 'ur')
    <title>{{ 'Pakistan News Urdu Today | Latest News in Urdu Pakistan' }}</title>
    @else
    <title>{{ 'Pakistan News Agency | Independent News Pakistan' }}</title>
    @endif
    {{-- <meta name="title" content="{{settingHelper("seo_title") ?? 'Independent News Pakistan' }}"> --}}
    @if (LaravelLocalization::setLocale() == 'ur')
        <meta name="description" content="Stay updated with the latest Pakistan news in Urdu today on INP, covering politics, economy, sports, and international events.">
    @else
        <meta name="description" content="Discover latest news with Pakistan’s leading news agency, Independent News Pakistan. Stay informed with sports, politics and economy news online.">
    @endif
    @if(!empty(settingHelper("seo_keywords")))
    <meta name="keywords" content="{{ settingHelper("seo_keywords")}}">
    @endif
    <meta name="author" content="{{ settingHelper('author_name') }}">
    <meta name="language" content="{{ settingHelper('default_language') }}">
    <link rel="canonical" href="{{url()->current()}}">
    <meta property="og:title" content="{{ settingHelper('og_title') ?? 'Independent News Pakistan' }}">
    <meta property="og:author" content="{{ settingHelper('author_name') }}">
    @if(!empty(settingHelper("og_description")))
    <meta property="og:description" content="{{ (settingHelper('og_description'))}}">
    @endif
    <meta property="og:locale" content="{{ settingHelper('default_language')}}">
    <meta property="og:type" content="article">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="{{ url()->current() }}">
    @if(settingHelper('og_image') != Null)
        <meta name="image" property="og:image" content="{{ static_asset(settingHelper('og_image')) }}">
    @else
        <meta name="image" property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! settingHelper('og_title') !!}">
    @endif
    {{--twitter--}}
    @if(!empty(settingHelper('og_title')))
    <meta name="twitter:title" content="{{ settingHelper('og_title')}}">
    @endif
    @if(!empty(settingHelper("og_description")))
    <meta property="og:description" content="{{ (settingHelper('og_description'))}}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:domain" content="{{ url('/') }}">
    <meta name="twitter:url" content="{{ url('/') }}">
    @if(settingHelper('og_image') != Null)
    <meta name="twitter:image" content="{{ static_asset(settingHelper('og_image')) }}">
    @else
    <meta name="twitter:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! settingHelper('og_title') !!}">
    @endif
@endif

@if(!blank(\Request::route()))
	
    @if(\Request::route()->getName() == "news.detail")
    @if(isset($post))
    <title>{{ $post->title.'-INP' }}</title>
    <meta name="title" content="{{ $post->meta_title.'-INP'}}">
    @if(!empty($post->meta_description))
    <meta name="description" content="{{ $post->meta_description}}">
    @endif
    @if(!empty($post->meta_keywords))
    <meta name="keywords" content="{{ $post->meta_keywords}}">
    @endif
    <meta name="author" content="{{ settingHelper('author_name') }}">
    <meta name="language" content="{{ settingHelper('default_language') }}" />
    <link rel="canonical" href="{{url()->current()}}">
    <meta property="og:title" content="{{ $post->title}}">
    <meta property="og:author" content="{{ Sentinel::findById($post->user_id)->roles->first()->name }}">
    @if(!empty($post->meta_description))
     <meta property="og:description" content="{{ $post->meta_description}}">
     @endif
    <meta property="og:locale" content="{{ settingHelper('default_language')}}">
    <meta property="og:type" content="article">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="{{ url()->current() }}">
    @if(isset($post->image->og_image))
        <meta name="image" property="og:image" content="{{asset($post->image->og_image)}}">
    @else
        <meta name="image" property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! settingHelper('og_title') !!}">
    @endif
    {{--twitter--}}
    @if(!empty(settingHelper('og_title')))
    <meta name="twitter:title" content="{{ $post->meta_title.'-INP'}}">
    @endif
    @if(!empty($post->meta_description))
    <meta property="og:description" content="{{ $post->meta_description}}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:domain" content="{{ url('/') }}">
    <meta name="twitter:url" content="{{ url('/') }}">
    @if(isset($post->image->og_image))
    <meta name="twitter:image" content="{{asset($post->image->og_image)}}">
    @else
    <meta name="twitter:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! settingHelper('og_title') !!}">
    @endif
     @endif
    @endif
@endif

@if(!blank(\Request::route()))
    @if(\Request::route()->getName() == "article.details")
    @if(isset($post))
    <title>{{ $post->title.'-INP' }}</title>
    <meta name="title" content="{{ $post->meta_title.'-INP'}}">
    @if(!empty($post->meta_description))
    <meta name="description" content="{{ $post->meta_description}}">
    @endif
    @if(!empty($post->meta_keywords))
    <meta name="keywords" content="{{ $post->meta_keywords}}">
    @endif
    <meta name="author" content="{{ settingHelper('author_name') }}">
    <meta name="language" content="{{ settingHelper('default_language') }}">
    <link rel="canonical" href="{{url()->current()}}"/>
    <meta property="og:title" content="{{ $post->title}}" />
    <meta property="og:author" content="{{ Sentinel::findById($post->user_id)->roles->first()->name }}">
    @if(!empty($post->meta_description))
     <meta property="og:description" content="{{ $post->meta_description}}">
     @endif
    <meta property="og:locale" content="{{ settingHelper('default_language')}}">
    <meta property="og:type" content="article">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="{{ url()->current() }}">
    @if(isset($post->image->og_image))
        <meta property="og:image" content="{{asset($post->image->og_image)}}">
    @else
        <meta property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! settingHelper('og_title') !!}">
    @endif
    {{--twitter--}}
    @if(!empty($post->meta_title))
    <meta name="twitter:title" content="{{ $post->meta_title.'-INP'}}">
    @endif
    @if(!empty(settingHelper("og_description")))
    <meta property="og:description" content="{{ (settingHelper('og_description'))}}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:domain" content="{{ url('/') }}">
    <meta name="twitter:url" content="{{ url('/') }}">
    @if(isset($post->image->og_image))
    <meta name="twitter:image" content="{{asset($post->image->og_image)}}">
    @else
    <meta name="twitter:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! settingHelper('og_title') !!}">
    @endif
     @endif
    @endif
@endif


@if(!blank(\Request::route()))
    @if(\Request::route()->getName() == "site.sub-category")
    @if(isset($subCategory))
            <title>{{ $category->category_name.' '.$subCategory->sub_category_name }}</title>
            <meta name="title" content="{{  $subCategory->meta_title  ?? $category->category_name.' '.$subCategory->sub_category_name}}" />
            @if(!empty($subCategory->meta_description))
            <meta name="description" content="{{ $subCategory->meta_description}}" />
            @endif
            @if(!empty($subCategory->meta_keywords))
            <meta name="keywords" content="{{ $subCategory->meta_keywords}}" />
            @endif
            <meta name="language" content="{{ $subCategory->language }}" />
            <link rel="canonical" href="{{ route('site.sub-category', ['category' => $category->slug ,'slug' => $subCategory->slug]) }}"/>
            <meta property="og:title" content="{{ $category->category_name.' '.$subCategory->sub_category_name  ?? '' }}" />
            @if(!empty($subCategory->meta_description))
            <meta property="og:description" content="{{ strip_tags(\Illuminate\Support\Str::limit($subCategory->meta_description, 130)) ?? '' }}" />
            @endif
            <meta property="og:locale" content="{{ $subCategory->language }}" />
            <meta property="og:type" content="article"/>
            <meta property="og:image:width" content="1200"/>
            <meta property="og:image:height" content="630"/>
            <meta property="og:url" content="{{ route('site.sub-category', ['category' => $category->slug , 'slug' => $subCategory->slug]) }}" />

            @if(!empty($category->original_image))
            <meta property="og:image" content="{{asset($category->original_image)}}" alt="{!! $category->title !!}"/>
            @else
                <meta property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! $category->title !!}"/>
            @endif
            <meta name="twitter:title" content="{{ $subCategory->title ?? ''}}" />
            @if(!empty($subCategory->meta_description))
            <meta name="twitter:description" content="{{ strip_tags(\Illuminate\Support\Str::limit($subCategory->meta_description, 130)) }}" />
            @endif
            <meta name="twitter:card" content="summary_large_image" />
            <meta name="twitter:domain" content="{{ url('/') }}" />
            <meta name="twitter:url" content="{{ route('site.sub-category', ['category' => $category->slug ,'slug' => $subCategory->slug]) }}">

            @if(!empty($category->original_image))
                <meta name="twitter:image" content="{{asset($category->original_image)}}" alt="{!! $category->category_name !!}"/>
            @else
                <meta name="twitter:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! $category->category_name !!}"/>
            @endif
        @endif
    @endif
@endif

@if(!blank(\Request::route()))
    @if(\Request::route()->getName() == "site.category")
    @if(isset($category))
            <title>{{ $category->meta_title ?? $category->category_name ?? 'Independe' }}</title>
            <!--<title>{{ $category->category_name ?? 'Independe'}}</title>-->
            <meta name="title" content="{{ $category->meta_title ?? $category->category_name }}" />
            @if(!empty($category->meta_description))
            <meta name="description" content="{{ $category->meta_description}}" />
            @endif
            @if(!empty($category->meta_keywords))
            <meta name="keywords" content="{{ $category->meta_keywords}}" />
            @endif
            {{-- <meta name="author" content="{{ Sentinel::findById($category->user_id)->roles->first()->name }}" /> --}}
            <meta name="language" content="{{ $category->language }}" />
            <link rel="canonical" href="{{ route('site.category', ['slug' => $category->slug]) }}"/>
            <meta property="og:title" content="{{ $category->title ?? ''}}" />
            @if(!empty($category->meta_description))
            <meta property="og:description" content="{{ strip_tags(\Illuminate\Support\Str::limit($category->meta_description, 130)) ?? ''}}" />
            @endif
            <meta property="og:locale" content="{{ $category->language }}" />
            <meta property="og:type" content="article"/>
            <meta property="og:image:width" content="1200"/>
            <meta property="og:image:height" content="630"/>
            <meta property="og:url" content="{{ route('site.category', ['slug' => $category->slug]) }}" />
            @if(!empty($category->original_image))
                <meta property="og:image" content="{{asset($category->original_image)}}" alt="{!! $category->title !!}"/>
            @else
                <meta property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! $category->title !!}"/>
            @endif
            <meta name="twitter:title" content="{{ $category->title ?? ''}}" />
            @if(!empty($category->meta_description))
            <meta name="twitter:description" content="{{ strip_tags(\Illuminate\Support\Str::limit($category->meta_description, 130)) }}" />
            @endif
            <meta name="twitter:card" content="summary_large_image" />
            <meta name="twitter:domain" content="{{ url('/') }}" />
            <meta name="twitter:url" content="{{ route('article.detail', ['id' => $category->slug]) }}">

            @if(!empty($category->original_image))
            <meta name="twitter:image" content="{{asset($category->original_image)}}" alt="{!! $category->category_name !!}"/>
            @else
                <meta name="twitter:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! $category->category_name !!}"/>
            @endif
    @elseif(isset($xinhuaCategory))
        <title>{{ $xinhuaCategory->category_name ?? 'Independent News Pakistan'}}</title>
        <meta name="title" content="{{ $xinhuaCategory->category_name ?? ''}}" />
        @if(!empty($xinhuaCategory->meta_description))
        <meta name="description" content="{{ $xinhuaCategory->meta_description ?? ''}}" />
        @endif
        @if(!empty($xinhuaCategory->meta_keywords))
        <meta name="keywords" content="{{ $xinhuaCategory->meta_keywords}}" />
        @endif
        {{-- <meta name="author" content="{{ Sentinel::findById($xinhuaCategory->user_id)->roles->first()->name }}" /> --}}
        <meta name="language" content="{{ $xinhuaCategory->language }}" />
        <link rel="canonical" href="{{ route('site.category', ['slug' => $xinhuaCategory->slug]) }}"/>
        <meta property="og:title" content="{{ $xinhuaCategory->category_name?? ''}}" />
        @if(!empty($xinhuaCategory->meta_description))
        <meta property="og:description" content="{{ strip_tags(\Illuminate\Support\Str::limit($xinhuaCategory->meta_description, 130)) ?? ''}}" />
        @endif
        <meta property="og:locale" content="{{ $xinhuaCategory->language }}" />
        <meta property="og:type" content="article"/>
        <meta property="og:image:width" content="1200"/>
        <meta property="og:image:height" content="630"/>
        <meta property="og:url" content="{{ route('site.category', ['slug' => $xinhuaCategory->slug]) }}" />
        @if(!empty($xinhuaCategory->original_image))
            <meta property="og:image" content="{{asset($xinhuaCategory->original_image)}}" alt="{!! $xinhuaCategory->title !!}"/>
        @else
            <meta property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! $xinhuaCategory->title !!}"/>
        @endif
		<meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:url" content="{{ route('article.detail', ['id' => $xinhuaCategory->slug]) }}">
		<meta name="twitter:title" content="{{ $xinhuaCategory->title ?? ''}}" />
		@if(!empty($xinhuaCategory->meta_description))
        <meta name="twitter:description" content="{{ strip_tags(\Illuminate\Support\Str::limit($xinhuaCategory->meta_description, 130)) }}" />
        @endif
		@if(!empty($xinhuaCategory->original_image))
           <meta name="twitter:image" content="{{asset($xinhuaCategory->original_image)}}" alt="{!! $xinhuaCategory->title !!}"/>
        @else
           <meta name="twitter:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! $xinhuaCategory->title !!}"/>
        @endif
    @endif
    @endif
@endif

@if(!blank(\Request::route()))
@if(\Request::route()->getName() == "about-us")
        <title>{{'About Us | Online News Agency | Independent News Pakistan'}}</title>
        <meta name="title" content="{{'Independent News Pakistan About Us'}}" />
        <meta name="description" content="Learn about INP, a leading online news agency in Pakistan, dedicated to delivering accurate and timely news. Discover our mission, values, and commitment" />
        {{-- <meta name="author" content="{{ Sentinel::findById($category->user_id)->roles->first()->name }}" /> --}}
        <meta name="language" content="{{ $aboutUs->language }}" />
        <link rel="canonical" href="{{ route('about-us') }}"/>
        <meta property="og:title" content="{{'Independent News Pakistan About Us'}}" />
        <meta property="og:description" content="{{''}}" />
        <meta property="og:locale" content="{{ $aboutUs->language }}" />
        <meta property="og:type" content="article"/>
        <meta property="og:image:width" content="1200"/>
        <meta property="og:image:height" content="630"/>
        <meta property="og:url" content="{{ route('about-us') }}" />
        @if(!empty($aboutUs->image))
            <meta property="og:image" content="{{asset($aboutUs->image)}}" alt="Independent News Pakistan About Us"/>
        @else
            <meta property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="Independent News Pakistan About Us"/>
        @endif
        <meta name="twitter:title" content="{{ 'Independent News Pakistan About Us'}}" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:domain" content="{{ route('about-us') }}" />
        <meta name="twitter:url" content="{{ route('about-us') }}">
        @if(!empty($aboutUs->image))
        <meta property="og:image" content="{{asset($aboutUs->image)}}" alt="Independent News Pakistan About Us"/>
    @else
        <meta property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="Independent News Pakistan About Us"/>
    @endif
@endif
@endif
@if(!blank(\Request::route()))
@if(\Request::route()->getName() == "termsconditions")
        <title>{{'Terms and Conditions | Pakistan News International | INP'}}</title>
        <meta name="description" content="Review the terms and conditions of INP to understand our policies and guidelines. Stay informed about Pakistani news and International news with us" />
        <meta name="title" content="{{'Independent News Pakistan Term and Condition'}}" />
        {{-- <meta name="author" content="{{ Sentinel::findById($category->user_id)->roles->first()->name }}" /> --}}
        <meta name="language" content="{{ LaravelLocalization::setLocale() ?? settingHelper('default_language') }}" />
        <link rel="canonical" href="{{ route('termsconditions') }}"/>
        <meta property="og:title" content="{{'Independent News Pakistan Term and Condition'}}" />
        <meta property="og:locale" content="{{ LaravelLocalization::setLocale() ?? settingHelper('default_language') }}" />
        <meta property="og:type" content="article"/>
        <meta property="og:image:width" content="1200"/>
        <meta property="og:image:height" content="630"/>
        <meta property="og:url" content="{{ route('termsconditions') }}" />
        <meta property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="Independent News Pakistan Terms and Condition"/>
        <meta name="twitter:title" content="{{ 'Independent News Pakistan Terms and Condition'}}" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:domain" content="{{ route('termsconditions') }}" />
        <meta name="twitter:url" content="{{ route('termsconditions') }}">
        <meta property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="Independent News Pakistan Terms and Condition"/>
@endif
@endif

@if(!blank(\Request::route()))
@if(\Request::route()->getName() == "contact-us")
    <title>{{'Contact Us | Pakistan News Urdu Today | INP'}}</title>
    <meta name="description" content="Connect with INP! Visit our Contact Us page for inquiries or feedback. Stay updated on international and Pakistan news in Urdu today and every day" />
    <meta name="title" content="{{'Independent News Contact Us'}}" />
    {{-- <meta name="author" content="{{ Sentinel::findById($category->user_id)->roles->first()->name }}" /> --}}
    <meta name="language" content="{{ LaravelLocalization::setLocale() ?? settingHelper('default_language') }}" />
    <link rel="canonical" href="{{ route('contact-us') }}"/>
    <meta property="og:title" content="{{'Independent News Contact Us'}}" />
    <meta property="og:locale" content="{{ LaravelLocalization::setLocale() ?? settingHelper('default_language') }}" />
    <meta property="og:type" content="article"/>
    <meta property="og:image:width" content="1200"/>
    <meta property="og:image:height" content="630"/>
    <meta property="og:url" content="{{ route('contact-us') }}" />
    <meta property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="Independent News Pakistan Contact Us"/>
    <meta name="twitter:title" content="{{ 'Independent News Pakistan Contact Us'}}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:domain" content="{{ route('contact-us') }}" />
    <meta name="twitter:url" content="{{ route('contact-us') }}">
    <meta property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="Independent News Pakistan Contact Us"/>
@endif
@endif


@if(!blank(\Request::route()))
@if(\Request::route()->getName() == "rss.feeds")
    <title>{{'Independent News Pakistan News Feed'}}</title>
    <meta name="title" content="{{'Independent News News Feed'}}" />
    {{-- <meta name="author" content="{{ Sentinel::findById($category->user_id)->roles->first()->name }}" /> --}}
    <meta name="language" content="{{ LaravelLocalization::setLocale() ?? settingHelper('default_language') }}" />
    <link rel="canonical" href="{{ route('rss.feeds') }}"/>
    <meta property="og:title" content="{{'Independent News News Feed'}}" />
    <meta property="og:locale" content="{{ LaravelLocalization::setLocale() ?? settingHelper('default_language') }}" />
    <meta property="og:type" content="article"/>
    <meta property="og:image:width" content="1200"/>
    <meta property="og:image:height" content="630"/>
    <meta property="og:url" content="{{ route('rss.feeds') }}" />
    <meta property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="Independent News Pakistan News Feed"/>
    <meta name="twitter:title" content="{{ 'Independent News Pakistan News Feed'}}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:domain" content="{{ route('rss.feeds') }}" />
    <meta name="twitter:url" content="{{ route('rss.feeds') }}">
    <meta property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="Independent News Pakistan News Feed"/>
@endif
@endif

@isset($page)
@if(!blank(\Request::route()))
        @if(\Request::route()->getName()== "site.page")
            <title>{{ $page->title }}</title>
            <meta name="title" content="{{ $page->meta_title }}" />
            <meta name="description" content="{{ $page->meta_description }}" />
            <meta name="keywords" content="{{ $page->meta_keywords }}" />

            <meta name="language" content="{{ $page->language }}" />
            <link rel="canonical" href="{{ route('site.page', ['slug' => $page->slug]) }}"/>
            <meta property="og:title" content="{{ $page->meta_title }}" />
            <meta property="og:description" content="{{ strip_tags(\Illuminate\Support\Str::limit($page->meta_description, 130)) }}" />
            <meta property="og:locale" content="{{ $page->language }}" />
            <meta property="og:type" content="article"/>
            <meta property="og:image:width" content="1200"/>
            <meta property="og:image:height" content="630"/>
            <meta property="og:url" content="{{ route('site.page', ['slug' => $page->slug]) }}" />
           @if(isFileExist(@$page->image, @$page->image->og_image))
                <meta property="og:image" content="{{basePath(@$page->image)}}/{{ @$page->image->og_image }}" alt="{!! $page->title !!}"/>
            @else
                <meta property="og:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! $page->title !!}"/>
            @endif

            {{--        twitter--}}
            <meta name="twitter:title" content="{{ $page->title }}" />
            <meta name="twitter:description" content="{{ strip_tags(\Illuminate\Support\Str::limit($page->meta_description, 130)) }}" />
            <meta name="twitter:card" content="summary_large_image" />
            <meta name="twitter:domain" content="{{ url('/') }}" />
            <meta name="twitter:url" content="{{ route('site.page', ['slug' => $page->slug]) }}">
            @if(isFileExist(@$page->image, @$page->image->og_image))
                <meta name="twitter:image" content="{{basePath(@$page->image)}}/{{ @$page->image->og_image }}" alt="{!! $page->title !!}"/>
            @else
                <meta name="twitter:image" content="{{asset('images/INP_header_logo.png')}}" alt="{!! $page->title !!}"/>
            @endif
        @endif
    @endif
@endisset
