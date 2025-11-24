@extends('site.layouts.app')

@section('content')

<div class="main_container">
    <div class="view_new_detail search_detail_pg">
        <h2 class="primary_title"><span>{{ __('search_here') }}</span> - @if($word != "all"){{$word}} @endif</h2>
        <div class="view_news_inner">
            <div class="search_suggestion">
                <div class="search_sgst_inner">

                    @foreach($posts as $rows)
                    <div class="search_sgst_block">
                        <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="search_img">

                        @if(isset($rows->post->image))
                            <img src="{{asset($rows->post->image->original_image)}}" alt="">
                        @else
                            <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                        @endif
                           
                        </a>
                        <div class="search_sgst_content">
                            <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="title">{{$rows->post->title}}</a>
                            <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="search_sgst_catg">{{$rows->category->category_name}}</a>
                            <span class="post_date">{{date('F d, Y', strtotime($rows->post->created_at))}}</span>
                            <div class="sgst_pst_cnt">{!! trimContent($rows->post->content,100)  !!}    
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                </div>
                <div class="pagination">
                    {!! $posts->links('vendor.pagination.default') !!}
                </div>
            </div>

            <div class="related_container">
                <h2 class="secondary_title">{{ __('related_news') }}</h2>

                <div class="related_news_inner">

                   @foreach($other_posts as $rows)
                    <div class="related_news_block">
                        <div class="relared_image">
                            <a href="{{route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}">
                                @if(isset($rows->post->image))
                                    <img src="{{asset($rows->post->image->original_image)}}" alt="">
                                @else
                                    <img src="{{asset('images/default-post-image.jpg')}}" alt="">
                                @endif
                            </a>
                        </div>

                        <div class="related_news_content">
                            <a href="{{route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="title">{{$rows->post->title}}</a>
                            <div class="badge">
                                <a href="{{route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}"></a>
                            </div>
                            <div class="related_news_date">
                                <span class="text">{{date('F d, Y', strtotime($rows->post->created_at))}}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        
    </div>
</div>
        
@endsection