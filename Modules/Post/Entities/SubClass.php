<?php

namespace Modules\Post\Entities;

use Illuminate\Database\Eloquent\Model;

class SubClass extends Model
{
    protected $fillable = [];

    public function subCategory()
    {
        return $this->belongsTo('Modules\Post\Entities\SubCategory');
    }

    public function category()
    {
        return $this->belongsTo('Modules\Post\Entities\Category');
    }

    public function post()
    {
        return $this->hasMany('Modules\Post\Entities\Post');
    }

    public function postCategory()
    {
        return $this->hasMany('App\PostCategory', 'sub_category_id');
    }

    public function rssFeed()
    {
        return $this->hasMany('Modules\Post\Entities\RssFeed');
    }
}
