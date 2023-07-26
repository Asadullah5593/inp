    <div class="search_sgst_inner">
        @foreach($posts as $rows)
        <div class="search_sgst_block">
            <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="search_img">
            @if(isset($rows->post->image->original_image))
                <img src="{{asset($rows->post->image->original_image)}}" alt="">
            @else
                <img src="{{asset('images/default-post-image.jpg')}}" alt="">
            @endif
            
            </a>
            <div class="search_sgst_content">
                <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="title">{{$rows->post->title}}</a>
                <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug]) }}" class="search_sgst_catg">{{$rows->category->category_name}}</a>
                <span class="post_date">{{date('F d, Y', strtotime($rows->post->created_at,200))}}</span>
            </div>
        </div>
        @endforeach
        
        <div class="search_sgst_btn">
            <a href="{{ route('search.detail',['word'=> $word]) }}" class="search_sgst_cta">View All Results</a>
        </div>
              
    </div>

   