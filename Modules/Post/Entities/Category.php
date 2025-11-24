<?php

namespace Modules\Post\Entities;

use Illuminate\Database\Eloquent\Model;
use LaravelLocalization;
use Sentinel;

class Category extends Model
{
    protected $fillable = ['category_name', 'language', 'slug', 'meta_description', 'meta_keywords', 'order', 'show_on_menu', 'show_on_homepage'];

  
    public function subCategory()
    {
        return $this->hasMany('Modules\Post\Entities\SubCategory');
    }

    public function postCategory(){
        return $this->hasMany('App\PostCategory','category_id');
    }

    public function post()
    {
        return $this->hasMany('Modules\Post\Entities\Post')->latest()->limit(10);
    }

    public function rssFeed()
    {
        return $this->hasMany('Modules\Post\Entities\RssFeed');
    }
    
    public function video(){
        return $this->belongsTo('Modules\Gallery\Entities\Video', 'video_id','id');
    }
}

