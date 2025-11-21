<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;
use Modules\Ads\Entities\AdLocation;
use Modules\Appearance\Entities\ThemeSection;
use Modules\Post\Entities\Post;
use LaravelLocalization;
use App\VisitorTracker;
use Illuminate\Support\Facades\Input;
use Sentinel;
use DB;
use Crypt;
use Modules\Post\Entities\Category;
use File;
use Modules\Gallery\Entities\Album;
use Modules\Gallery\Entities\GalleryVideo;
use Modules\Contact\Entities\ContactUs;
use Modules\Contact\Entities\AboutUs;
use Stevebauman\Location\Facades\Location;
use GNAHotelSolutions\Weather\Weather;
use Phpfastcache\Helper\Psr16Adapter;
use Modules\Contact\Entities\TermsConditions;
use Modules\Gallery\Entities\GalleryImage;
use Modules\Gallery\Entities\Image;
use Modules\Post\Entities\RssFeed;
use Illuminate\Support\Facades\Mail;
use App\ContactUsForm;
use App\Mail\ContactUs as ContactMail;
use Validator;
use Modules\Setting\Entities\Setting;
use Carbon\Carbon;
use Twitter;
use Facebook;
use Illuminate\Support\Facades\Config;
use Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Redirect;
use Session;
use App\PostCategory;
use GuzzleHttp\Client;
use Modules\Gallery\Entities\Audio;
use Modules\Post\Entities\SubCategory;
use Modules\Language\Entities\Language;
class HomeController extends Controller
{
    
    public function home()
    {
      
       $weather = new Weather();
	
        $primarySection  = Cache::rememberForever('primarySection', function (){ 
            return ThemeSection::where('is_primary', 1)->first();});

        $language = LaravelLocalization::setLocale() ?? settingHelper('default_language');

        if (Sentinel::check()):

            if (!View::exists('site.website.'.$language.'.logged.widgets')):
                $this->widgetsSection($language);
            endif;

            if($primarySection->status == 1):

                $primarySectionPosts    = Cache::remember('primarySectionPostsAuth', $seconds = 1200, function () {
                    return Post::with(['category', 'image', 'user'])
                        ->where('visibility', 1)
                        ->where('status', 1)
                        ->where('slider', '!=', 1)
                        ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                        ->orderBy('id', 'desc')
                        ->limit(10)->get();
                });
            else:

                $primarySectionPosts = [];

            endif;

            $sliderPosts            = Cache::remember('sliderPostsAuth', $seconds = 1200, function () {
                return  Post::with(['category', 'image', 'user'])
                    ->where('visibility', 1)
                    ->where('slider', 1)
                    ->where('status', 1)
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->orderBy('id', 'desc')
                    ->limit(5)->get();
            });

            $categorySections       = Cache::remember('categorySectionsAuth', $seconds = 1200, function () {
                return ThemeSection::with('ad')
                    ->with(['category'])
                    ->where('is_primary', '<>', 1)->orderBy('order', 'ASC')
                    ->where(function ($query) {
                        $query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->orWhere('language', null);
                    })
                    ->get();
            });

            $categorySections->each(function($section){
                $section->load('post');
            });

            $video_posts     = Cache::remember('video_postsAuth', $seconds = 1200, function () {
                return Post::with('category', 'image', 'user')
                    ->where('post_type', 'video')
                    ->where('visibility', 1)
                    ->where('status', 1)
                    ->orderBy('id', 'desc')
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->limit(8)
                    ->get();
            });

            $latest_posts       = Cache::remember('latest_postsAuth', $seconds = 1200, function () {
                return Post::with('category', 'image', 'user')
                    ->where('visibility', 1)
                    ->where('status', 1)
                    ->orderBy('id', 'desc')
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->limit(6)
                    ->get();
            });

            $totalPostCount     = Cache::remember('totalPostCountAuth', $seconds = 1200, function () {
                return Post::where('visibility', 1)
                    ->where('status', 1)
                    ->orderBy('id', 'desc')
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->count();
            });

        else:
            if($primarySection->status == 1):

                $primarySectionPosts    = Cache::remember('primarySectionPosts', $seconds = 1200, function () {
                    return Post::with(['category', 'image', 'user'])
                        ->where('visibility', 1)
                        ->where('status', 1)
                        ->where('slider', '!=', 1)
                        ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                        ->orderBy('id', 'desc')
                        ->when(Sentinel::check() == false, function ($query) {
                            $query->where('auth_required', 0);
                        })
                        ->limit(10)->get();
                });
            else:

                $primarySectionPosts = [];

            endif;
            $sliderPosts  = Cache::remember('sliderPosts', $seconds = 1200, function () {
                return  Post::with(['category', 'image', 'user'])
                    ->where('visibility', 1)
                    ->where('slider', 1)
                    ->where('status', 1)
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->when(Sentinel::check() == false, function ($query) {
                        $query->where('auth_required', 0);
                    })
                    ->orderBy('id', 'desc')
                    ->limit(5)->get();
            });

            $categorySections       = Cache::remember('categorySections', $seconds = 1200, function () {
                return ThemeSection::with('ad')
                    ->with(['category'])
                    ->where('is_primary', '<>', 1)->orderBy('order', 'ASC')
                    ->where(function ($query) {
                        $query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->orWhere('language', null);
                    })
                    ->get();
            });

            $categorySections->each(function($section){
                $section->load('post');
            });

            $video_posts     = Cache::remember('video_posts', $seconds = 1200, function () {
                return Post::with('category', 'image', 'user')
                    ->where('post_type', 'video')
                    ->where('visibility', 1)
                    ->where('status', 1)
                    ->when(Sentinel::check() == false, function ($query) {
                        $query->where('auth_required', 0);
                    })
                    ->orderBy('id', 'desc')
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->limit(8)
                    ->get();
            });

            $latest_posts       = Cache::remember('latest_posts', $seconds = 1200, function () {
                return Post::with('category', 'image', 'user')
                    ->where('visibility', 1)
                    ->where('status', 1)
                    ->when(Sentinel::check() == false, function ($query) {
                        $query->where('auth_required', 0);
                    })
                    ->orderBy('id', 'desc')
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->limit(6)
                    ->get();
            });

            $totalPostCount     = Cache::remember('totalPostCount', $seconds = 1200, function () {
                return Post::where('visibility', 1)
                    ->where('status', 1)
                    ->when(Sentinel::check() == false, function ($query) {
                        $query->where('auth_required', 0);
                    })
                    ->orderBy('id', 'desc')
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->count();
            });

        endif;


        $tracker                 = new VisitorTracker();
        $tracker->page_type      = \App\Enums\VisitorPageType::HomePage;
        $tracker->url            = \Request::url();
        $tracker->source_url     = \url()->previous();
        $tracker->ip             = \Request()->ip();
        $tracker->agent_browser  = UserAgentBrowser(\Request()->header('User-Agent'));

        $tracker->save();

        // $excludedCategories = ["economy","culture","human-rights","xinhua-pakistan-service","pak-saudi-service","inp-wealthpk"];
        
        $excludedCategories = [7,8,9,10,11,12,13,22,24,25,26,32,33];

        // $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1'])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with('category')->whereHas('category', function ($query) use ($excludedCategories) {
        //     $query->whereNotIn('slug',$excludedCategories);
        // })->orderby('id','desc')->get();

        // $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1'])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with('postCategory')->whereHas('postCategory', function ($query) use ($excludedCategories) {
        //     $query->whereNotIn('category_id', $excludedCategories);
        // })->orderby('id','desc')->get();

		$featuredSliderPosts = PostCategory::with(['post', 'category'])
		->whereHas('post', function($query) {
			$query->where([
				'featured' => '1',
				'status' => 1,
				'slider' => '1',
				'visibility' => 1,
				'language' => LaravelLocalization::setLocale() ?? settingHelper('default_language')
			])
			->whereNotNull('banner_image_id')
			->whereNotNull('resp_banner_image_id');
		})
		->whereNotIn('category_id', $excludedCategories)
		->groupBy('post_id')
		->orderBy('post_id', 'desc')
		->limit(10)
		->get();
        // $featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
        //     $query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
        // })
        // ->whereNotIn('category_id', $excludedCategories)
        // ->groupBy('post_id')
        // ->orderBy('post_id','desc')
        // ->limit(10)
        // ->get();

        $allGalleryVideos = GalleryVideo::get();

        $galleryVideo = new GalleryVideo;
	
        // $galleryVideos = $galleryVideo->getYoutubeVideoDetail();

        $galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
        ->leftJoin('videos','videos.id','gallery_videos.video_id')
        ->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
        ->orderBy('gallery_videos.id', 'desc')
        ->take(6)
        ->get();
        // $galleryImages = GalleryImage::select('gallery_images.*','gallery_images.id AS main_id')->limit(6)->get();
        // $slug === "photos";

        // $category = Category::
        // where('slug', 'like', '%' . $slug . '%')->
        // where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

        $galleryImages = DB::table('sub_categories')
					->leftJoin("categories","categories.id","sub_categories.category_id")
					// ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
					// ->where('albums.slug',"LIKE",'%wealth%')
					->where('category_id',28)
					->select('sub_categories.*','categories.category_name')
                    ->limit(6)
					// ->orderBy('gallery_images.id', 'desc')
					->get();

        // $galleryImages = DB::table('sub_categories')
        //             ->leftJoin("categories","categories.id","sub_categories.category_id")
        //             // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
        //             // ->where('albums.slug',"LIKE",'%wealth%')
        //             ->where('category_id',27)
        //             ->select('sub_categories.*','categories.category_name')
        //             ->limit(6)
        //             // ->orderBy('gallery_images.id', 'desc')
        //             ->get();
            // dd($galleryImages);


        if( $language == 'en') {
            $category = Category::where('slug', 'like', '%videos%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
        } else {
            $category = Category::where('slug', 'like', '%ویڈیوز%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
        }
       
        $sub_category = SubCategory::where('category_id', $category->id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
       
        // TWITTER POSTS

        // try
        // {
        //     $response = Twitter::getUserTimeline(['screen_name' => 'thujohn', 'count' => 1, 'response_format' => 'json']);
        // }
        // catch (Exception $e)
        // {
        //     dd(Twitter::error());
        //     dd(Twitter::logs());
        // }
        // END TWITTER POSTS

        // INSTAGRAM POSTS

        // $instagram = \InstagramScraper\Instagram::withCredentials(new \GuzzleHttp\Client(), 'demosociallinks', 'admin@123456789', new Psr16Adapter('Files'));
        // $instagram->login();
        // $username = "sociallinks";
        // // $instalink =  https://www.instagram.com/web/search/topsearch/?query=demosociallinks;

        // // $account = $instagram->getAccountById('2259952819');

        // // dd($account->getUsername());

        // // $nonPrivateAccountMedias = $instagram->getAccountById('demosociallinks');

        // $nonPrivateAccountMedias = $instagram->getMediasFromFeed('samankhalid772',5);

        // dd($nonPrivateAccountMedias);
        // https://www.instagram.com/web/search/topsearch/?query=<username>

		// https://www.instagram.com/p/CcnSFgiN1L1rTGWvBhYj_EJLO1rVOG_CR9hSZo0
        // $instagram = new \InstagramScraper\Instagram(new \GuzzleHttp\Client());
        // $nonPrivateAccountMedias = $instagram->getMediasFromFeed('demosociallinks',5);
        // dd($nonPrivateAccountMedias[0]->getLink());

        // INSTAGRAM POST 
        
        $now = Carbon::now()->toDateTimeString();
        // ->whereTime('created_at','<',$now)->whereTime('duration','>',$now)
		// dd($now);
        // dd(Carbon::create($request->user()->timezone));

		$excludedSlugs = ['pak-saudi-service', 'پاک-سعودی-سروس', 'inp-wealthpk', 'آئی-این-پی-ویلتھ-پی-کے', 'xinhua-pakistan-service', 'شِنہوا-پاکستان-سروس'];

        $featuredCategories = Category::where('is_featured','1')
		->whereNotIn('slug', $excludedSlugs)
		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
		->orderBy('order','asc')
		->orderBy('created_at','asc')
		->get();

		// dd($featuredCategories);
		// $featuredPosts = Post::where('featured','1')->whereTime('created_at','<',$now)->whereTime('duration','>',$now)
        // ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
        // ->orderBy('id','desc')
        // ->limit(3)
        // ->get();

		//         $posts = Post::orderBy('id','desc')->get();
		//         dd($posts);
		// dd(Carbon::now()->toTimeString());

        // $featuredScheduledPosts = Post::where('featured','1')
        // ->whereDate('duration', Carbon::now()->toDateString())
        // ->whereTime('duration', '>=', Carbon::now()->toTimeString())
        // ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
        // ->orderBy('order','asc')
        // ->get();

        $featuredScheduledPostsAll = PostCategory::with(['post','category'])->whereHas('post', function ($query) {
            $query->where('featured','1')
            ->where('visibility', 1)
            ->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
            // ->whereTime('duration', '>=', Carbon::now()->toTimeString())
            ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
            ->orderBy('order','asc');
        })->orderBy('post_id','desc')->get();

        $featuredScheduledPostsIds = $featuredScheduledPostsAll->pluck('post_id')->toArray();
        // dd($featuredScheduledPosts,$featuredScheduledPostsIds);
        
        $breakingNews = Post::where('breaking','1')
        ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
        ->orderBy('id','desc')
        ->get();

        // dd($featuredPosts);
        $categories = Category::get();
		// dd($categories);
    
        // SOCIAL MEDIA CODE BY JUNAID

        //Facebook Graph API
	  //$fb = new Facebook\Facebook([
        //'app_id'     => Config::get("services.facebook.client_id"),
       //'app_secret' => Config::get("services.facebook.client_secret"),
        //'version'    => Config::get("services.facebook.version"),
        //]);

      //try {
        // Requires the "read_stream" permission
        //$response = $fb->get('/100364182696067/feed?fields=full_picture,permalink_url,created_time,story,message&limit=1' , 'EAAEZAk5Vs8uEBACicA2aRgI4PLBNLY7vvOAubcnbJJCzZCZCn0wqIq80AEoyyHoYBujO8BQGK0LHSmlpvp3QxdPxfIlZBg0GyITL8HAii96KKZCqQtaZCtXGOYN5NIdhpZBkZBZBc1LbFgMxQNu9RioKUEIT0mZA4q5LYfZBpwv1nshyXP4ZB03XIt2U');
      //} catch(Facebook\Exception\ResponseException $e) {
        // When Graph returns an error
       // echo 'Graph returned an error: ' . $e->getMessage();
        //exit;
      //} catch(Facebook\Exception\SDKException $e) {
        // When validation fails or other local issues
        //echo 'Facebook SDK returned an error: ' . $e->getMessage();
        //exit;
      //}

      // Page 1
      //$feedEdge = $response->getGraphEdge();
      //foreach ($feedEdge as $status) {
        //($status->asArray());
      //}
		$status = [];
      //Instagram Feed

		//   $instagram = \InstagramScraper\Instagram::withCredentials(new \GuzzleHttp\Client(), 'demosociallinks', 'admin@123456789', new Psr16Adapter('Files'));
		//   // $instagram = \InstagramScraper\Instagram::withCredentials(new \GuzzleHttp\Client(), env('INSTAGRAM_USERNAME'), env('INSTAGRAM_PASSWORD'), new Psr16Adapter('Files'));
		
		//   $instagram->login();
		//   $instagram->savesession();
		//   $Insta_feed  = $instagram->getFeed(1);
		
		//Youtube

		//    $API_Key    = env('YOUTUBE_API_KEY'); 

		//    $API_Key    = Config::get("services.youtube.youtube_api_id"); 
				
		//    $Channel_ID = 'UCyIz8xeaU78aR4WkJ0kv02g'; 
		//    $Max_Results = 1; 
		//    $apiData = file_get_contents("https://www.googleapis.com/youtube/v3/search?part=snippet&channelId=UCyIz8xeaU78aR4WkJ0kv02g&maxResults=1&order=date&type=video&key=".$API_Key); 
		//    $yt_data = json_decode($apiData);

        // END SOCIAL MEDIA
        // $logo = Setting::where('title', 'logo')->first(); 
        // $color1 = Setting::where('title', 'color1')->first();
        // $color2 = Setting::where('title', 'color2')->first();
        // $color3 = Setting::where('title', 'color3')->first();


			if( $language == 'en') {
				$slug = 'inp-wealthpk';
			} else {
				$slug = 'آئی-این-پی-ویلتھ-پی-کے';
			}
			// dd($slug);
			$category = Category::where('slug', $slug)->first();
			// dd($category);

			$locale  = Config::get('app.locale');

			// $language =  Language::where('code',$locale)->first();

			if(isset($category->id))
			{
				$id = $category->id;
			
				if(str_contains($slug, 'wealth') || str_contains($slug, 'دولت') || str_contains($slug,'ویلتھ'))
				{
					
					if( $language == 'en') {
						$category = Category::where('slug', 'like', '%wealth%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
					} else {
						$category = Category::where('slug', 'like', '%ویلتھ%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
					}
					// dd($category);
					// $category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
                   
					$otherPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
						$query->where(['status' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
					})
					->orderby('post_id','desc')
					->where('category_id',$category->id)
					->groupBy('post_id')

					->paginate('4');
	
					$galleryVideoWpk = new GalleryVideo;
						
					$galleryVideosWpk = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
					->leftJoin('videos','videos.id','gallery_videos.video_id')
					->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
					->where('gallery_videos.category_id', $category->id)
					->orderBy('gallery_videos.id','desc')
					->take(6)
					->get();
					// dd($slug);
					// $category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

					if( $language == 'en') {
						$category = Category::where('slug', 'like', '%wealth%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
					} else {
						$category = Category::where('slug', 'like', '%ویلتھ%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
					}

					$galleryImagesWpk = DB::table('sub_categories')
					->leftJoin("categories","categories.id","sub_categories.category_id")
					->where('category_id',$category->id)
					->whereNotIn('sub_categories.id', [63, 65, 66, 67]) // Exclude sub_categories with these IDs
					->select('sub_categories.*','categories.category_name')
					->take(6) // Limit the results to the last 4 images
					->get();

					$audios = DB::table('audio')->limit(6)->get();
	
				}
			}
        return view('site.pages.home', compact('categories','primarySection','primarySectionPosts', 'sliderPosts', 'categorySections','video_posts','totalPostCount','latest_posts','featuredSliderPosts','featuredCategories','galleryVideos','featuredScheduledPostsAll','breakingNews','status','featuredScheduledPostsIds','allGalleryVideos','galleryImages','sub_category','category','audios','galleryImagesWpk','galleryVideosWpk','galleryVideoWpk','otherPosts'));
    }


    // public function postByCategory($slug)
	// {
	// 	try {
	// 		$category = Category::where('slug', $slug)->first();

	// 		$locale  = Config::get('app.locale');

	// 		$language =  Language::where('code',$locale)->first();

	// 		if(isset($category->id))
	// 		{
	// 			$id = $category->id;
			
	// 			if(str_contains($slug, 'xinhua') || str_contains($slug, 'شِنہوا') || str_contains($slug, 'شنہوا'))
	// 			{
					
	// 				$xinhuaCategory = Category::where('slug', 'like', '%' .$slug. '%')->first();
	// 				$category_id = $xinhuaCategory->id;
					
	// 				// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1'])->with(['postCategory'])->whereHas('postCategory', function($query) use ($category_id){ 
	// 				// 	$query->where('category_id', $category_id);
	// 				//  })->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
	// 				$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
	// 					$query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
	// 				})
	// 				->where('category_id',$xinhuaCategory->id)
	// 				->groupBy('post_id')
	// 				->orderBy('id','DESC')
	// 				->limit(10)
	// 				->get();

	// 				$featuredSubCategories = SubCategory::where('category_id',$category_id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
	// 				$galleryVideos = GalleryVideo::where('video_url_type','=', 'mp4_url')->orWhereNull('video_url_type')->get();

	// 				// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
	// 				$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
	// 					return Post::select('id', 'slug', 'title','updated_at')->orderBy('created_at','desc')
	// 						->where('breaking',1)
	// 						->where('visibility', 1)
	// 						->where('status', 1)
	// 						->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 						->limit(10)->get();
	// 					});

	// 				// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id' => $xinhuaCategory->id])
	// 				// ->whereDate('duration', Carbon::now()->toDateString())
	// 				// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
	// 				// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 				// ->orderBy('order','asc')
	// 				// ->limit(3)
	// 				// ->get();

	// 				$featuredScheduledPostsAll = PostCategory::with(['post','category'])->whereHas('post', function ($query) {
	// 					$query->where('featured','1')
	// 					->where('visibility', 1)
	// 					->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
	// 					// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
	// 					->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 					->orderBy('order','asc');
	// 				})->where('category_id',$xinhuaCategory->id)
	// 				// ->groupBy('post_id')

	// 				->get();

	// 				$featuredScheduledPostsIds = $featuredScheduledPostsAll->pluck('post_id')->toArray();

	// 				$galleryImages = imagesGallery::whereHas('album',function($query){
	// 					$query->where('slug', 'like', '%' ."photo-bank". '%');
	// 				})->orderBy('id','desc')->get();

					
	// 				return view('site.partials.home.primary.style_2',compact('featuredSliderPosts','featuredSubCategories','galleryVideos','breakingNewss','featuredScheduledPostsAll','featuredScheduledPostsIds','galleryImages','language'));
	
	// 			}

	// 			// else if(str_contains($slug, 'saudi') || str_contains($slug, 'سعودی'))
	// 			// {

	// 			// 	$saudiCategory = Category::where('slug', 'like', '%' . $slug. '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
	
	// 			// 	$category_id = $saudiCategory->id;
	// 			// 	// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1'])->with(['postCategory'])->whereHas('postCategory', function($query) use ($category_id){ 
	// 			// 	// 	$query->where('category_id', $category_id);
	// 			// 	//  })->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
	
	// 			// 	$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
	// 			// 		$query->where(['featured'=>'1','status' => 1,'slider' =>'1'])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
	// 			// 	})
	// 			// 	->where('category_id',$saudiCategory->id)
	// 			// 	->groupBy('post_id')
	// 			// 	->orderby('created_at','desc')
	// 			// 	->get();

	// 			// 	$featuredSubCategories = SubCategory::with(['postCategory'])->where('category_id',$id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
	
	// 			// 	// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id' => $saudiCategory->id])
	// 			// 	// ->whereDate('duration', Carbon::now()->toDateString())
	// 			// 	// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
	// 			// 	// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 			// 	// ->orderBy('order','asc')
	// 			// 	// ->limit(3)
	// 			// 	// ->get();

	// 			// 	$featuredScheduledPosts = PostCategory::with(['post','category'])->whereHas('post', function ($query) {
	// 			// 		$query->where('featured','1')
	// 			// 		->whereDate('duration', Carbon::now()->toDateString())
	// 			// 		->whereTime('duration', '>=', Carbon::now()->toTimeString())
	// 			// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 			// 		->orderBy('order','asc');
	// 			// 	})->where(['category_id' => $saudiCategory->id])
	// 			// 	->limit(3)
	// 			// 	->get();


	// 			// 	$featuredScheduledPostsIds = $featuredScheduledPosts->pluck('post_id')->toArray();


	// 			// 	$galleryVideo = new GalleryVideo;
	
	// 			// 	// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
					
	// 			// 	$galleryVideos = GalleryVideo::get();

	// 			// 	$galleryImages = imagesGallery::get();


	// 			// 	$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
	// 			// 		return Post::select('id', 'slug', 'title','updated_at')->orderBy('created_at','desc')
	// 			// 			->where('breaking',1)
	// 			// 			->where('visibility', 1)
	// 			// 			->where('status', 1)
	// 			// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 			// 			->limit(10)->get();
	// 			// 		});

	// 			// 	return view('site.partials.home.primary.style_3',compact('featuredSliderPosts','featuredSubCategories','galleryVideos','breakingNewss','featuredScheduledPosts','featuredScheduledPostsIds','galleryImages','language'));
	
	// 			// }
	// 			// else if(str_contains($slug, 'economy') || str_contains($slug, 'culture') || str_contains($slug, 'human-rights')  || str_contains($slug, 'ثقافت')  || str_contains($slug, 'معیشت')  || str_contains($slug, 'حقوق'))
	// 			// {
	// 			// 	$subCategories 			= [];
	// 			// 	$featuredSliderPosts 	= [];
	// 			// 	$featuredSubCategories 	= [];
	// 			// 	// $category = Category::where('category_name', 'like', '%' . "economy" . '%')->orWhere('category_name', 'like', '%' . "culture" . '%')->orWhere('category_name', 'like', '%' . "human-rights" . '%')->first();
	// 			// 	$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

	// 			// 	if(isset($category->id))
	// 			// 	{
	// 			// 		$subCategories = $category->subCategory;
	// 			// 		$category_id = $category->id;

	// 			// 		// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1','category_id' => $category->id])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();

	// 			// 		// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1'])->with(['postCategory'])->whereHas('postCategory', function($query) use ($category_id){ 
	// 			// 		// 		$query->where('category_id', $category_id);
	// 			// 		// 	 })
	// 			// 		// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->orderBy('id','desc')->get();
		
	// 			// 		$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
	// 			// 			$query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility'=> 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
	// 			// 		})
	// 			// 		->where('category_id',$category_id)
	// 			// 		->groupBy('post_id')
	// 			// 		->orderBy('id','DESC')
	// 			// 		->get();


	// 			// 		$featuredSubCategories = SubCategory::where('category_id',$id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();

							
	// 			// 		// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id' => $category->id])
	// 			// 		// ->whereDate('duration', Carbon::now()->toDateString())
	// 			// 		// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
	// 			// 		// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 			// 		// ->orderBy('order','asc')
	// 			// 		// ->limit(3)
	// 			// 		// ->get();

						
	// 			// 		$featuredScheduledPosts = PostCategory::with(['post','category'])->whereHas('post', function ($query) {
	// 			// 			$query->where('featured','1')
	// 			// 			->where('visibility', 1)
	// 			// 			->whereDate('duration', Carbon::now()->toDateString())
	// 			// 			->whereTime('duration', '>=', Carbon::now()->toTimeString())
	// 			// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 			// 			->orderBy('order','asc');
	// 			// 		})->where('category_id',$category_id)
	// 			// 		->get();
	// 			// 		$featuredScheduledPostsIds = $featuredScheduledPosts->pluck('post_id')->toArray();
		
	// 			// 	}
				
	// 			// 	$galleryVideo = new GalleryVideo;
	
	// 			// 	// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
					
	// 			// 	$galleryVideos = GalleryVideo::get();

	// 			// 	$galleryImages = imagesGallery::get();

	// 			// 	$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
	// 			// 		return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
	// 			// 			->where('breaking',1)
	// 			// 			->where('visibility', 1)
	// 			// 			->where('status', 1)
	// 			// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 			// 			->limit(10)->get();
	// 			// 		});

	// 			// 	$primary_menu = Cache::rememberForever('primary_menu', function (){
	// 			// 		return MenuLocation::with(['menuItem.children', 'menuItem.page'])
	// 			// 			->where('title', 'Primary')->first();
	// 			// 	 });

	// 			// 	 $primaryMenu = $primary_menu->menuItem->where('parent','==', '')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));

	// 			// 	 view('site.pages.category_posts', compact('category','posts', 'widgets', 'totalPostCount', 'id','latest_posts','other_posts','featuredSliderPosts','featuredScheduledPosts','breakingNewss','featuredScheduledPostsIds'));
	
	// 			// }
	// 			else if(str_contains($slug, 'wealth') || str_contains($slug, 'دولت') || str_contains($slug,'ویلتھ'))
	// 			{
					
	// 				$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
					
	// 				// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1','category_id' => $category->id])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
	// 				$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
	// 					$query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility'=> 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
	// 				})
	// 				->where('category_id',$category->id)
	// 				->groupBy('post_id')
	// 				->orderby('post_id','desc')
	// 				->limit(10)
	// 				->get();
			
	// 				$featuredSliderPostsIds = $featuredSliderPosts->pluck('post_id')->toArray();
	// 				// $otherPosts = Post::where(['status' => 1,'category_id' => $category->id])->whereNotIn('id', $featuredSliderPostsIds)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
	// 				$otherPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
	// 					$query->where(['status' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 				})
	// 				->orderby('post_id','desc')
	// 				->where('category_id',$category->id)
	// 				->groupBy('post_id')

	// 				->paginate('4');

	// 				$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
	// 					return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
	// 						->where('breaking',1)
	// 						->where('visibility', 1)
	// 						->where('status', 1)
	// 						->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 						->limit(10)->get();
	// 					});
	// 				// dd($other_posts);
	// 				// dd($featuredSliderPosts);
	// 				// $featuredSubCategories = SubCategory::where('category_id',$id)->get();
	
	// 				$galleryVideo = new GalleryVideo;
	
	// 				// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
					
	// 				$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
	// 				->leftJoin('videos','videos.id','gallery_videos.video_id')
	// 				->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
	// 				->where('gallery_videos.category_id', $category->id)
	// 				->orderBy('gallery_videos.id','desc')
	// 				->take(6)
	// 				->get();
	// 				// $galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
	// 				// ->leftJoin('videos','videos.id','gallery_videos.video_id')
	// 				// ->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
	// 				// ->where('albums.slug',"LIKE",'%wealth%')
	// 				// ->get();

	// 				// $galleryImages = imagesGallery::leftJoin('albums','albums.id','gallery_images.album_id')->select('albums.*', 'gallery_images.*', 'gallery_images.id as id')->whereHas('album',function($query){
	// 				// 	$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 				// })
	// 				// ->where('albums.slug',"LIKE",'%wealth%')
	// 				// ->orderBy('gallery_images.created_at','desc')
	// 				// ->take(6) // Limit the results to the last 4 images
	// 				// ->get();
	// 				$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

	// 				$galleryImages = DB::table('sub_categories')
	// 				->leftJoin("categories","categories.id","sub_categories.category_id")
	// 				// ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
	// 				// ->where('albums.slug',"LIKE",'%wealth%')
	// 				->where('category_id',$category->id)
	// 				->whereNotIn('sub_categories.id', [63, 65, 66, 67]) // Exclude sub_categories with these IDs
	// 				->select('sub_categories.*','categories.category_name')
	// 				// ->orderBy('gallery_images.id', 'desc')
	// 				->take(6) // Limit the results to the last 4 images
	// 				->get();
	// 	            // dd($galleryImages);

	// 				$audios = DB::table('audio')->limit(6)->get();


	// 				return view('site.partials.home.primary.style_4',compact('category','featuredSliderPosts','galleryVideos','otherPosts','breakingNewss','galleryImages','audios'));
	
	// 			}
	// 			else if($slug === "videos" || $slug === "ویڈیوز" )
	// 			{
	// 				$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
	// 				$albums = DB::table('albums')->select('*')->get();
	// 				$sub_category = SubCategory::where('category_id', $category->id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
	// 				$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
	// 				->leftJoin('videos','videos.id','gallery_videos.video_id')
	// 				->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
	// 				->orderBy('videos.id','desc')
	// 				->take(200)
	// 				->get();
					
	// 				$galleryImages = [];

	// 				return view('site.pages.gallery', compact('galleryVideos','slug','category','albums','sub_category'));
					
	// 				// return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
	
	// 			}
	// 			else if($slug === "photos" || $slug === "تصاویر")
	// 			{
	// 				$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

	// 				$galleryImages = DB::table('sub_categories')
	// 				->leftJoin("categories","categories.id","sub_categories.category_id")
	// 				// ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
	// 				// ->where('albums.slug',"LIKE",'%wealth%')
	// 				->where('category_id',$category->id)
	// 				->select('sub_categories.*','categories.category_name')
	// 				// ->orderBy('gallery_images.id', 'desc')
	// 				->get();
	// 				// dd($galleryImages);
				
	// 			// 	$galleryImages = imagesGallery::whereHas('album',function($query){
	// 			// 		$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 			// 	})->orderBy('created_at','desc')->get();
					

	// 				$galleryVideos = [];

	// 				$albums = DB::table('albums')->where('language','en')->select('*')->get();
					
	// 				return view('site.pages.gallery', compact('galleryImages','slug','category','albums'));
					
	// 				// return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
	
	// 			}
	// 			else{
					
	// 				$posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
	// 					->where('status', 1)
	// 					->when(Sentinel::check() == false, function ($query) {
	// 						$query->where('auth_required', 0);
	// 					})
	// 					->orderBy('id', 'desc')
	// 					->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->limit(6)
	// 					->get();
		
	// 				$totalPostCount = Post::where('category_id', $id)->where('visibility', 1)
	// 					->where('status', 1)
	// 					->when(Sentinel::check() == false, function ($query) {
	// 						$query->where('auth_required', 0);
	// 					})
	// 					->orderBy('id', 'desc')
	// 					->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 					->count();
		
	// 				$widgetService = new WidgetService();
	// 				$widgets = $widgetService->getWidgetDetails();
		
	// 				//dd($relatedPost);
		
	// 				$tracker = new VisitorTracker();
	// 				$tracker->page_type = \App\Enums\VisitorPageType::PostByCategoryPage;
	// 				$tracker->url = \Request::url();
	// 				$tracker->source_url = \url()->previous();
	// 				$tracker->ip = \Request()->ip();
	// 				$tracker->agent_browser = UserAgentBrowser(\Request()->header('User-Agent'));
	// 				$tracker->save();
		
	// 				// $latest_posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
	// 				// 	->where('status', 1)
	// 				// 	->when(Sentinel::check() == false, function ($query) {
	// 				// 		$query->where('auth_required', 0);
	// 				// 	})
	// 				// 	->orderBy('id', 'desc')
	// 				// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 				// 	->latest()
	// 				// 	->take(3)
	// 				// 	->get();

	// 				// $latest_posts= PostCategory::Join('posts','posts.id','=','post_category.post_id')
	// 				// ->Join('categories','categories.id','=','post_category.category_id')
	// 				// ->where('categories.id', $id)
	// 				// ->where('posts.visibility', 1)
	// 				// ->where('posts.status', 1)
	// 				// ->when(Sentinel::check() == false, function ($query) {
	// 				// 	$query->where('posts.auth_required', 0);
	// 				// })
	// 				// ->orderBy('posts.id', 'desc')
	// 				// ->where('posts.language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 				// ->groupBy('posts.id','categories.id')
	// 				// ->selectRaw('posts.id as posts_id,categories.category_name')
	// 				// ->take(3)
	// 				// ->get();

					
	// 				$latest_posts = PostCategory::with(['post', 'category'])
	// 				->whereHas('post', function ($query) {
	// 					$query
	// 					->where('featured','1')->where('visibility', 1)
	// 					->where('status', 1)
	// 					->when(Sentinel::check() == false, function ($query) {
	// 							$query->where('auth_required', 0);
	// 					})
	// 					->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 				})
	// 				->where('category_id', $id)
	// 				->orderBy('post_id', 'desc')
	// 				// ->latest()
	// 				// ->take(3)
	// 				->get();

					
	// 				$latest_ids = $latest_posts->pluck('post_id')->toArray();
					
	// 				// $other_posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
	// 				// 	->where('status', 1)
	// 				// 	->when(Sentinel::check() == false, function ($query) {
	// 				// 		$query->where('auth_required', 0);
	// 				// 	})
	// 				// 	->orderBy('id', 'desc')
	// 				// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 				// 	->latest()
	// 				// 	->whereNotIn('id',$latest_ids)
	// 				// 	->paginate('50');
					
	// 				$other_posts = PostCategory::with(['post', 'category'])
	// 				->whereHas('post', function ($query) {
	// 					$query->where('status', 1)
	// 					->when(Sentinel::check() == false, function ($query) {
	// 						$query->where('auth_required', 0);
	// 				})->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 				})
	// 				->where('category_id', $id)
	// 				->orderBy('post_id','desc')
	// 				->paginate('50');
					
	// 				$featuredSliderPosts = Post::where(['featured'=>1,'status' => 1,'slider' =>'1','category_id' => $category->id])->where('visibility', 1)
	// 				->where('status', 1)
	// 				->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with('category')->get();
				

	// 				// $random_posts = Post::with(['image', 'user'])->where('visibility', 1)
	// 				// ->where('status', 1)
	// 				// ->when(Sentinel::check() == false, function ($query) {
	// 				// 	$query->where('auth_required', 0);
	// 				// })->orderBy('id', 'desc')
	// 				// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 				// ->get();


					
	// 				// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id'=> $category->id])
	// 				// ->whereDate('duration', Carbon::now()->toDateString())
	// 				// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
	// 				// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 				// ->orderBy('order','asc')
	// 				// ->limit(3)
	// 				// ->get();

						
	// 				$featuredScheduledPosts = PostCategory::with(['post', 'category'])
	// 				->whereHas('post', function ($query) {
	// 					$query->where('featured','1')
	// 					->where('visibility', 1)
	// 					->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
	// 					// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
	// 					->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 					->orderBy('order', 'asc');
	// 				})
	// 				->where('category_id', $id)
	// 				->orderBy('post_id','desc')
	// 				->take(3)
	// 				->get();

	// 				$featuredScheduledPostsIds = $featuredScheduledPosts->pluck('post_id')->toArray();


	// 				$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
	// 					return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
	// 						->where('breaking',1)
	// 						->where('visibility', 1)
	// 						->where('status', 1)
	// 						->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 						->limit(10)->get();
	// 					});
					
	// 				// $random_posts = Post::with(['image', 'user'])->where('visibility', 1)
	// 				// ->where('status', 1)
	// 				// ->when(Sentinel::check() == false, function ($query) {
	// 				// 	$query->where('auth_required', 0);
	// 				// });
					
	// 				return view('site.pages.category_posts', compact('category','posts', 'widgets', 'totalPostCount', 'id','latest_posts','other_posts','featuredSliderPosts','featuredScheduledPosts','breakingNewss','featuredScheduledPostsIds'));
	// 			}
	// 		}
			
			
	// 	}
    //      catch (\Exception $e) {
	// 		\Log::info($e);
	// 		return $e->getMessage();
	// 		return view('site.pages.404');
	// 	}
	// }


    // public function postBySubCategory($category_slug,$slug)
	// {
	
	// 	try {

	// 		$category = Category::where('slug',$category_slug)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

	// 		if(isset($category->id))
	// 		{
	// 			$category_id = $category->id;
			
	// 			// dd($category_id,$slug);

	// 			$subCategory = SubCategory::where(['category_id' => $category->id,'slug'=> $slug])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
	// 			if(isset($subCategory->id))
	// 			{
	// 				$id = $subCategory->id;
					
	// 				$galleryImages = [];
	// 				$galleryVideos = [];
	// 				// dd(currentUrl());
					
	// 				if($subCategory->sub_category_name === "Videos" || $subCategory->sub_category_name === "videos")
	// 				{
	// 					$galleryVideos = GalleryVideo::get();
	// 				}
					
	// 				if($subCategory->sub_category_name === "Photos" || $subCategory->sub_category_name === "photos")
	// 				{
	// 					$galleryImages = imagesGallery::get();
	// 				}
	// 				if(str_contains(CurrentUrl(), 'videos_wpk') && $subCategory->slug == "videos_wpk")
	// 				{
	// 					$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
	// 					->leftJoin('videos','videos.id','gallery_videos.video_id')
	// 					->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
	// 					->where('gallery_videos.category_id', $category_id)
	// 					->orderBy('gallery_videos.id','desc')
	// 					->get();
	// 					return view('site.pages.wpk_videos',compact('galleryVideos','galleryImages','slug','category','subCategory'));
	// 				}
	// 				if(str_contains(CurrentUrl(), 'photos_wpk') && $subCategory->slug == "photos_wpk")
	// 				{
	// 					// $galleryImages = DB::table('gallery_images')->leftJoin("albums","albums.id","gallery_images.album_id")
	// 					// // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
	// 					// // ->where('albums.slug',"LIKE",'%wealth%')
	// 					// ->where('category_id',$category->id)
	// 					// ->select("gallery_images.*")
	// 					// ->orderBy('gallery_images.id', 'desc')
	// 					// ->get();
	// 					$galleryImages = DB::table('sub_categories')
	// 					// ->leftJoin("albums","albums.id","gallery_images.album_id")
	// 					// ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
	// 					// ->where('albums.slug',"LIKE",'%wealth%')
	// 					->where('category_id',$category->id)
	// 					->whereNotIn('sub_categories.id', [63, 65, 66, 67]) // Exclude sub_categories with these IDs
	// 					// ->select("gallery_images.*")
	// 					// ->orderBy('gallery_images.id', 'desc')
	// 					->get();
	// 					// dd($galleryImages);
	// 					return view('site.pages.wpk_photos_categories',compact('galleryVideos','galleryImages','slug','category','subCategory'));
	// 				}
	// 				if(str_contains(CurrentUrl(), 'podcast') && $subCategory->slug == "podcast")
	// 				{
	// 					$audios = DB::table('audio')->get();
	// 					$otherPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
	// 						$query->where(['status' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 					})
	// 					->orderby('post_id','desc')
	// 					->where('category_id',$category->id)
	// 					->groupBy('post_id')
	
	// 					->paginate('4');
	// 					return view('site.pages.wpk_podcast',compact('otherPosts','galleryVideos','galleryImages','slug','category','subCategory','audios'));
	// 				}
	// 				if(str_contains(CurrentUrl(), 'photos') || str_contains(CurrentUrl(), 'videos'))
	// 				{
	// 					return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','subCategory'));
	// 				}
	// 				else if(str_contains(CurrentUrl(), 'photo-bank') || str_contains(CurrentUrl(), 'xinhua-photo-bank'))
	// 				{
	// 					$galleryImages = imagesGallery::whereHas('album',function($query){
	// 						$query->where('slug', 'like', '%' ."photo-bank". '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 					})->orderBy('id','desc')->get();
						
	// 					return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
	// 				}
	// 				else if(str_contains(unicode_urldecode(currentUrl()), 'فوٹو-بینک'))
	// 				{
	// 					$galleryImages = imagesGallery::whereHas('album',function($query){
	// 						$query->where('slug', 'like', '%' ."فوٹو-بینک". '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 					})->orderBy('id','desc')->get();
						
	// 					return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
	// 				}
	// 				else if(str_contains(CurrentUrl(), 'xinhua-video') || str_contains(CurrentUrl(), 'xinhua-pakistan-video-service'))
	// 				{
	// 				    $galleryVideos = GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')
	// 					->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')->whereHas('album',function($query){
	// 						$query->where('slug', 'like', '%' ."xinhua-video". '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 					})
	// 					->orderBy('gallery_videos.id','desc')->get();
	// 					return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
	// 				}
	// 				else if(str_contains(unicode_urldecode(currentUrl()), 'ویڈیوسروس-شِنہوا') || str_contains(unicode_urldecode(currentUrl()), 'شِنہواپاکستان-ویڈیوسروس')) 
	// 				{
	// 					$galleryVideos = GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')
	// 					->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')->whereHas('album',function($query){
	// 						$query->where('slug', 'like', '%' ."شِنہواپاکستان-ویڈیوسروس". '%');
	// 					})->orderBy('gallery_videos.id','desc')->get();
						
						
	// 					return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
	// 				}
	// 				else if(str_contains(CurrentUrl(), 'globalink'))
	// 				{
	// 					$galleryVideos = GalleryVideo::whereHas('album',function($query){
	// 						$query->where('slug', 'like', '%' ."globalink". '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 					})->orderBy('id','desc')->get();
						
	// 					return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
	// 				}
	// 				else if(str_contains(CurrentUrl(), 'articles'))
	// 				{
	// 					$otherPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
	// 						$query->where(['status' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 					})
	// 					->orderby('post_id','desc')
	// 					->where('category_id',$subCategory->category_id)
	// 					->groupBy('post_id')
	
	// 					->paginate('50');
	// 					return view('site.pages.wpk_articles', compact('galleryVideos','galleryImages','slug','category','subCategory','otherPosts'));
	// 				}
	// 				else if(str_contains(unicode_urldecode(currentUrl()), 'گلوبل-لنک') || str_contains(unicode_urldecode(currentUrl()), 'گلوبل') || str_contains(unicode_urldecode(currentUrl()), 'عالمی-لنک')) 
	// 				{
	// 					$galleryVideos = GalleryVideo::whereHas('album',function($query){
	// 						$query->where('slug', 'like', '%' ."لنک". '%');
	// 					})->orderBy('id','desc')->get();
						
	// 					return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
	// 				}
	// 				else{
	// 					if($subCategory->category_id == $category_id)
	// 					{
	// 						$category_name = Category::find($category_id)->category_name;
		
	// 						// $latest_posts = Post::with(['image', 'user'])->where('sub_category_id', $id,)->where('visibility', 1)
	// 						// ->where('status', 1)
	// 						// ->when(Sentinel::check() == false, function ($query) {
	// 						// 	$query->where('auth_required', 0);
	// 						// })
	// 						// ->orderBy('id', 'desc')
	// 						// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 						// ->latest()
	// 						// ->take(3)
	// 						// ->get();
		
	// 						$latest_posts = PostCategory::with(['post', 'subCategory'])
	// 						->whereHas('post', function ($query) {
	// 							$query
	// 							->where('featured','1')
	// 							->where('visibility', 1)
	// 							->where('status', 1)
	// 							->when(Sentinel::check() == false, function ($query) {
	// 									$query->where('auth_required', 0);
	// 							})
	// 							->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 						})
	// 						->where('sub_category_id', $subCategory->id)
	// 						->orderBy('post_id', 'desc')
	// 						->take(10)
	// 						->get();

	// 						$latest_ids = $latest_posts->pluck('post_id')->toArray();
							
	// 						// $other_posts = Post::with(['image', 'user'])->where('sub_category_id', $id)->where('visibility', 1)
	// 						// 	->where('status', 1)
	// 						// 	->when(Sentinel::check() == false, function ($query) {
	// 						// 		$query->where('auth_required', 0);
	// 						// 	})
	// 						// 	->orderBy('id', 'desc')
	// 						// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 						// 	->latest()
	// 						// 	->whereNotIn('id',$latest_ids)
	// 						// 	->paginate('50');
		
	// 						$other_posts = PostCategory::with(['post', 'subCategory'])
	// 						->whereHas('post', function ($query) {
	// 							$query->where('status', 1)
	// 							->when(Sentinel::check() == false, function ($query) {
	// 								$query->where('auth_required', 0);
	// 						})->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 						})
	// 						->where(['category_id' => $subCategory->category_id,'sub_category_id' => $subCategory->id])
	// 						->whereNotIn('id',$latest_ids)
	// 						->orderBy('post_id', 'desc')
	// 						->paginate('50');
		
	// 							$random_posts = Post::with(['image', 'user'])->where(['category_id'=>$subCategory->category_id,'visibility'=> 1,'sub_category_id'=>$subCategory->id])
	// 							->where('status', 1)
	// 							->when(Sentinel::check() == false, function ($query) {
	// 								$query->where('auth_required', 0);
	// 							})
	// 							->orderBy('id', 'desc')
	// 							->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 							->get();
		
	// 							$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
	// 								return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
	// 									->where('breaking',1)
	// 									->where('visibility', 1)
	// 									->where('status', 1)
	// 									->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 									->limit(10)->get();
	// 								});
		
	// 						$featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'category_id' => $category->id])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->where('visibility', 1)->with('category')->get();
		
	// 						// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id' => $category->id])
	// 						// ->whereDate('duration', Carbon::now()->toDateString())
	// 						// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
	// 						// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 						// ->orderBy('order','asc')
	// 						// ->limit(3)
	// 						// ->get();
		
	// 						$featuredScheduledPosts = PostCategory::with(['post', 'category'])
	// 						->whereHas('post', function ($query) {
	// 							$query->where(['featured'=>'1'])
	// 							->where('visibility', 1)
	// 							->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
	// 							// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
	// 							->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 							->orderBy('order', 'asc');
	// 						})
	// 						->where('sub_category_id', $subCategory->id)
	// 						->orderBy('post_id', 'desc')
	// 						->take(3)
	// 						->get();
							
	// 						//dd($featuredScheduledPosts);
	// 						$featuredScheduledPostsIds = $featuredScheduledPosts->pluck('post_id')->toArray();
		
	// 						return view('site.pages.sub_category_posts', compact('category','slug','category_name','latest_posts','other_posts','random_posts','featuredSliderPosts','breakingNewss','featuredScheduledPosts','featuredScheduledPostsIds','subCategory'));
		
	// 					}
	// 				}
				

	// 			}
	// 			else{
	// 				return view('site.pages.404');
	// 				\Log::info($e);
	// 			}	
	// 		}
			
		
	// 	} catch (\Exception $e) {
	// 		// return $e->getMessage();
	// 		\Log::info($e);
	// 		// return $e->getMessage();
	// 		return view('site.pages.404');
	// 	}
	// }

    public function categorySections($language)
    {
        if (Sentinel::check()):
            $categorySections       = Cache::remember('categorySectionsAuth', $seconds = 1200, function () {
                return ThemeSection::with('ad')
                    ->with(['category'])
                    ->where('is_primary', '<>', 1)->orderBy('order', 'ASC')
                    ->where(function ($query) {
                        $query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->orWhere('language', null);
                    })
                    ->get();
            });

            $categorySections->each(function($section){
                $section->load('post');
            });

            $video_posts     = Cache::remember('video_postsAuth', $seconds = 1200, function () {
                return Post::with('category', 'image', 'user')
                    ->where('post_type', 'video')
                    ->where('visibility', 1)
                    ->where('status', 1)
                    ->orderBy('id', 'desc')
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->limit(8)
                    ->get();
            });

            $latest_posts       = Cache::remember('latest_postsAuth', $seconds = 1200, function () {
                return Post::with('category', 'image', 'user')
                    ->where('visibility', 1)
                    ->where('status', 1)
                    ->orderBy('id', 'desc')
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->limit(6)
                    ->get();
            });

            $totalPostCount     = Cache::remember('totalPostCountAuth', $seconds = 1200, function () {
                return Post::where('visibility', 1)
                    ->where('status', 1)
                    ->orderBy('id', 'desc')
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->count();
            });

        else:
            $categorySections       = Cache::remember('categorySections', $seconds = 1200, function () {
                return ThemeSection::with('ad')
                    ->with(['category'])
                    ->where('is_primary', '<>', 1)->orderBy('order', 'ASC')
                    ->where(function ($query) {
                        $query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->orWhere('language', null);
                    })
                    ->get();
            });

            $categorySections->each(function($section){
                $section->load('post');
            });

            $video_posts     = Cache::remember('video_posts', $seconds = 1200, function () {
                return Post::with('category', 'image', 'user')
                    ->where('post_type', 'video')
                    ->where('visibility', 1)
                    ->where('status', 1)
                    ->when(Sentinel::check() == false, function ($query) {
                        $query->where('auth_required', 0);
                    })
                    ->orderBy('id', 'desc')
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->limit(8)
                    ->get();
            });

            $latest_posts       = Cache::remember('latest_posts', $seconds = 1200, function () {
                return Post::with('category', 'image', 'user')
                    ->where('visibility', 1)
                    ->where('status', 1)
                    ->when(Sentinel::check() == false, function ($query) {
                        $query->where('auth_required', 0);
                    })
                    ->orderBy('id', 'desc')
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->limit(6)
                    ->get();
            });

            $totalPostCount     = Cache::remember('totalPostCount', $seconds = 1200, function () {
                return Post::where('visibility', 1)
                    ->where('status', 1)
                    ->when(Sentinel::check() == false, function ($query) {
                        $query->where('auth_required', 0);
                    })
                    ->orderBy('id', 'desc')
                    ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
                    ->count();
            });

        endif;

        if (fopen(resource_path() . "/views/site/website/category_sections.blade.php", 'w')):
            $file = resource_path() . "/views/site/website/category_sections.blade.php";
            $view = view('site.partials.home.category_section',compact('categorySections','video_posts','totalPostCount','latest_posts'))->render();
            File::put($file, $view);
        endif;


//        return view('site.partials.home.category_section',compact('categorySections','video_posts','totalPostCount','latest_posts'))->render();
    }

    public function widgetsSection($language)
    {

        if (Sentinel::Check()):
            $path = resource_path() . "/views/site/website/".$language.'/logged';
        else:
            $path = resource_path() . "/views/site/website/".$language;
        endif;

        File::makeDirectory($path, 0777, true, true);

        $file = $path.'/widgets.blade.php';

        if (fopen($file, 'w')):

            $view = view('site.partials.right_sidebar_widgets');

            File::put($file, $view);
        endif;
    }

    public function contactUs()
    {
        $contactUs = ContactUs::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        return view('site.website.contactus',compact('contactUs'));
    }

    public function termsConditions()
    {
        $terms_conditions = TermsConditions::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        return view('site.website.terms_conditions',compact('terms_conditions'));
    }

    public function aboutUs()
    {
        $aboutUs = AboutUs::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

        return view('site.website.aboutus',compact('aboutUs'));

    }
	public function sportsData(Request $request)
	{
		$userInfo = session('currentUserInfo');
		// dd($userInfo);
		$sportData = $userInfo->sportsData;
		return view('site.website.sports_data', compact('sportData'));
	}

	public function goldRates(Request $request)
	{
		$userInfo = session('currentUserInfo');
		// dd($userInfo);
		return view('site.website.gold_rates', compact('userInfo'));
	}

	public function currencyRates(Request $request)
	{
		$userInfo = session('currentUserInfo');
		return view('site.website.currency_rates', compact('userInfo'));
	}
	public function prayerTimes(Request $request)
	{
		$userInfo = session('currentUserInfo');
		// dd($userInfo);
		return view('site.website.prayer_times', compact('userInfo'));
	}

	public function getPrayerTimes(Request $request)
    {
		$city = $request->input('city');
        $country = $request->input('country');
        
        $startDate = Carbon::today(); 
        $dates = [];

        for ($i = 0; $i < 7; $i++) {
            $dates[] = $startDate->copy()->addDays($i)->format('Y-m-d'); 
        }

        $client = new Client();

        $prayerTimesForWeek = [];

		
        foreach ($dates as $date) {
            $url = "http://api.aladhan.com/v1/timingsByCity/{$date}?city={$city}&country={$country}";
            try {
                $response = $client->get($url);

                $data = json_decode($response->getBody()->getContents(), true);

                if (isset($data['data']['timings'])) {
                    $prayerTimesForWeek[$date] = $data['data']['timings'];
                } else {
                    $prayerTimesForWeek[$date] = 'No data available';
                }

            } catch (\Exception $e) {
                $prayerTimesForWeek[$date] = 'Failed to fetch data: ' . $e->getMessage();
            }
        }
        return response()->json([
            'success' => true,
            'prayerTimes' => $prayerTimesForWeek
        ]);
    }

    public function getNewsDetail($category_slug, $slug = null)
    {
        try{
            // Handle the case when only one parameter is passed (for blogs route)
            if ($slug === null) {
                $slug = $category_slug;
                $category_slug = 'blogs'; // Default to blogs category
            }
            
            // $post = Post::find(decrypt($id));
            $category = Category::where('slug',$category_slug)->first();

            $post = Post::where(['slug' => $slug])->first();
            // dd($post->postCategory);

            // $categorywisePosts = Post::where('category_id',$category->id)->where('id','!=', $post->id)->limit(6)->orderBy('id', 'desc')->get();
           
            // $categorywisePosts = PostCategory::where('category_id',$category->id)->where('id','!=', $post->id)->limit(6)->orderBy('id', 'desc')->get();
 
			$categorywisePosts = PostCategory::where('category_id', $category->id)
			->where('id', '!=', $post->id)
			->whereExists(function ($query) {
				$query->select(DB::raw(1))
					->from('posts')
					->whereColumn('posts.id', 'post_category.post_id');
			})
			->limit(6)
			->orderBy('id', 'desc')
			->get();


            $category = $category->category_name;
            // $category = "CAtegory NAme";

            return view('site.news.news_detail',compact('post','categorywisePosts','category'));
        }
        catch (\Exception $e) {
            \Log::error($e->getMessage());
            return $e->getMessage();
        }
    }
  

    public function getArticleDetail($category_slug,$slug)
    {
        try{
            // dd($category_slug,$slug);

            $category = Category::where('slug',$category_slug)->first();

            $post = Post::where(['slug' => $slug])->first();

            // $categorywisePosts = Post::where('category_id',$category->id)->where('id','!=', $post->id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
            $categorywisePosts = PostCategory::where('category_id',$category->id)->where('id','!=', $post->id)->limit(6)->orderBy('id', 'desc')->paginate(10);
 
            $category = $category->category_name;

            return view('site.news.article_detail',compact('post','categorywisePosts','category'));
        }
        catch (\Exception $e) {
            // echo $e->getMessage();
            \Log::error($e->getMessage());
            return null;
        }
    }

    public function searchWord($word)
    {
        try{
            $word = trim($word);

            if($word === "all")
            {
                $posts = PostCategory::with(['post','category'])->whereHas('post',function($query){
                    $query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
                })
                ->orderBy('created_at','desc')
                ->limit(4)
                ->get();

            }
            else{
                
                $posts = PostCategory::with(['post','category'])->whereHas('post',function($query) use($word){
                    $query->where('content', 'like', '%' . $word . '%')->orWhere('title', 'like', '%' . $word . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
                })
                ->orderBy('created_at','desc')
                ->limit(4)
                ->get();
               
            }

            return view('site.search.search_component',compact('posts','word'))->render();

        }
        catch (\Exception $e) {
            
            \Log::error($e->getMessage());
            // return null;
        }
    }

    public function searchDetail($word)
    {
        // $other_posts = Post::orderBy('id','desc')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->skip(4)->limit(5)->get();
        
        $other_posts = PostCategory::with(['post','category'])
        ->orderBy('created_at','desc')
        // ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
        ->skip(4)
        ->limit(4)
        ->get();

        try{
            $this->searchWord($word);
         
            if($word === "all")
            {
                // $posts = Post::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->paginate(4);
                $posts = PostCategory::with(['post','category'])->whereHas('post',function($query){
                    $query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
                })
                ->orderBy('created_at','desc')
                ->paginate('4');
            }
            else{
                $posts = PostCategory::with(['post','category'])->whereHas('post',function($query) use($word){
                    $query->where('content', 'like', '%' . $word . '%')->orWhere('title', 'like', '%' . $word . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
                })
                ->orderBy('created_at','desc')
                ->paginate('4');

                // $posts = Post::where('content', 'like', '%' . $word . '%')
                // ->orWhere('title', 'like', '%' . $word . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->paginate(4);
            }

            return view('site.search.search_detail',compact('posts','word','other_posts'));

        }
        catch (\Exception $e) {
            // dd($e->getMessage());
            \Log::error($e->getMessage());
            return null;
        }
    }

    public function getGalleryItems($option)
    {

        try{
            $data = ['view' => NULL,'option' => $option];

            $galleryImages = [];
            $galleryVideos = [];

            if($option === "Photos")
            {
				$galleryImages = GalleryImage::get();
                // dd($galleryImages);

                $data['view'] = view('site.gallerycomponents.image',compact('galleryImages'))->render();
                return $data;
            }
            else{
                $galleryVideos = GalleryVideo::get();
                $data['view'] = view('site.gallerycomponents.video',compact('galleryVideos'))->render();
                return $data;

            }

        }
        catch (\Exception $e) {
            
            \Log::error($e->getMessage());
            return null;
        }
    }

  

    public function getVideoDetail($id, $slug)
    {
        try{
            $subCategory =  SubCategory::where('slug', $slug)->first();
            
            $video = GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')->where('video_id',$id)->first();
            
            $other_videos = GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')->where('gallery_videos.video_id','!=', $video->id)->where('gallery_videos.sub_category_id',$subCategory->id)->limit(6)->orderBy('gallery_videos.id', 'desc')->get();
            
            $galleryVideos = GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')->where('gallery_videos.video_id','!=', $video->id)->where('gallery_videos.sub_category_id',$subCategory->id)->limit(10)->orderBy('gallery_videos.id', 'desc')->get();

            $related_video =  GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')->where('album_id',$video->album_id)->where('gallery_videos.sub_category_id',$subCategory->id)->where('video_id','!=',$id)->first();
            $related_image = GalleryImage::where('album_id', $video->album_id)->limit(1)->first();
            
            $related_podcast = Audio::where('album_id', $video->album_id)->limit(1)->first();

            $related_article = PostCategory::leftJoin('posts','posts.id','post_category.post_id')->leftJoin('categories','post_category.category_id','categories.id')->leftJoin('images','images.id','posts.image_id')->where('categories.slug','LIKE','%wealthpk%')->limit(1)->first();
            $other_posts = PostCategory::with(['post', 'category'])
					->whereHas('post', function ($query) {
						$query->where('status', 1)
						->when(Sentinel::check() == false, function ($query) {
							$query->where('auth_required', 0);
					})->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
					})
					->where('category_id', 9)
					->orderBy('post_id','desc')->limit(1)->first();

            $more_videos = GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')
            ->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
            ->where('gallery_videos.video_id','!=', $video->id)
            ->where('gallery_videos.sub_category_id',$subCategory->id)
            ->limit(13)
            ->orderBy('gallery_videos.id', 'desc')
            ->get();

            return view('gallery::video_detail',compact('video','other_videos','galleryVideos','related_image','related_podcast','related_video','other_posts','more_videos','subCategory'));
        }
        catch (\Exception $e) {
            dd($e->getMessage());
            \Log::error($e->getMessage());
            return null;
        }
    }

    public function getImageDetail($id)
    {
        // dd($id);
        try{
			$language = LaravelLocalization::setLocale() ?? settingHelper('default_language');

            $galleryImages = GalleryImage::
            leftJoin("categories","categories.id","gallery_images.category_id")
            ->leftJoin("sub_categories","sub_categories.id","gallery_images.sub_category_id")
            ->where('gallery_images.id', $id)
            ->whereNotNull('gallery_images.category_id') // Exclude rows where category_id is null
            ->select('gallery_images.*','categories.*','sub_categories.*','gallery_images.original_image AS original_image')
            ->first();
            // dd($galleryImages);
            $other_images = GalleryImage::limit(6)->orderBy('id', 'desc')->where('id','!=', $galleryImages->id)->get();

            return view('gallery::images_detail',compact('galleryImages','other_images','language'));
        }
        catch (\Exception $e) {
            \Log::error($e->getMessage());
            return null;
        }
    }

    public function getImageDetailHome($id)
    {
        try{
            $galleryImages = GalleryImage::where('id', $id)->first();
            $other_images = GalleryImage::limit(6)->orderBy('id', 'desc')->where('id','!=', $galleryImages->id)->get();

            return view('gallery::images_details_home',compact('galleryImages','other_images'));
        }
        catch (\Exception $e) {
            \Log::error($e->getMessage());
            return null;
        }
    }
    
	public function getImagesCategories($category_id)
	{
		// dd($category_id);
        $galleryImage = GalleryImage::leftJoin('albums', 'albums.id' ,'gallery_images.album_id')
        ->where('gallery_images.album_id', $category_id)->first();
        // dd($galleryImage->album_id);

        $galleryImages = GalleryImage::orderBy('id', 'desc')->where('album_id',$category_id)->get();
        // dd($galleryImage,$galleryImages);
        return view('site.pages.photos_category',compact('galleryImages','galleryImage'));
	}

    public function getVideosCategories($category_id)
	{
        $video = GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')->where('video_id',$category_id)->first();
        $related_video =  GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')->where('album_id', optional($video)->album_id)->where('video_id','!=',$category_id)->first();
        $related_image = GalleryImage::where('album_id', optional($video)->album_id)->limit(1)->first();
        $related_podcast = Audio::where('album_id', optional($video)->album_id)->limit(1)->first();

        $other_posts = PostCategory::with(['post', 'category'])
        ->whereHas('post', function ($query) {
            $query->where('status', 1)
            ->when(Sentinel::check() == false, function ($query) {
                $query->where('auth_required', 0);
        })->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
        })
        ->where('category_id', 9)
        ->orderBy('post_id','desc')->limit(1)->first();
		// dd($category_id);
        $galleryVideo = GalleryVideo::leftJoin('albums', 'albums.id' ,'gallery_videos.album_id')
        ->where('gallery_videos.album_id', $category_id)->first();
        // dd($galleryImage->album_id);

        $galleryVideos = GalleryVideo::orderBy('id', 'asc')->where('album_id',$category_id)->get();
        // dd($galleryVideos);

        $other_videos = GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')->where('gallery_videos.video_id','!=', optional($video)->id)->limit(6)->orderBy('gallery_videos.id', 'desc')->get();
        $more_videos = GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')
        ->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
        ->where('gallery_videos.video_id','!=', optional($video)->id)
        ->limit(13)
        ->orderBy('gallery_videos.id', 'desc')
        ->get();

        return view('site.pages.videos_category',compact('galleryVideos','galleryVideo','other_videos','video','related_video','related_image','other_posts','related_podcast','more_videos'));
	}
    
    public function feed($category = null)
    {
		
        // $posts = Post::orderBy('created_at', 'desc')->limit(150)->get();
		$cat = Category::where('slug', $category)->first();
		if(!empty($cat))
		{
			$posts = PostCategory::with(['post','category'])->whereHas('post',function($query){
						$query->where(['status' => 1,'visibility' => 1])->where('language', LaravelLocalization::setLocale() ?? 		settingHelper('default_language'));
					})
					->where('category_id',$cat->id)
					->groupBy('post_id')
					->orderBy('id','DESC')
					->limit(10)
					->get();
				
		}else{
		$posts = PostCategory::with(['post','category'])->orderBy('created_at', 'desc')->limit(50)->get();
		}
        

        return response()->view('rss.feed', compact('posts'))->header('Content-Type', 'application/xml');
    }

    public function updateLanguage($lang)
    {
        // dd($lang);
        try{
            $url = \URL::previous();

            App::setLocale($lang);
            Session::put('locale', $lang);
            LaravelLocalization::setLocale($lang);
            Cache::Flush();
            
            // $url  = \LaravelLocalization::getLocalizedURL(App::getLocale(),$url);
            $url = '/';
            return Redirect::to($url);

        }
        catch (\Exception $e) {
            // dd($e->getMessage());
            Log::error($e->getMessage());
            // return null;
        }
        return redirect('/');
    }

    function removeParam($url, $param) {
        $url = preg_replace('/(&|\?)'.preg_quote($param).'=[^&]*$/', '', $url);
        $url = preg_replace('/(&|\?)'.preg_quote($param).'=[^&]*&/', '$1', $url);
        return $url;
    }
    // public function contactPost(Request $request)
    // {
    //     $request->validate([
    //         'name'                  => 'required',
    //         'email'                 => 'required|email',
    //         'contact'               => 'required',
    //         'message'               => 'required',
    //         'g-recaptcha-response'  => 'required'|'string',
    //     ]);
    //     // Validator::make($request->all(), [
    //     //     'name'                  => 'required',
    //     //     'email'                 => 'required|email',
    //     //     'contact'               => 'required',
    //     //     'message'               => 'required',
    //     //     'g-recaptcha-response'  => 'required'|'string',
	// 	// ])->validate();

    //     $contact = new ContactUsForm;

    //     $contact->storeContact($request->input());

    //     // Mail::to("samankhalid@inp.net")->send(new ContactMail($request->all()));
    //     // , function($message) use ($request)
    //     //        {
    //     //           $message->from($request->email);
    //     //           $message->to('admin@example.com');
    //     //        });

    //         // Mail::send(new ContactMail($request->all()), [],
    //         //             function ($message) use ($request) {
    //         //                 $message->from($request->email);
    //         //                 $message->to('admin@example.com');
    //         //             });
               
    //     return back()->with('success', 'Thanks for contacting me, We will get back to you soon!');

    // }

   
 
}