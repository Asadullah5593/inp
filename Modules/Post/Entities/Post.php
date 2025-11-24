<?php

namespace Modules\Post\Entities;

use App\NewsItemFeed;
use Illuminate\Database\Eloquent\Model;
use Spatie\Feed\Feedable;
use Spatie\Feed\FeedItem;
use LaravelLocalization;

class Post extends Model implements Feedable
{
    use \App\Traits\Sluggable;
    private static $sluggableConfig=["slug_column"=>"slug","slug_from_column"=>"title"];
    
    protected $fillable = ['title'];

    public function postCategorySearchFilter($post_condition= [],$post_category_condition =[])
    {
        // dd($post_condition,$post_category_condition);
        $posts = Post::Join('post_category','post_category.post_id','=','posts.id')
        ->where($post_condition)
        ->where($post_category_condition)
        // ->groupBy('posts.id')
        ->selectRaw('posts.id,posts.title')
        ->limit(5)
        ->get();

        dd($posts);
    }
    public function image(){
        //   return $this->hasOne(Media::class ,'id', 'avatar_id');
        return $this->belongsTo('Modules\Gallery\Entities\Image');
    }

    public function bannerImage(){
        //   return $this->hasOne(Media::class ,'id', 'avatar_id');
        return $this->belongsTo('Modules\Gallery\Entities\Image','banner_image_id');
    }

    public function respBannerImage(){
        //   return $this->hasOne(Media::class ,'id', 'avatar_id');
        return $this->belongsTo('Modules\Gallery\Entities\Image','resp_banner_image_id');
    }

    public function videoThumbnail(){
        return $this->belongsTo('Modules\Gallery\Entities\Image', 'video_thumbnail_id','id');
    }
    public function video(){
        return $this->belongsTo('Modules\Gallery\Entities\Video', 'video_id','id');
    }

    public function postCategory(){
        return $this->hasMany('App\PostCategory','post_id');
    }

    public function category(){
        return $this->belongsTo('Modules\Post\Entities\Category');
    }
    public function subCategory(){
        return $this->belongsTo('Modules\Post\Entities\SubCategory');
    }
    public function user(){
        return $this->belongsTo('Modules\User\Entities\User');
    }
    public function comments()
    {
        return $this->hasMany('Modules\Post\Entities\Comment');
    }

    public function postContents()
    {
        return $this->hasOne('Modules\Post\Entities\PostContent');
    }

    public function replay()
    {
        return $this->hasMany('Modules\Post\Entities\Comment', 'comment_id')->where('comment_id',null)->with('replay');
    }
    public function audio(){
        return $this->belongsToMany('Modules\Gallery\Entities\Audio')->withTimestamps();
    }

    public function quizQuestions(){
        return $this->hasMany('Modules\Post\Entities\QuizQuestion');
    }

    public function quizResults(){
        return $this->hasMany('Modules\Post\Entities\QuizResult');
    }

    public function toFeedItem(): FeedItem
    {

        return FeedItem::create([
            'id'        => $this->id,
            'title'     => $this->title,
            'summary'   => @$this->content,
            'updated'   => $this->created_at,
            'link'      => route('article.detail', ['id' => $this->slug]),
            'author'    => $this->user->first_name,
            'enclosure' => $this->image ? @$this->image->og_image: 'default-image/default-730x400.png',
        ]);
    }

    public static function getFeedItems()
    {
        return Post::with(['category','image'])
            ->where('visibility', 1)
            ->where('status',1)
            ->whereNotNull('image_id')
            ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
            ->orderBY('id', 'desc')
            ->limit(50)->get();
    }

    protected $casts = [
    	"contents" => "array"
    ];


}
