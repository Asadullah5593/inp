<?php

namespace Modules\Post\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Modules\Language\Entities\Language;
use Modules\Post\Entities\Category;
use Modules\Post\Entities\QuizQuestion;
use Modules\Post\Entities\SubCategory;
use Validator;
use Modules\User\Entities\User;
use DB;
use Illuminate\Support\Facades\Mail;
use Modules\Post\Entities\Post;
use Sentinel;
use Carbon\Carbon;
use URL;
use Illuminate\Support\Facades\Storage;
use Aws\S3\Exception\S3Exception as S3;
use Modules\Gallery\Entities\Image as galleryImage;
use Modules\Gallery\Entities\Video;
use Modules\Gallery\Entities\Audio;
use LaravelLocalization;
use Input;
use Modules\Ads\Entities\Ad;
use App\PostCategory;
use Auth;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Log;
use Jenssegers\Agent\Agent;

class PostController extends Controller
{
    public function index()
    {
        if(Sentinel::getUser()->roles->first()->slug=='xhinua-editor')
        {
            $categories     = Category::whereIn('id',[8,22])->get();
            $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
            $subCategories  = array();
            $catObject      = new Category;
            $posts = Post::with('image','video','category','subCategory','user')->select("posts.*")
            ->distinct()->where('user_id',Sentinel::getUser()->id)
            ->join('post_category', function($join)
            {
                $join->on("posts.id", "=","post_category.post_id")
                ->where(function ($q){
                    $q->whereIn('post_category.category_id',[8,22]);
                });
            })
            ->orderBy('id','DESC')
            ->paginate('15');
            return view('post::index',compact('posts','categories','activeLang','catObject','subCategories'));
        }elseif(Sentinel::getUser()->roles->first()->slug=='inpwealth-editor')
        {
            $categories     = Category::whereIn('id',[9,24])->get();
            $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
            $subCategories  = array();
            $catObject      = new Category;
            $posts = Post::with('image','video','category','subCategory','user')->select("posts.*")
            ->distinct()
            ->where('user_id',Sentinel::getUser()->id)
            ->join('post_category', function($join)
            {
                $join->on("posts.id", "=","post_category.post_id")
                ->where(function ($q){
                    $q->whereIn('post_category.category_id',[9,24]);
                });

            })
            ->orderBy('id','DESC')
            ->paginate('15');
            return view('post::index',compact('posts','categories','activeLang','catObject','subCategories'));
        }else{
            $categories     = Category::whereNotIn('category_name', ['Photos','Gallery','Videos','تصاویر','ویڈیوز',])->get();
            $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
            $subCategories  = array();
            $posts          = Post::orderBy('created_at','desc')->with('image','video','category','subCategory','user')->paginate('15');
            $catObject      = new Category;
            // $posts = PostCategory::with(['post','category'])->wherehas('post',function($query){
            //     $query->with(['image','video','user'])
            //     ->orderBy('created_at','asc');
            // })->paginate('15');
    
            // $posts = PostCategory::with(['post', 'category'])->whereHas('post', function ($query) {
            //     $query->orderBy('created_at','asc')->with(['image','video','user']);
            //     })
            // ->paginate(15);
    
            return view('post::index',compact('posts','categories','activeLang','catObject','subCategories'));

        }
       
    }

    public function createArticle()
    {
        if(Sentinel::getUser()->roles->first()->slug=='xhinua-editor')
        {
            $categories     = Category::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                            ->where('id',[8,22])
                            ->whereNotIn('category_name', ['Photos','Gallery','Videos','تصاویر','ویڈیوز',])
                            ->get(['id', 'category_name as text']);

            $categories = $categories->toJson();
            $subCategories  = SubCategory::all();
            $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
            $countImage     = galleryImage::count();
            $countVideo     = Video::count();
            return view('post::article_create',compact('categories', 'subCategories', 'activeLang', 'countImage', 'countVideo'));
        }elseif(Sentinel::getUser()->roles->first()->slug=='inpwealth-editor'){
            $categories     = Category::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
            ->where('id',[9,24])
            ->whereNotIn('category_name', ['Photos','Gallery','Videos','تصاویر','ویڈیوز'])
            ->get(['id', 'category_name as text']);

            $categories = $categories->toJson();
            $subCategories  = SubCategory::all();
            $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
            $countImage     = galleryImage::count();
            $countVideo     = Video::count();

            return view('post::article_create',compact('categories', 'subCategories', 'activeLang', 'countImage', 'countVideo'));
        }else{
            $categories     = Category::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
            ->whereNotIn('category_name', ['Photos','Gallery','Videos','تصاویر','ویڈیوز'])
            ->get(['id', 'category_name as text']);

            $categories = $categories->toJson();
            $subCategories  = SubCategory::all();
            $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
            $countImage     = galleryImage::count();
            $countVideo     = Video::count();

            return view('post::article_create',compact('categories', 'subCategories', 'activeLang', 'countImage', 'countVideo'));
        }
        
    }

    public function saveNewPost(Request $request,$type){
        if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
            return redirect()->back()->with('error', __('You are not allowed to add/modify in demo mode.'));
        endif;
// dd($request);
        Validator::make($request->all(), [
            'title'             => 'required|min:2',
            'content'           => 'required',
            'language'          => 'required',
            'category_id'       => 'required',
            'duration'          => 'nullable',
            // 'audio'             => 'required',
            // 'slug'           => 'nullable|min:2|unique:posts|regex:/^\S*$/u',
        ])->validate();    

        if(isset($request->featured))
        {
            Validator::make($request->all(), [
                'banner_image_id' => 'sometimes',
            ])->validate();
        }

        $post               =   new Post();
        $post->title        =   $request->title;

        $audioFile = $request->file('audio');
        if ($audioFile) {
        $directory = 'audios/';
        $audioNameOriginal = date('YmdHis') . "_original_audio" . rand(1, 50);
        $audioFile->move($directory, $audioNameOriginal . '.' . $audioFile->getClientOriginalExtension());
        $post->audio = 'audios/' . $audioNameOriginal . '.' . $audioFile->getClientOriginalExtension();
        }


        if ($request->slug != null) :
            $post->slug = $request->slug;
        else :
            $post->slug = $this->make_slug($request->title);
        endif;

        $post->user_id      = Sentinel::getUser()->id;
        $post->content      = $request->content;

        $post->visibility   = $request->visibility;

        $post->layout       = $request->layout;


        if(isset($request->featured)):
            $post->featured = 1;
        else :
            $post->featured = 0;
        endif;

        if(isset($request->breaking)):
            $post->breaking = 1;
        else :
            $post->breaking = 0;
        endif;

        if(isset($request->slider)):
            $post->slider   = 1;
        else :
            $post->slider   = 0;
         endif;

        if(isset($request->recommended)):
            $post->recommended  = 1;
        else :
            $post->recommended  = 0;
        endif;

        if(isset($request->editor_picks)):
            $post->editor_picks  = 1;
        else :
            $post->editor_picks  = 0;
        endif;

        if(isset($request->auth_required)):
            $post->auth_required  = 1;
        else :
            $post->auth_required  = 0;
        endif;

        // $post_end_time  = NULL;
        // $duration       = NULL;

        // if(isset($request->duration))
        // {
        //     $duration = $request->duration;

        //     $today_end = date('Y-m-d').' '.$request->duration;

        //     $post_end_time =   Carbon::parse($today_end)->format('Y-m-d H:i:s');

        // }

        $post->duration                 = $request->duration;
        $post->order                    = $request->order;
        // $post->post_end_time            = $post_end_time;
        $post->meta_title               = $request->meta_title;
        $post->meta_keywords            = $request->meta_keywords;
        $post->tags                     = $request->tags;
        $post->meta_description         = $request->meta_description;
        $post->language                 = $request->language;
        // $post->category_id              = $request->category_id;
        // $post->sub_category_id          = $request->sub_category_id;
        $post->image_id                 = $request->image_id;
        $post->banner_image_id          = $request->banner_image_id;
        $post->resp_banner_image_id     = $request->resp_banner_image_id;
        
        if($type == 'video'):
            if($request->video_url_type != null){
                Validator::make($request->all(), [
                    'video_thumbnail_id' => 'required'
                ])->validate();
            }
            $post->post_type            = 'video';
            $post->video_id             = $request->video_id;
            $post->video_url_type       = $request->video_url_type;
            $post->video_url            = $request->video_url;
            $post->video_thumbnail_id   = $request->video_thumbnail_id;

        elseif($type == 'audio'):

            Validator::make($request->all(), [
                'audio' => 'required'
            ])->validate();

            $post->post_type            = 'audio';
            $post->audio()->attach($request->audio_id);
        else:
            $post->post_type            = 'article';
        endif;

        if($request->status == 2) :
            $post->status           = 0;
            $post->scheduled        = 1;
            $post->scheduled_date   = Carbon::parse($request->scheduled_date);
        else :
            $post->status           = $request->status;
        endif;

        if(isset($request->scheduled)):
            $post->scheduled=1;
        endif;

        $post->contents = $request->new_content;

        $post->save();

        // return $request;

        if(isset($post->id))
        {
            $this->savePostCategories($request, $post, false);
        }

        if($type == 'audio'):
            $post->audio()->attach($request->audio);
        endif;

        Cache::forget('primarySectionPosts');
        Cache::forget('primarySectionPostsAuth');
        Cache::forget('sliderPostsAuth');
        Cache::forget('sliderPosts');

        Cache::forget('sideWidgets');
        Cache::forget('headerWidgets');
        Cache::forget('footerWidgets');

        Cache::forget('categorySections');
        Cache::forget('totalPostCount');
        Cache::forget('latest_posts');

        Cache::forget('breakingNewss');
        Cache::forget('breakingNewssAuth');
        Cache::forget('lastPost');
        Cache::forget('menuDetails');
        Cache::forget('primary_menu');

        return redirect()->back()->with('success',__('successfully_added'));
    }

  
    public function fetchCategory(Request $request)
    {
        if(Sentinel::getUser()->roles->first()->slug=='xhinua-editor')
        {
            $select         = $request->get('select');
            $value          = $request->get('value');
            $data           = Category::where('language', $value)->whereIn('id',[8,22])
                            ->whereNotIn('category_name', ['Photos','Gallery','Videos','تصاویر','ویڈیوز'])
                            ->get();
        }elseif(Sentinel::getUser()->roles->first()->slug=='inpwealth-editor'){
                $select         = $request->get('select');
                $value          = $request->get('value');
                $data           = Category::where('language', $value)->whereIn('id',[9,24])
                                ->whereNotIn('category_name', ['Photos','Gallery','Videos','تصاویر','ویڈیوز'])
                                ->get();
        }else{
            $select         = $request->get('select');
            $value          = $request->get('value');
            $data           = Category::where('language', $value)
                            ->whereNotIn('category_name', ['Photos','Gallery','Videos','تصاویر','ویڈیوز'])
                            ->get();

        }
        $output         = '';
        // $output         = '<option value="">' . __('select_category') . '</option>';
        foreach ($data as $row) :
            $output     .= '<option value="' . $row->id . '">' . $row->category_name . '</option>';
        endforeach;
        echo $output;
    }
    public function fetchSubcategory(Request $request)
    {
        $select         = $request->get('select');
        $value          = $request->get('value');
        $data           = SubCategory::where('category_id', $value)->whereNotIn('sub_categories.id', ['7','8','52','53','55','48','49'])->get();
        // $output         = '';
        $output         = '<option value="">' . __('select_sub_category') . '</option>';
        foreach ($data as $row) :
            $output     .= '<option value="' . $row->id . '">'.$row->category->category_name .'-'.$row->sub_category_name . '</option>';
        endforeach;
        echo $output;
    }
    public function fetch_Subcategory(Request $request)
    {
        $select         = $request->get('select');
        $value          = $request->get('value');
        $data           = SubCategory::where('category_id', $value)->whereNotIn('sub_categories.id', ['7','8','52','53','55','48','49'])->get();
        // $output         = '';
        $output         = '<option value="">' . __('select_sub_category') . '</option>';
        foreach ($data as $row) :
            $output     .= '<option value="' . $row->id . '">'.$row->sub_category_name . '</option>';
        endforeach;
        echo $output;
    }
    public function slider()
    {
         $posts     = Post::orderBy('id','desc')->where('posts.slider',1)->with('image','category','subCategory','user')->paginate('15');

        return view('post::slider_posts',compact('posts'));
    }

    public function featuredPosts(){
        if(Sentinel::getUser()->roles->first()->slug=='xhinua-editor')
        {
            $posts = Post::with('image','video','category','subCategory','user')->select("posts.*")
            ->distinct()
            ->where('user_id',Sentinel::getUser()->id)
            ->join('post_category', function($join)
            {
                $join->on("posts.id", "=","post_category.post_id")
                ->where(function ($q){
                    $q->whereIn('post_category.category_id',[8,22]);
                });
            })->orderBy('id','desc')->where('posts.featured',1)
            ->paginate('15');
            return view('post::featured_posts',compact('posts'));
        }
        elseif(Sentinel::getUser()->roles->first()->slug=='inpwealth-editor')
        {
            $posts = Post::with('image','video','category','subCategory','user')->select("posts.*")
            ->distinct()
            ->where('user_id',Sentinel::getUser()->id)
            ->join('post_category', function($join)
            {
                $join->on("posts.id", "=","post_category.post_id")
                ->where(function ($q){
                    $q->whereIn('post_category.category_id',[9,24]);
                });

            })->orderBy('id','desc')->where('posts.featured',1)
            ->paginate('15');
            return view('post::featured_posts',compact('posts'));
        }
        else{
            $posts     = Post::orderBy('id','desc')->where('posts.featured',1)->with('image','category','subCategory','user')->paginate('15');

            return view('post::featured_posts',compact('posts'));
        }
            
    }

    public function breakingPosts(){
         $posts     = Post::orderBy('id','desc')->where('posts.breaking',1)->with('image','category','subCategory','user')->paginate('15');

        return view('post::breaking_posts',compact('posts'));
    }

    public function recommendedPosts(){
         $posts     = Post::orderBy('id','desc')->where('posts.recommended',1)->with('image','category','subCategory','user')->paginate('15');

        return view('post::recommended_posts',compact('posts'));
    }

    public function editorPicksPosts(){
         $posts     = Post::orderBy('id','desc')->where('posts.editor_picks',1)->with('image','category','subCategory','user')->paginate('15');

        return view('post::editor_picks',compact('posts'));
    }

    public function pendingPosts(){
         $posts     = Post::orderBy('id','desc')->where('posts.status',0)->with('image','category','subCategory','user')->paginate('15');
        return view('post::pending_posts',compact('posts'));
    }

    public function submittedPosts(){
         $posts     = Post::orderBy('id','desc')->where('posts.submitted',1)->with('image','category','subCategory','user')->paginate('15');

        return view('post::submitted_posts',compact('posts'));
    }

    public function editPost($type,$id){
        $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $post           = Post::where('id',$id)->with(['image','bannerImage','video','videoThumbnail','category','subCategory'])->first();
        if(Sentinel::getUser()->roles->first()->slug=='xhinua-editor')
        {
            $categories     = Category::where('language',$post->language)
            ->whereIn('id',[8,22])
            ->whereNotIn('category_name', ['Photos','Gallery','Videos','تصاویر','ویڈیوز'])
            ->get(['id', 'category_name as text']);
            
        }elseif(Sentinel::getUser()->roles->first()->slug=='inpwealth-editor'){
            $categories     = Category::where('language',$post->language)
            ->whereIn('id',[9,24])
            ->whereNotIn('category_name', ['Photos','Gallery','Videos','تصاویر','ویڈیوز'])
            ->get(['id', 'category_name as text']);
        }else{
            $categories     = Category::where('language',$post->language)
            ->whereNotIn('category_name', ['Photos','Gallery','Videos','تصاویر','ویڈیوز'])
            ->get(['id', 'category_name as text']);
        }
        $categories->map(function($item) use ($post) {
            if(in_array($item->id, $post->postCategory->pluck('category_id')->toArray())){
                $item['selected'] = true;
            }
        });

        $categories     = $categories->toJson();

        $ads            = Ad::orderBy('id', 'desc')->get();

        $subCategories  = [];
        if($post->postCategory && $post->postCategory->pluck('category_id')->toArray()){
            $subCategories  = SubCategory::join('categories','categories.id','category_id')
                ->whereNotIn('sub_categories.slug', ['xinhua-photo-bank','globalink','شنہوا-فوٹو-بینک','عالمی-لنک'])
                ->whereIN('sub_categories.category_id',$post->postCategory->pluck('category_id')->toArray())
                ->get(['sub_categories.id','sub_category_name','category_name']);
            $subCategories->map(function($item) use ($post) {
                $item['text'] = $item->category_name.'-'.$item->sub_category_name;
                if(in_array($item->id, $post->postCategory->pluck('sub_category_id')->toArray())){
                    $item['selected'] = true;
                }
                unset($item->category_name,$item->sub_category_name);
            });
            $subCategories     = $subCategories->toJson();
        }

        $post_contents = [];
        if(!blank($post->contents)):
            foreach($post->contents as $key=>$content){
                $content_type = array_keys($content);
                //$post_contents[] = $type[0];
                foreach($content as $value){

                    $abc = [];
                    foreach($value as $key => $item){

                        if($key == 'image_id' && $key != ""){

                            $image = galleryImage::find($item);
                            $abc[] = [$key => $item, 'image' => $image];

                        }elseif($key == 'video_thumbnail_id' && $key != ""){

                            $image = galleryImage::find($item);
                            $abc[] = [$key => $item, 'video_thumbnail' => $image];

                        }elseif($key == 'video_id' && $key != ""){

                            $video = Video::find($item);
                            $abc[] = [$key => $item, 'video' => $video];
                        }else{
                            $abc[] = [$key => $item];
                        }
                    }
                    $post_contents[] =[$content_type[0] => $abc];
                }
            }
        endif;

        $countImage  = galleryImage::count();
        $countAudio  = Audio::count();
        $countVideo  = Video::count();


        if($type == 'article') :
            return view('post::article_edit',compact('post','categories','subCategories','activeLang', 'countImage','countVideo', 'post_contents', 'ads'));
        elseif($type == 'video'):
            return view('post::video_post_edit',compact('post','categories','subCategories','activeLang', 'countImage', 'countVideo', 'post_contents', 'ads'));
        elseif($type == 'audio'):
            return view('post::audio_post_edit',compact('post','categories','subCategories','activeLang', 'countImage', 'countAudio', 'countVideo', 'post_contents', 'ads'));
        elseif($type == 'trivia-quiz'):
            $post           = Post::where('id',$id)->with(['image','video','videoThumbnail','category','subCategory','quizResults'])->first();
            $quiz_questions = QuizQuestion::with('quizAnswers')->where('post_id', $id)->get();
        //            dd($quiz_questions);
            return view('post::trivia_quiz_edit',compact('post','categories','subCategories','activeLang', 'countImage', 'countAudio', 'countVideo', 'post_contents','quiz_questions'));
        elseif($type == 'personality-quiz'):
            $post           = Post::where('id',$id)->with(['image','video','videoThumbnail','category','subCategory','quizResults'])->first();
            $quiz_questions = QuizQuestion::with('quizAnswers')->where('post_id', $id)->get();
        //            dd($quiz_questions);
            return view('post::personality_quiz_edit',compact('post','categories','subCategories','activeLang', 'countImage', 'countAudio', 'countVideo', 'post_contents','quiz_questions'));

        endif;
    }
    public function updatePost(Request $request,$type,$id){

        // dd($id);
        // return $request;
        Validator::make($request->all(), [
            'title'             => 'required|min:2',
            'content'           => 'required',
            'language'          => 'required',
            'category_id'       => 'required',
            // 'audio'             => 'required',
            'slug'              => "nullable|min:2|unique:posts,slug,{$id}",
            'duration'          => 'nullable',

            ])->validate();


        if(isset($request->featured))
        {
            Validator::make($request->all(), [
                'banner_image_id' => 'sometimes',
            ])->validate();
        }

        $post           = Post::find($id);
        $post->title    = $request->title;


        $audioFile = $request->file('audio');
        if ($audioFile) {
        $directory = 'audios/';
        $audioNameOriginal = date('YmdHis') . "_original_audio" . rand(1, 50);
        $audioFile->move($directory, $audioNameOriginal . '.' . $audioFile->getClientOriginalExtension());
        $post->audio = $directory . $audioNameOriginal . '.' . $audioFile->getClientOriginalExtension();
        }

        if ($request->slug != null) :
            $post->slug = $request->slug;
        else :
            $post->slug = $this->make_slug($request->title);
        endif;

        $post->content      = $request->content;
        $post->visibility   = $request->visibility;
        $post->layout       = $request->layout;

        if(isset($request->featured)):
            $post->featured = 1;
        else :
            $post->featured = 0;
        endif;

        if(isset($request->breaking)):
            $post->breaking = 1;
        else :
            $post->breaking = 0;
        endif;

        if(isset($request->slider)):
            $post->slider   = 1;
        else :
            $post->slider   = 0;
         endif;

        if(isset($request->recommended)):
            $post->recommended  = 1;
        else :
            $post->recommended  = 0;
        endif;

        if(isset($request->editor_picks)):
            $post->editor_picks  = 1;
        else :
            $post->editor_picks  = 0;
        endif;

        if(isset($request->auth_required)):
            $post->auth_required=1;

        else :
            $post->auth_required=0;
        endif;

        // if(isset($request->duration))
        // {
            // $previousScheduledTime = Carbon::parse($post->duration)->format('Y-m-d H:i:s');
            // $existingTime = Carbon::parse($request->duration)->format('Y-m-d H:i:s');

            // // if($previousScheduledTime != $existingTime)
            // // {
            // //     $post->duration                 = $previousScheduledTime;
            // // }
        // }
        // else{
        //     $post->duration=$post->duration;
        // }
        $post->duration                 = $request->duration;
        $post->order                    = $request->order;
        $post->meta_title               = $request->meta_title;
        $post->meta_keywords            = $request->meta_keywords;
        $post->tags                     = $request->tags;
        $post->meta_description         = $request->meta_description;
        $post->language                 = $request->language;
        $post->category_id              = $request->category_id;
        $post->sub_category_id          = $request->sub_category_id;
        $post->image_id                 = $request->image_id;
        $post->banner_image_id          = $request->banner_image_id;

        if(isset($request->video_id)):
            $post->video_id     = $request->video_id;
        endif;

        if(isset($request->video_url_type)):
            $post->video_url_type    = $request->video_url_type;
        endif;

        if(isset($request->video_url)):
            $post->video_url=$request->video_url;
        endif;
        if(isset($request->video_thumbnail_id)):
            $post->video_thumbnail_id  = $request->video_thumbnail_id;
        endif;

        if($type == 'audio'):

            Validator::make($request->all(), [
                'audio' => 'required'
            ])->validate();

            $post->audio()->detach();
            $post->audio()->attach($request->audio);

        endif;

        if($request->status == 2) :
            $post->status   = 0;
            $post->scheduled= 1;
            $post->scheduled_date=Carbon::parse($request->scheduled_date);
        else :

            $post->status=$request->status;
        endif;

        if(isset($request->scheduled)):
            $post->scheduled=1;
        endif;

        $post->contents = $request->new_content;

        $post->save();

        if(isset($post->id))
        {
            $this->savePostCategories($request, $post, true);
        }

        Cache::forget('primarySectionPosts');
        Cache::forget('primarySectionPostsAuth');
        Cache::forget('sliderPostsAuth');
        Cache::forget('sliderPosts');

        Cache::forget('sideWidgets');
        Cache::forget('headerWidgets');
        Cache::forget('footerWidgets');

        Cache::forget('categorySections');
        Cache::forget('totalPostCount');
        Cache::forget('latest_posts');

        Cache::forget('breakingNewss');
        Cache::forget('breakingNewssAuth');
        Cache::forget('lastPost');
        Cache::forget('menuDetails');
        Cache::forget('primary_menu');

        return redirect()->back()->with('success',__('successfully_updated'));
    }
    public function removePostFrom(Request $request){
        if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
            $data['status']     = "error";
            $data['message']    =  __('You are not allowed to add/modify in demo mode.');

            echo json_encode($data);
            exit();
        endif;
        $feature        = $request->feature;
        $post           = Post::find($request->post_id);
        $post->$feature = 0;

        Cache::forget('primarySectionPosts');
        Cache::forget('primarySectionPostsAuth');
        Cache::forget('sliderPostsAuth');
        Cache::forget('sliderPosts');

        Cache::forget('sideWidgets');
        Cache::forget('headerWidgets');
        Cache::forget('footerWidgets');

        Cache::forget('categorySections');
        Cache::forget('totalPostCount');
        Cache::forget('latest_posts');

        Cache::forget('breakingNewss');
        Cache::forget('breakingNewssAuth');

        $post->save();

        $data['status']     = "success";
        $data['message']    =  __('successfully_updated');

        echo json_encode($data);

        // return redirect()->back()->with('success',__('successfully_updated'));
    }

    public function addPostTo(Request $request){
        if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
            $data['status']     = "error";
            $data['message']    =  __('You are not allowed to add/modify in demo mode.');

            echo json_encode($data);
            exit();
        endif;
        $feature            = $request->feature;
        $post               = Post::find($request->post_id);

        $post->$feature     = 1;

        $post->save();

        Cache::forget('primarySectionPosts');
        Cache::forget('primarySectionPostsAuth');
        Cache::forget('sliderPostsAuth');
        Cache::forget('sliderPosts');

        Cache::forget('sideWidgets');
        Cache::forget('headerWidgets');
        Cache::forget('footerWidgets');

        Cache::forget('categorySections');
        Cache::forget('totalPostCount');
        Cache::forget('latest_posts');

        Cache::forget('breakingNewss');
        Cache::forget('breakingNewssAuth');

        $data['status']     = "success";
        $data['message']    =  __('successfully_updated');

        echo json_encode($data);
    }

    public function updateSliderOrder(Request $request){
        if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
            return redirect()->back()->with('error', __('You are not allowed to add/modify in demo mode.'));
        endif;

        for($i=0;$i<count($request->post_id);$i++):
            $post               =   Post::find($request->post_id[$i]);
            $post->slider_order = $request->order[$i];
            $post->save();
        endfor;

        Cache::forget('sliderPostsAuth');
        Cache::forget('sliderPosts');

        return redirect()->back()->with('success',__('successfully_updated'));
    }
    public function updateFeaturedOrder(Request $request){
        if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
            return redirect()->back()->with('error', __('You are not allowed to add/modify in demo mode.'));
        endif;

        for($i=0;$i<count($request->post_id);$i++):
            $post                   = Post::find($request->post_id[$i]);
            $post->featured_order   = $request->order[$i];
            $post->save();
        endfor;

        return redirect()->back()->with('success',__('successfully_updated'));
    }
    public function updateBreakingOrder(Request $request){
        if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
            return redirect()->back()->with('error', __('You are not allowed to add/modify in demo mode.'));
        endif;

        for($i=0;$i<count($request->post_id);$i++){
            $post                   = Post::find($request->post_id[$i]);
            $post->breaking_order   = $request->order[$i];
            $post->save();
        }

        Cache::forget('breakingNewss');
        Cache::forget('breakingNewssAuth');

        return redirect()->back()->with('success',__('successfully_updated'));
    }
    public function updateRecommendedOrder(Request $request){
        if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
            return redirect()->back()->with('error', __('You are not allowed to add/modify in demo mode.'));
        endif;
        for($i=0;$i<count($request->post_id);$i++){
            $post                   = Post::find($request->post_id[$i]);
            $post->recommended_order= $request->order[$i];
            $post->save();
        }

        return redirect()->back()->with('success',__('successfully_updated'));
    }

    public function updateEditorPicksOrder(Request $request){
        if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
            return redirect()->back()->with('error', __('You are not allowed to add/modify in demo mode.'));
        endif;

        for($i=0;$i<count($request->post_id);$i++):
            $post                   = Post::find($request->post_id[$i]);
            $post->editor_picks_order   = $request->order[$i];
            $post->save();
        endfor;

        return redirect()->back()->with('success',__('successfully_updated'));
    }

    public function createVideoPost(){
        $categories         = Category::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        $subCategories      = SubCategory::all();
        $activeLang         = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $countImage         = galleryImage::count();
        $countVideo         = Video::count();

        return view('post::video_post_create',compact('categories', 'subCategories', 'activeLang', 'countImage', 'countVideo'));
    }

    public function createAudioPost(){
        $categories         = Category::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        $subCategories      = SubCategory::all();
        $activeLang         = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $countImage         = galleryImage::count();
        $countAudio         = Audio::count();
        $countVideo         = Video::count();

        return view('post::audio_post_create',compact('categories', 'subCategories', 'activeLang', 'countImage', 'countAudio', 'countVideo'));
    }

    public function createTriviaQuiz()
    {
        $categories     = Category::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        $subCategories  = SubCategory::all();
        $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $countImage     = galleryImage::count();
        $countVideo     = Video::count();

        return view('post::trivia_quiz_create',compact('categories', 'subCategories', 'activeLang', 'countImage', 'countVideo'));
    }

    public function createPersonalityQuiz()
    {
        $categories     = Category::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        $subCategories  = SubCategory::all();
        $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $countImage     = galleryImage::count();
        $countVideo     = Video::count();

        return view('post::personality_quiz_create',compact('categories', 'subCategories', 'activeLang', 'countImage', 'countVideo'));
    }

    public function filterPost(Request $request){
        
        $categories         = Category::all();
        if($request->category_id == null):
        $subCategories  = array();
        else:
            $subCategories  = SubCategory::where('category_id', $request->category_id)->whereNotIn('sub_categories.slug', ['xinhua-photo-bank','globalink','شنہوا-فوٹو-بینک','عالمی-لنک'])->get();
        endif;
        $activeLang         = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        // $search_query       = $request;

        $search_query = $request->all();

            $posts = Post::select("posts.*")
            ->distinct()
            ->join('post_category', function($join) use ($request)
            {
                $join->on("posts.id", "=","post_category.post_id")
                ->when($request->input('category_id'), function ($q) use ($request){
                    $q->where('post_category.category_id','=',$request->category_id);
                });

            })
            ->when($request->input('sub_category_id'), function ($q) use ($request){
                $q->where('post_category.sub_category_id',$request->sub_category_id);
            })
            ->when($request->input('search_key'), function ($q) use ($request){
                if(is_numeric($request->search_key))
                {
                    $q->where('posts.id',$request->search_key);
                }else{
                    $q->where('posts.title','like','%' . $request->search_key .'%');
                } 
            })
            ->when($request->input('language'), function ($q) use ($request){
                $q->where('posts.language',$request->language);
            })
            ->orderBy('id','DESC')
            ->paginate('15');
            // $posts = Post::when($request->input('language'), function ($q) use ($request){
            //     $q->where('language',$request->language);
            // })->when($request->input('search_key'), function ($q) use ($request){
            //     if(is_numeric($request->search_key))
            //     {
            //         $q->where('id',$request->search_key);
            //     }else{
            //         $q->where('title','like','%' . $request->search_key .'%');
            //     } 
            // })->when($request->input('category_id'), function ($q) use ($request){
            //     $q->wherehas('postCategory',function ($query) use ($request){
            //         $query->where('category_id',$request->category_id);
            //     });
            // })->when($request->input('sub_category_id'), function ($q) use ($request){
            //     $q->wherehas('postCategory',function ($query) use ($request){
            //         $query->where('sub_category_id',$request->sub_category_id);
            //     });
            // })->paginate('15')
                // ->where('post_type', 'like', '%' . $request->post_type .'%')
                // ->where('id', $request->post_key)
                // ->where('category_id', 'like', '%' . $request->category_id .'%')
                // ->where('sub_category_id', 'like', '%' . $request->sub_category_id .'%')
                // ->where('title', 'like', '%' . $request->search_key .'%')
                // ->orderBy('id','desc')
                // ->with('image','video','category','subCategory','user')
                // ->paginate('15');
                // return $search_query;

        // $posts = PostCategory::with(['post','category'])
        // ->wherehas('post',function($query) use($request){
        //     // $query->where('post_type', 'like', '%' . $request->post_type .'%')
        //     // ->orwhere('title', 'like', '%' . $request->search_key .'%')
        //     // // ->where('language', 'like', '%' . $request->language .'%')
        //     // // ->orderBy('id','desc')
        //     // // ->with('image','video','category','subCategory','user')
        //     // ->orderBy('created_at','asc');
        // })
        // ->where('post_id',$request->post_key)
        // ->where('category_id', 'like', '%' . $request->category_id .'%')
        // ->where('sub_category_id', 'like', '%' . $request->sub_category_id .'%')
        // ->paginate('15');

        // dd($posts);

        return view('post::index',compact('posts','categories','activeLang','search_query','subCategories'));

    }

    private function make_slug($string, $delimiter = '-') {

        $string = preg_replace("/[~`{}.'\"\!\@\#\$\%\^\&\*\(\)\_\=\+\/\?\>\<\,\[\]\:\;\|\\\]/", "", $string);

        $string = preg_replace("/[\/_|+ -]+/", $delimiter, $string);
        $result = mb_strtolower($string);

        if ($result):
            return $result;
        else:
            return $string;
        endif;
    }

    public function savePostCategories($request, $post, $delete=false)
    {
        if($delete){
            $post_category    = new PostCategory;
            $post_category->where('post_id',$post->id)->delete();
        }

        if(isset($request->category_id))
        {
            foreach($request->category_id as $rows)
            {
                $category = Category::where('id',$rows)->with(['subCategory'])->first();

                $post_category    = new PostCategory;
                if(isset($request->sub_category_id) && @count($category->subCategory) > 0)
                {
                    $data = [];
                    foreach($request->sub_category_id as $sub_rows)
                    {
                        if(in_array($sub_rows,$category->subCategory->pluck('id')->toArray())){
                            $data[] = [
                                'post_id' => $post->id,
                                'category_id' => $category->id,
                                'sub_category_id' => $sub_rows,
                            ];
                        }
                    }
                    PostCategory::insert($data);
                }
                else{
                    $post_category->post_id         =   $post->id;
                    $post_category->category_id     =   $category->id;
                    $post_category->sub_category_id =   NULL;
                    $post_category->save();

                }
            }
        }
    }

    public function removePost($id, Request $request)
    {
        $data = ['status' => NULL, 'message' => NULL];
        
        $post = Post::find($id);

        if(isset($post->id))
        {
            
            $agent = new Agent();
            $userId = $request->user()->id;
            $userName = $request->user()->name;
            $userEmail = $request->user()->email;
            $ipAddress = request()->ip();
            $userAgent = request()->userAgent();
            $timestamp = now();
            $os = $agent->platform();
            $osVersion = $agent->version($os);
            $browser = $agent->browser(); 
            $browserVersion = $agent->version($browser);
            $deviceType = $agent->device(); 
            $isMobile = $agent->isMobile(); 
            $isTablet = $agent->isTablet(); 
            $isDesktop = $agent->isDesktop();

            FacadesDB::table('deleted_posts')->insert([
                'post_id' => $post->id,
                'title' => $post->title,
                'content' => $post->content,  
                'deleted_by' => $userId, 
            ]);


            Log::channel('deleted_posts')->info('Post Deleted', [
                'post_id' => $post->id,
                'title' => $post->title,
                'deleted_by' => $userId,
                'deleted_by_name' => $userName,
                'deleted_by_email' => $userEmail,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'timestamp' => $timestamp,
                'device_type' => $deviceType,
                'is_mobile' => $isMobile,
                'is_tablet' => $isTablet,
                'is_desktop' => $isDesktop,
                'os' => $os,
                'os_version' => $osVersion,
                'browser' => $browser,
                'browser_version' => $browserVersion,
            ]);

            $post->postCategory->each->delete();

            $post->delete();

            $data['status']     = "success";
            $data['message']    = __('successfully_deleted');
        }
        else{
            $data['status']     = "error";
            $data['message']    = __('not_found');
        }
        return $data;
    }
    // public function removePost($id)
    // {
    //     $data = ['status' => NULL, 'message' => NULL];
        
    //     $post = Post::find($id);

    //     if(isset($post->id))
    //     {
    //         $post->postCategory->each->delete();

    //         $post->delete();

    //         $data['status']     = "success";
    //         $data['message']    = __('successfully_deleted');
    //     }
    //     else{
    //         $data['status']     = "error";
    //         $data['message']    = __('not_found');
    //     }
    //     return $data;
    // }
    public function upload(Request $request){

        $fileName=$request->file('file')->getClientOriginalName();
        $path=$request->file('file')->storeAs('uploads', $fileName, 'public');

        $org_path = asset('storage/'.$path);

        return response()->json(['location'=>$org_path]); 
        
        /*$imgpath = request()->file('file')->store('uploads', 'public'); 
        return response()->json(['location' => "/storage/$imgpath"]);*/

    }
    public function filterConditionalArray($array)
    {
        $title = "";

        foreach ($array as $key => $value) 
        {
            if($value == "0")
            {
                unset($array[$key]);
            }
            else
            {
                $title.=ucwords($value).' ';
            }
       }
       return [$array,$title];
    }
}
