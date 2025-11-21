<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">
    <url>
        <loc>https://inp.net.pk</loc>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>

    <url>
        <loc>https://inp.net.pk/ur</loc>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    
    
    {{-- @foreach ($post_slugs as $post)
    <url>
        <loc>https://inp.net.pk/post/{{ $post->slug }}</loc>
        <lastmod>{{ \Carbon\Carbon::parse($post->updated_at)->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach --}}
    
    @foreach ($categories_slug as $category)
        @if (preg_match('/[\x{0600}-\x{06FF}]/u', $category->slug)) 
            <url>
                <loc>https://inp.net.pk/ur/category/{{ $category->slug }}</loc>
                <lastmod>{{ \Carbon\Carbon::parse($category->updated_at)->toAtomString() }}</lastmod>
                <changefreq>weekly</changefreq>
                <priority>0.7</priority>
            </url>
        @else
            <url>
                <loc>https://inp.net.pk/category/{{ $category->slug }}</loc>
                <lastmod>{{ \Carbon\Carbon::parse($category->updated_at)->toAtomString() }}</lastmod>
                <changefreq>weekly</changefreq>
                <priority>0.7</priority>
            </url>
        @endif
    @endforeach
    
    @foreach ($subCategories_slug as $subCategory)
        @if (preg_match('/[\x{0600}-\x{06FF}]/u', $subCategory->slug)) 
            <url>
                <loc>https://inp.net.pk/ur/category/{{ $subCategory->slug }}</loc>
                <lastmod>{{ \Carbon\Carbon::parse($subCategory->updated_at)->toAtomString() }}</lastmod>
                <changefreq>weekly</changefreq>
                <priority>0.6</priority>
            </url>
        @else
            <url>
                <loc>https://inp.net.pk/category/{{ $subCategory->slug }}</loc>
                <lastmod>{{ \Carbon\Carbon::parse($subCategory->updated_at)->toAtomString() }}</lastmod>
                <changefreq>weekly</changefreq>
                <priority>0.6</priority>
            </url>
        @endif
    @endforeach
    
    @foreach ($tags_slug as $tag)
    <url>
        <loc>https://inp.net.pk/tag/{{ $tag->slug }}</loc>
        <lastmod>{{ \Carbon\Carbon::parse($tag->updated_at)->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.5</priority>
    </url>
    @endforeach
    
    @foreach ($page_slugs as $page)
    <url>
        <loc>https://inp.net.pk/page/{{ $page->slug }}</loc>
        <lastmod>{{ \Carbon\Carbon::parse($page->updated_at)->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach
</urlset>
