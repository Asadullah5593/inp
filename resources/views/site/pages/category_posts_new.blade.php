@extends('site.layouts.app')

@section('style')
<style>
/* Force 3-line headings with ellipses */
.secondary_title_grid a,
.news_block .news_content .news_dtl h2 a,
.news_container .news_inner.news_listing .news_block .news_content .news_dtl h2 a,
h2.secondary_title_grid a,
.news_content .news_dtl h2 a,
.news_listing .news_block .news_content .news_dtl h2 a {
    display: -webkit-box !important;
    -webkit-line-clamp: 3 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    min-height: 90px !important;
    max-height: none !important;
    height: auto !important;
}

/* Override any single line clamp rules */
*[style*="-webkit-line-clamp: 1"] {
    -webkit-line-clamp: 3 !important;
}

/* Force all article headings to show 3 lines */
a[href*="/news-detail"],
a[href*="/blogs"],
a[href*="/article"] {
    display: -webkit-box !important;
    -webkit-line-clamp: 3 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
}

/* Responsive Design for Category Posts */
.category-posts-responsive {
    padding: 10px 15px;
}

.category-posts-responsive .primary_title {
    font-size: 1.4rem !important;
    font-weight: 500 !important;
    padding-left: 0 !important;
    text-align: left;
    margin-bottom: 20px;
}

.category-posts-responsive .news_listing {
    padding: 0 !important;
    gap: 15px !important;
    justify-content: flex-start !important;
}

.category-posts-responsive .news_block {
    flex: 1 1 calc(50% - 8px) !important;
    min-width: 280px !important;
    max-width: 500px !important;
    height: 130px !important;
    margin-bottom: 15px !important;
    border: 1px solid #e8e8e8 !important;
    border-radius: 6px !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08) !important;
    transition: all 0.3s ease !important;
}

.category-posts-responsive .news_block:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.12) !important;
    transform: translateY(-2px) !important;
}

.category-posts-responsive .news_block img {
    border-radius: 6px 0 0 6px !important;
}

.category-posts-responsive .news_content {
    padding: 10px !important;
    height: 130px !important;
    position: relative !important;
    display: flex !important;
    flex-direction: column !important;
}

.category-posts-responsive .news_content_inner {
    flex: 1 !important;
    display: flex !important;
    flex-direction: column !important;
}

.category-posts-responsive .secondary_title_grid a {
    font-size: 14px !important;
    font-weight: 500 !important;
    line-height: 1.3 !important;
    -webkit-line-clamp: 3 !important;
    overflow: hidden !important;
    display: -webkit-box !important;
    -webkit-box-orient: vertical !important;
    margin-bottom: 4px !important;
    min-height: 82px !important;
}



.category-posts-responsive .post_content {
    flex: 1 !important;
    overflow: hidden !important;
}

.category-posts-responsive .post_content p {
    font-size: 12px !important;
    color: #777 !important;
    line-height: 1.3 !important;
    -webkit-line-clamp: 2 !important;
    overflow: hidden !important;
    display: -webkit-box !important;
    -webkit-box-orient: vertical !important;
    margin: 0 !important;
    font-weight: normal !important;
    height: 32px !important;
    max-height: 32px !important;
    max-width: 100% !important;
    word-wrap: break-word !important;
    overflow-wrap: break-word !important;
}

.category-posts-responsive .post_content p strong,
.category-posts-responsive .post_content p b,
.category-posts-responsive .post_content p h1,
.category-posts-responsive .post_content p h2,
.category-posts-responsive .post_content p h3,
.category-posts-responsive .post_content p h4,
.category-posts-responsive .post_content p h5,
.category-posts-responsive .post_content p h6,
.category-posts-responsive .post_content strong,
.category-posts-responsive .post_content b,
.category-posts-responsive .post_content h1,
.category-posts-responsive .post_content h2,
.category-posts-responsive .post_content h3,
.category-posts-responsive .post_content h4,
.category-posts-responsive .post_content h5,
.category-posts-responsive .post_content h6 {
    font-weight: normal !important;
    font-size: 12px !important;
    display: inline !important;
    margin: 0 !important;
    padding: 0 !important;
    line-height: 1.3 !important;
    color: #777 !important;
}

/* Force uniform description length */
.category-posts-responsive .post_content p::after {
    content: "" !important;
    display: block !important;
    height: 0 !important;
    clear: both !important;
}

.category-posts-responsive .date {
    font-size: 11px !important;
    color: #999 !important;
}

.category-posts-responsive .news_date {
    margin-top: auto !important;
    padding-top: 4px !important;
}

/* Mobile First Responsive Breakpoints */
@media (max-width: 576px) {
    .category-posts-responsive {
        padding: 8px 10px;
    }
    
    .category-posts-responsive .primary_title {
        font-size: 1.3rem !important;
        margin-bottom: 15px;
    }
    
    .category-posts-responsive .news_listing {
        gap: 10px !important;
    }
    
    .category-posts-responsive .news_block {
        flex: 1 1 100% !important;
        min-width: unset !important;
        margin-bottom: 12px !important;
        height: 90px !important;
    }
    
    .category-posts-responsive .news_block a {
        flex: 0 0 100px !important;
        height: 90px !important;
    }
    
    .category-posts-responsive .news_content {
        padding: 8px !important;
        height: 90px !important;
    }
    
    .category-posts-responsive .secondary_title_grid a {
        font-size: 13px !important;
    }
    
    .category-posts-responsive .post_content p {
        font-size: 11px !important;
        height: 28px !important;
        max-height: 28px !important;
    }
}

@media (min-width: 577px) and (max-width: 768px) {
    .category-posts-responsive {
        padding: 10px 20px;
    }
    
    .category-posts-responsive .primary_title {
        font-size: 1.5rem !important;
    }
    
    .category-posts-responsive .news_block {
        flex: 1 1 100% !important;
        min-width: unset !important;
    }
}

@media (min-width: 769px) and (max-width: 992px) {
    .category-posts-responsive {
        padding: 15px 40px;
    }
    
    .category-posts-responsive .primary_title {
        font-size: 1.7rem !important;
    }
    
    .category-posts-responsive .news_block {
        flex: 1 1 calc(50% - 8px) !important;
        max-width: 450px !important;
    }
}

@media (min-width: 993px) and (max-width: 1200px) {
    .category-posts-responsive {
        padding: 20px 60px;
    }
}

/* MacBook Pro 13-inch specific (1280x800) */
@media (min-width: 1201px) and (max-width: 1366px) {
    .category-posts-responsive {
        padding: 20px 80px;
    }
    
    .category-posts-responsive .primary_title {
        font-size: 1.3rem !important;
    }
    
    .category-posts-responsive .news_block {
        flex: 1 1 calc(50% - 8px) !important;
        max-width: 480px !important;
        height: 125px !important;
    }
    
    .category-posts-responsive .news_content {
        height: 125px !important;
        padding: 9px !important;
    }
    
    .category-posts-responsive .news_block a {
        flex: 0 0 150px !important;
        height: 125px !important;
    }
    
    .category-posts-responsive .secondary_title_grid a {
        font-size: 13px !important;
        line-height: 1.2 !important;
    }
    
    .category-posts-responsive .post_content p {
        font-size: 11px !important;
        line-height: 1.2 !important;
        height: 28px !important;
        max-height: 28px !important;
    }
}

@media (min-width: 1367px) {
    .category-posts-responsive {
        padding: 20px 120px;
    }
    
    .category-posts-responsive .news_block {
        flex: 1 1 calc(50% - 8px) !important;
        max-width: 500px !important;
        height: 120px !important;
    }
    
    .category-posts-responsive .news_content {
        height: 130px !important;
        padding: 10px !important;
    }
}

/* Fix for very large screens */
@media (min-width: 1400px) {
    .category-posts-responsive {
        padding: 20px 200px;
    }
}
</style>
@endsection

@push('scripts')
<script>
// Force 3-line headings with ellipses
document.addEventListener('DOMContentLoaded', function() {
    // Find all article heading links
    const articleLinks = document.querySelectorAll('a[href*="/news-detail"], a[href*="/blogs"], a[href*="/article"], .secondary_title a, .secondary_title_grid a');
    
    articleLinks.forEach(function(link) {
        // Force the CSS properties
        link.style.display = '-webkit-box';
        link.style.webkitLineClamp = '3';
        link.style.webkitBoxOrient = 'vertical';
        link.style.overflow = 'hidden';
        link.style.minHeight = '90px';
    });
});
</script>
@endpush

@section('content')
{{-- {{ dd($category) }} --}}
@include('site.partials.breaking_news')
<div class="main_container category-posts-responsive">
    <!-- Category news block -->
    <div id="{{strtolower($category->category_name)}}-news" class="category_container">
        <h2 class="primary_title"> 
            @if(!str_contains(strtolower($category->slug), 'saudi') && !str_contains($category->slug, 'سعودی'))
            <span class="small_i">i</span> 
            @endif
            {{strtoupper($category->category_name)}}
        </h2>
            @if(isset($category->video) || isset($category->original_image))
                @if(isset($category->video) && $category->is_video==1)
                <div class="page_banner">
                    <div class="banner_inner">
                        <div class="image_block">
                            {{-- <iframe width="100%" height="80%" class="embed-responsive-item embedded-video" src="{{asset($category->video->original)}}" allowfullscreen ng-show="showvideo"></iframe> --}}
                            <video class="embed-responsive-item embedded-video embedded-video-style" width="100%" loop="true" autoplay="autoplay" controls="false" muted>
                                <source src="{{asset($category->video->original)}}"/>
                            </video>
                        </div>
                    </div>
                </div>
                @else
                {{-- {{ dd($category->slug) }} --}}
                @if (str_contains($category->slug, 'pak-saudi-service') || str_contains($category->slug, 'pak-china'))
                <div class="page_banner">
                    <div class="banner_inner">
                        <div class="image_block">
                            <img src="{{asset($category->original_image)}}" alt=""> 
                        </div>
                    </div>
                </div>                                
                @endif
                {{-- <div class="page_banner">
                    <div class="banner_inner">
                        <div class="image_block">
                            <img src="{{asset($category->original_image)}}" alt=""> 
                        </div>
                    </div>
                </div> --}}
                @endif
            @endif
            <!-- LATEST START -->
            @php($latest_posts = $latest_posts->whereNotIn('post_id',$featuredScheduledPostsIds)->sortByDesc('post_id')->values()->all())
            
            @php($indexCount = 0)

            @php($indexDurationCount = 0)


            <!-- LATEST END -->
			{{-- {{ dd($other_posts) }} --}}
            @if(!empty($other_posts))
            <div class="news_inner news_listing" style="display: flex; flex-wrap: wrap;">

                @foreach($other_posts as $rows)
                <div class="news_block" style="display: flex; align-items: center; background: #fff; overflow: hidden;">
                                            <a href="{{ getPostRoute($rows->category->slug, $rows->post->slug) }}" style="flex: 0 0 160px; height: 120px; margin: 0; padding: 0; display: block; overflow: hidden;">
                        @if(isset($rows->post->image))
                            <img src="{{asset($rows->post->image->medium_image_three)}}" alt="" style="width: 100%; height: 100%; margin: 0; padding: 0; object-fit: cover;">
                        @else
                            <img src="{{asset('images/default-post-image.jpg')}}" alt="" style="width: 100%; height: 100%; margin: 0; padding: 0; object-fit: cover;">
                        @endif 
                    </a>

                    {{-- <div class="news_content_inner">
                        <div class="news_dtl">
                            <h2 class="secondary_title_grid" style="margin: 0; line-height: 1.3;">
                                <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug])}}" style="color: #000; text-decoration: none; font-size: 16px; font-weight: 600; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ Str::limit($rows->post->title, 60) }}
                                </a>
                            </h2>
                        </div>
                    </div> --}}

{{-- -> --}}

                    {{-- <div class="news_content_inner">
                        <div class="news_dtl">
                            <h2 class="secondary_title_grid" style="margin: 0; line-height: 1.3;">
                                <a href="{{ route('news.detail',['category' => $rows->category->slug,'slug'=> $rows->post->slug])}}" style="color: #000; text-decoration: none; font-size: 16px; font-weight: 600; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ Str::limit($rows->post->title, 60) }}
                                </a>
                            </h2>
                            <div class="post_content" style="margin-top: 8px; line-height: 1.4;">
                                <p style="margin: 0; font-size: 14px; color: #666; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    {!! trimContent($rows->post->content, 120) !!}
                                </p>
                            </div>
                        </div>
                    </div> --}}


                    @if ($category->slug == 'blogs')
                    
                        <div class="news_content" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                            <div class="news_content_inner">
                                <div class="news_dtl">
                                    <h2 class="secondary_title_grid" style="margin: 0;">
                                        <a href="{{ getPostRoute($rows->category->slug, $rows->post->slug) }}" style="color: #333; text-decoration: none; font-size: 14px; font-weight: 500; display: -webkit-box !important; -webkit-line-clamp: 3 !important; -webkit-box-orient: vertical !important; overflow: hidden !important; line-height: 1.3; min-height: 20px !important;">
                                            {{ Str::limit($rows->post->title, 150) }}
                                        </a>
                                    </h2>
                                    <div class="post_content" style="margin-top: 6px; height: 32px; overflow: hidden; position: relative;">
                                            <p style="margin: 0; font-size: 12px; color: #777; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 32px; word-break: break-word; max-width: 100%;">
                                            {{ Str::limit(strip_tags($rows->post->content), 120) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="news_date date_position" style="margin-top: auto; padding-top: 8px;">
                                <span class="date">{{date('M d, y', strtotime($rows->post->created_at))}}</span>
                            </div>
                        </div>

                    @else
                        <div class="news_content" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                            <div class="news_content_inner">
                                <div class="news_dtl">
                                    <h2 class="secondary_title_grid" style="margin: 0;">
                                        <a href="{{ getPostRoute($rows->category->slug, $rows->post->slug) }}" style="color: #333; text-decoration: none; font-size: 14px; font-weight: 500; display: -webkit-box !important; -webkit-line-clamp: 3 !important; -webkit-box-orient: vertical !important; overflow: hidden !important; line-height: 1.3; min-height: 90px !important;">
                                            {{ Str::limit($rows->post->title, 150) }}
                                        </a>
                                    </h2>
                                    <div class="post_content" style="margin-top: 6px; height: 32px; overflow: hidden; position: relative;">
                                            <p style="margin: 0; font-size: 12px; color: #777; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 32px; word-break: break-word; max-width: 100%;">
                                            {{ Str::limit(strip_tags($rows->post->content), 120) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="news_date date_position" style="margin-top: auto; padding-top: 8px;">
                                <span class="date">{{date('M d, y', strtotime($rows->post->created_at))}}</span>
                            </div>
                        </div>
                    @endif
                </div>
                @endforeach
                
            </div>

            <div class="pagination" style="margin-top: 30px; text-align: center;">
                {!! $other_posts->links('vendor.pagination.default') !!}
            </div>
            @endif
    </div>
</div>
    

@endsection