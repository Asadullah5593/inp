<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Page\Entities\Page;
use Modules\Post\Entities\Category;
use Modules\Post\Entities\Post;
use Modules\Post\Entities\SubCategory;
use Modules\Widget\Entities\Widget;
use Carbon\Carbon;

class SitemappController extends Controller
{
    public function index()
    {
        // $post_slugs = Post::select('slug','updated_at')->where('visibility',1)->where('status',1)->get();
        $page_slugs = Page::select('slug','updated_at')->get();
        $categories_slug = Category::select('slug','updated_at')->get();
        $subCategories_slug = SubCategory::select('slug','updated_at')->get();
        $tags_slug = Widget::where('content_type',2)->where('status',1)->get();

        // dd($tags_slug);

        
        return response()->view('site.website.sitemap',[
            // 'post_slugs'=> $post_slugs,
            'page_slugs' => $page_slugs,
            'categories_slug' => $categories_slug,
            'subCategories_slug' => $subCategories_slug,
            'tags_slug' => $tags_slug
        ])->header('Content-Type', 'text/xml');
    }
}
