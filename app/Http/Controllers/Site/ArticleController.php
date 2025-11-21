<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\WidgetService;
use Aws\S3\Exception\S3Exception as S3;
use Illuminate\Support\Facades\Config;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Validator;
use Illuminate\Validation\ValidationException;
use Modules\Appearance\Entities\ThemeSection;
use Modules\Gallery\Entities\Audio;
use Modules\Gallery\Entities\Video;
use Modules\Gallery\Entities\Image as galleryImage;
use Modules\Post\Entities\Category;
use Modules\Post\Entities\SubCategory;
use Modules\Post\Entities\Post;
use Modules\Setting\Entities\Setting;
use File;
use Image;
use LaravelLocalization;
use App\VisitorTracker;
use App\Reaction;
use Sentinel;
use Modules\Ads\Entities\Ad;
use Modules\Gallery\Entities\GalleryVideo;
use Modules\Gallery\Entities\GalleryImage as imagesGallery;
use Modules\Appearance\Entities\MenuItem;
use Stevebauman\Location\Facades\Location;
use Illuminate\Support\Facades\Cache;
use App\Services\MenuService;
use Modules\Appearance\Entities\MenuLocation;
use App\ContactUsForm;
use App\Mail\ContactUs as ContactMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\PostCategory;
use Modules\Language\Entities\Language;
use Modules\Post\Entities\SubClass;

class ArticleController extends Controller
{

	public function show($id)
	{
		$post = Post::with(['image', 'comments' => function ($query) {
			return $query->whereNull('comment_id');
		}, 'comments.reply.user', 'comments.user'])
			->where('slug', $id)->first();

		if (!blank($post)) {

			$post->total_hit = $post->total_hit+1;
			$post->timestamps = false;

			$post->save();

			if ($post->auth_required == 1 && Sentinel::check() == false) {
				return view('site.pages.403');
			}
		} else {
			return view('site.pages.404');
		}
		$post               = Post::with(['image','quizQuestions','quizQuestions.quizAnswers','quizResults','comments'=> function ($query) {
										return $query->whereNull('comment_id');
									}, 'comments.reply.user', 'comments.user'])
									->where('slug', $id)->first();


		$widgetService      = new WidgetService();
		$widgets            = $widgetService->getWidgetDetails();
		$socialLinks        = $this->socialLinks();

		// additional content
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

	                    }elseif($key == 'ads' && $key != ""){

	                        $ads_info = Ad::find($item);

	                        if($ads_info->ad_type == 'image'){

	                            $detail = galleryImage::find($ads_info->ad_image_id);

	                        }elseif($ads_info->ad_type == 'code'){

	                            $detail = $ads_info->ad_code;

	                        }elseif($ads_info->ad_type == 'text'){

	                            $detail = $ads_info->ad_text;
	                        }

	                        $abc[] = [$key => $item, 'ads_type' => $ads_info->ad_type, 'detail' => $detail];
	                    }else{
	                        $abc[] = [$key => $item];
	                    }
	                }
	                $post_contents[] =[$content_type[0] => $abc];
	            }
	        }
	    endif;

		$categoryWithPost = Category::with(['post' => function ($query) use ($post) {
			return $query->limit(8)->orderBy('id', 'desc')->where('id', '!=', $post->id);
		}])->find($post->category_id);
		$relatedPost = data_get($categoryWithPost, 'post');

		$data['is_you'] = Reaction::where('post_id', $post->id)->where('ip_address', \Request::ip())->first();
		if ($post->post_type == "audio"):
			foreach ($post->audio as $key => $audio):
				$audios_array[] =
					array(
						'track' => $key + 1,
						'name' => $audio->audio_name,
						'disk' => $audio->disk,
						'file' => $audio->original,
					);
			endforeach;
			if (!isset($audios_array)):
				$audios_array[] = array();
			endif;
		else:
			$audios_array[] = array();
		endif;

		$tracks = json_encode($audios_array);
		$tracker = new VisitorTracker();
		$tracker->page_type = \App\Enums\VisitorPageType::PostDetailPage;
		$tracker->slug = $post->slug;
		$tracker->url = \Request::url();
		$tracker->source_url = \url()->previous();
		$tracker->ip = \Request()->ip();
		$tracker->date = date('Y-m-d');
		$tracker->agent_browser = UserAgentBrowser(\Request()->header('User-Agent'));
		$tracker->save();


		return view('site.pages.article_detail', compact('post', 'widgets', 'socialLinks', 'relatedPost', 'tracks', 'post_contents'));
	}

    public function mobileArticleDetail($id)
    {
        $post = Post::with('image')->whereId($id)->first();

        $post->total_hit = $post->total_hit+1;
        $post->timestamps = false;

        $post->save();

        // additional content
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

                        }elseif($key == 'ads' && $key != ""){

                            $ads_info = Ad::find($item);

                            if($ads_info->ad_type == 'image'){

                                $detail = galleryImage::find($ads_info->ad_image_id);

                            }elseif($ads_info->ad_type == 'code'){

                                $detail = $ads_info->ad_code;

                            }elseif($ads_info->ad_type == 'text'){

                                $detail = $ads_info->ad_text;
                            }

                            $abc[] = [$key => $item, 'ads_type' => $ads_info->ad_type, 'detail' => $detail];
                        }else{
                            $abc[] = [$key => $item];
                        }
                    }
                    $post_contents[] =[$content_type[0] => $abc];
                }
            }
        endif;

        if ($post->post_type == "audio"):
            foreach ($post->audio as $key => $audio):
                $audios_array[] =
                    array(
                        'track' => $key + 1,
                        'name' => $audio->audio_name,
                        'disk' => $audio->disk,
                        'file' => $audio->original,
                    );
            endforeach;
            if (!isset($audios_array)):
                $audios_array[] = array();
            endif;
        else:
            $audios_array[] = array();
        endif;

        $tracks = json_encode($audios_array);
        $tracker = new VisitorTracker();
        $tracker->page_type = \App\Enums\VisitorPageType::PostDetailPage;
        $tracker->slug = $post->slug;
        $tracker->url = \Request::url();
        $tracker->source_url = \url()->previous();
        $tracker->ip = \Request()->ip();
        $tracker->date = date('Y-m-d');
        $tracker->agent_browser = UserAgentBrowser(\Request()->header('User-Agent'));
        $tracker->save();

        return view('site.pages.article.article_detail_mobile', compact('post', 'tracks', 'post_contents'));
    }

	private function socialLinks()
	{
		$socialLinkTitle = [
			'fb_url',
			'twitter_url',
			'google_url',
			'instagram_url',
			'pinterest_url',
			'linkedin_url',
			'youtube_url',
		];

		return Setting::whereIn('title', $socialLinkTitle)->get()->pluck('value', 'title');
	}

	public function submitNewsForm()
	{
		if (settingHelper('submit_news_status') == 1):
			if (!Sentinel::check()):
				return redirect()->route('site.login.form');
			endif;

			$widgetService = new WidgetService();
			$widgets = $widgetService->getWidgetDetails();

			return view('site.pages.submit_news', compact('widgets'));
		else:
			return response()->view('site.pages.404');
		endif;
	}

	//compressing image to and making webp
	public function compressImage($image, $type)
	{
		if ($type):
			$newImage = imagecreatefromjpeg($image);
			imagepalettetotruecolor($newImage);
			imagealphablending($newImage, true);
			imagesavealpha($newImage, true);
			imagewebp($newImage, $image, 80);
			return $newImage;
			imagedestroy($newImage);
		endif;
	}

	public function saveNews(Request $request)
	{
		if (settingHelper('submit_news_status') != 1):
			return response()->view('site.pages.404');
		endif;

		Validator::make($request->all(), [
			'title' => 'required|min:2|unique:posts',
			'content' => 'required',
			'image' => 'required|mimes:jpg,JPG,JPEG,jpeg,png|max:5120'
		])->validate();

		try {

			DB::beginTransaction();
			$post = new Post();
			$post->title = $request->get('title');
			$post->slug = $this->make_slug($request->title);
			$post->user_id = Sentinel::getUser()->id;
			$post->content = $request->get('content');
			$post->post_type = 'article';
			$post->submitted = 1;
			$post->language = app()->getLocale();

			if ($request->hasFile('image')):
				$post->image_id = $this->imageUpload($request);
			endif;

			$post->save();

			DB::commit();

			return redirect()->back()->with('success', __('successfully_added'));
		} catch (\Exception $e) {

			DB::rollBack();

			return view('site.pages.500');
		}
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

	public function imageUpload($request)
	{
		$validation = Validator::make($request->all(), [
			'image' => 'required|mimes:jpg,JPG,JPEG,jpeg,png|max:5120',
		])->validate();

		try {
			$image = new galleryImage();
			$requestImage = $request->file('image');
			$fileType = $requestImage->getClientOriginalExtension();

			$originalImageName = date('YmdHis') . "_original_" . rand(1, 50) . '.' . 'webp';
			$ogImageName = date('YmdHis') . "_ogImage_" . rand(1, 50) . '.' . $fileType;
			$thumbnailImageName = date('YmdHis') . "_thumbnail_100x100_" . rand(1, 50) . '.' . 'webp';
			$bigImageName = date('YmdHis') . "_big_1080x1000_" . rand(1, 50) . '.' . 'webp';
			$bigImageNameTwo = date('YmdHis') . "_big_730x400_" . rand(1, 50) . '.' . 'webp';
			$mediumImageName = date('YmdHis') . "_medium_358x215_" . rand(1, 50) . '.' . 'webp';
			$mediumImageNameTwo = date('YmdHis') . "_medium_350x190_" . rand(1, 50) . '.' . 'webp';
			$mediumImageNameThree = date('YmdHis') . "_medium_255x175_" . rand(1, 50) . '.' . 'webp';
			$smallImageName = date('YmdHis') . "_small_123x83_" . rand(1, 50) . '.' . 'webp';


			if (strpos(php_sapi_name(), 'cli') !== false || settingHelper('default_storage') == 's3' || defined('LARAVEL_START_FROM_PUBLIC')) :
				$directory = 'images/';
			else:
				$directory = 'public/images/';
			endif;

			$originalImageUrl = $directory . $originalImageName;
			$ogImageUrl = $directory . $ogImageName;
			$thumbnailImageUrl = $directory . $thumbnailImageName;
			$bigImageUrl = $directory . $bigImageName;
			$bigImageUrlTwo = $directory . $bigImageNameTwo;
			$mediumImageUrl = $directory . $mediumImageName;
			$mediumImageUrlTwo = $directory . $mediumImageNameTwo;
			$mediumImageUrlThree = $directory . $mediumImageNameThree;
			$smallImageUrl = $directory . $smallImageName;


			if (settingHelper('default_storage') == 's3'):

				//ogImage
				$imgOg = Image::make($requestImage)->fit(730, 400)->stream();

				//jpg. jpeg, JPEG, JPG compression
				if ($fileType == 'jpeg' or $fileType == 'jpg' or $fileType == 'JPEG' or $fileType == 'JPG'):
					$imgOriginal = Image::make(imagecreatefromjpeg($requestImage))->encode('webp', 80);
					$imgThumbnail = Image::make(imagecreatefromjpeg($requestImage))->fit(100, 100)->encode('webp', 80);
					$imgBig = Image::make(imagecreatefromjpeg($requestImage))->fit(1080, 1000)->encode('webp', 80);
					$imgBigTwo = Image::make(imagecreatefromjpeg($requestImage))->fit(730, 400)->encode('webp', 80);
					$imgMedium = Image::make(imagecreatefromjpeg($requestImage))->fit(358, 215)->encode('webp', 80);
					$imgMediumTwo = Image::make(imagecreatefromjpeg($requestImage))->fit(350, 190)->encode('webp', 80);
					$imgMediumThree = Image::make(imagecreatefromjpeg($requestImage))->fit(255, 175)->encode('webp', 80);
					$imgSmall = Image::make(imagecreatefromjpeg($requestImage))->fit(123, 83)->encode('webp', 80);

				//png compression
				elseif ($fileType == 'PNG' or $fileType == 'png'):

					$imgOriginal = Image::make(imagecreatefrompng($requestImage))->encode('webp', 80);
					$imgThumbnail = Image::make(imagecreatefrompng($requestImage))->fit(100, 100)->encode('webp', 80);
					$imgBig = Image::make(imagecreatefrompng($requestImage))->fit(1080, 1000)->encode('webp', 80);
					$imgBigTwo = Image::make(imagecreatefrompng($requestImage))->fit(730, 400)->encode('webp', 80);
					$imgMedium = Image::make(imagecreatefrompng($requestImage))->fit(358, 215)->encode('webp', 80);
					$imgMediumTwo = Image::make(imagecreatefrompng($requestImage))->fit(350, 190)->encode('webp', 80);
					$imgMediumThree = Image::make(imagecreatefrompng($requestImage))->fit(255, 175)->encode('webp', 80);
					$imgSmall = Image::make(imagecreatefrompng($requestImage))->fit(123, 83)->encode('webp', 80);

				endif;

				try {
					Storage::disk('s3')->put($originalImageUrl, $imgOriginal);
					Storage::disk('s3')->put($ogImageUrl, $imgOg);
					Storage::disk('s3')->put($thumbnailImageUrl, $imgThumbnail);
					Storage::disk('s3')->put($bigImageUrl, $imgBig);
					Storage::disk('s3')->put($bigImageUrlTwo, $imgBigTwo);
					Storage::disk('s3')->put($mediumImageUrl, $imgMedium);
					Storage::disk('s3')->put($mediumImageUrlTwo, $imgMediumTwo);
					Storage::disk('s3')->put($mediumImageUrlThree, $imgMediumThree);
					Storage::disk('s3')->put($smallImageUrl, $imgSmall);

				} catch (S3 $e) {
					$data['status'] = 'error';
					$data['message'] = $e->getMessage();
					return Response()->json($data);
				}
			elseif (settingHelper('default_storage') == 'local'):
				Image::make($requestImage)->fit(730, 400)->save($ogImageUrl);


				if ($fileType == 'jpeg' or $fileType == 'jpg' or $fileType == 'JPEG' or $fileType == 'JPG'):
					Image::make(imagecreatefromjpeg($requestImage))->save($originalImageUrl, 80);

					Image::make(imagecreatefromjpeg($requestImage))->fit(100, 100)->save($thumbnailImageUrl, 80);
					Image::make(imagecreatefromjpeg($requestImage))->fit(1080, 1000)->save($bigImageUrl, 80);
					Image::make(imagecreatefromjpeg($requestImage))->fit(730, 400)->save($bigImageUrlTwo, 80);
					Image::make(imagecreatefromjpeg($requestImage))->fit(358, 215)->save($mediumImageUrl, 80);
					Image::make(imagecreatefromjpeg($requestImage))->fit(350, 190)->save($mediumImageUrlTwo, 80);
					Image::make(imagecreatefromjpeg($requestImage))->fit(255, 175)->save($mediumImageUrlThree, 80);
					Image::make(imagecreatefromjpeg($requestImage))->fit(123, 83)->save($smallImageUrl, 80);

				elseif ($fileType == 'PNG' or $fileType == 'png'):
					Image::make(imagecreatefrompng($requestImage))->save($originalImageUrl, 80);

					Image::make(imagecreatefrompng($requestImage))->fit(100, 100)->save($thumbnailImageUrl, 80);
					Image::make(imagecreatefrompng($requestImage))->fit(1080, 1000)->save($bigImageUrl, 80);
					Image::make(imagecreatefrompng($requestImage))->fit(730, 400)->save($bigImageUrlTwo, 80);
					Image::make(imagecreatefrompng($requestImage))->fit(358, 215)->save($mediumImageUrl, 80);
					Image::make(imagecreatefrompng($requestImage))->fit(350, 190)->save($mediumImageUrlTwo, 80);
					Image::make(imagecreatefrompng($requestImage))->fit(255, 175)->save($mediumImageUrlThree, 80);
					Image::make(imagecreatefrompng($requestImage))->fit(123, 83)->save($smallImageUrl, 80);
				endif;
			endif;

			$image->original_image = str_replace("public/", "", $originalImageUrl);
			$image->og_image = str_replace("public/", "", $ogImageUrl);
			$image->thumbnail = str_replace("public/", "", $thumbnailImageUrl);
			$image->big_image = str_replace("public/", "", $bigImageUrl);
			$image->big_image_two = str_replace("public/", "", $bigImageUrlTwo);
			$image->medium_image = str_replace("public/", "", $mediumImageUrl);
			$image->medium_image_two = str_replace("public/", "", $mediumImageUrlTwo);
			$image->medium_image_three = str_replace("public/", "", $mediumImageUrlThree);
			$image->small_image = str_replace("public/", "", $smallImageUrl);

			$image->disk = settingHelper('default_storage');
			$image->save();
			$image = galleryImage::latest()->first();

			return $image->id;
		} catch (\Exception $e) {
			Log::error($e->getMessage());
			return null;
		}
	}

	//post by category

    public function search(Request $request)
    {
        try{
            $posts = Post::where(DB::raw('LOWER(title)'), 'like', '%' . strtolower($request->get('search')) . '%')
                ->when(Sentinel::check() == false, function ($query) {
                    $query->where('auth_required', 0);
                })
                ->limit(6)->get();

            $totalPostCount = Post::where(DB::raw('LOWER(title)'), 'like', '%' . strtolower($request->get('search')) . '%')
                ->when(Sentinel::check() == false, function ($query) {
                    $query->where('auth_required', 0);
                })->count();

            return view('site.pages.search', compact('posts','totalPostCount'));
        } catch (\Exception $e) {
            return view('site.pages.404');
        }
    }

	public function postByCategory($slug)
	{
		// dd($slug);
		try {
			$category = Category::where('slug', $slug)->first();
			// dd($category);

			$locale  = Config::get('app.locale');

			$language =  Language::where('code',$locale)->first();
			// dd($language);

			if(isset($category->id))
			{
				$id = $category->id;
			
				if(str_contains($slug, 'xinhua') || str_contains($slug, 'شِنہوا') || str_contains($slug, 'شنہوا'))
				{
					
					$xinhuaCategory = Category::where('slug', 'like', '%' .$slug. '%')->first();
					$category_id = $xinhuaCategory->id;
					
					// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1'])->with(['postCategory'])->whereHas('postCategory', function($query) use ($category_id){ 
					// 	$query->where('category_id', $category_id);
					//  })->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
					$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
						$query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
					})
					->where('category_id',$xinhuaCategory->id)
					->groupBy('post_id')
					->orderBy('id','DESC')
					->limit(10)
					->get();

					$featuredSubCategories = SubCategory::where('category_id',$category_id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
					$galleryVideos = GalleryVideo::where('video_url_type','=', 'mp4_url')->orWhereNull('video_url_type')->get();

					// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
					$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
						return Post::select('id', 'slug', 'title','updated_at')->orderBy('created_at','desc')
							->where('breaking',1)
							->where('visibility', 1)
							->where('status', 1)
							->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
							->limit(10)->get();
						});

					// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id' => $xinhuaCategory->id])
					// ->whereDate('duration', Carbon::now()->toDateString())
					// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
					// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
					// ->orderBy('order','asc')
					// ->limit(3)
					// ->get();

					$featuredScheduledPostsAll = PostCategory::with(['post','category'])->whereHas('post', function ($query) {
						$query->where('featured','1')
						->where('visibility', 1)
						->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
						// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
						->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
						->orderBy('order','asc');
					})->where('category_id',$xinhuaCategory->id)
					// ->groupBy('post_id')

					->get();

					$featuredScheduledPostsIds = $featuredScheduledPostsAll->pluck('post_id')->toArray();

					$galleryImages = imagesGallery::whereHas('album',function($query){
						$query->where('slug', 'like', '%' ."photo-bank". '%');
					})->orderBy('id','desc')->get();

					
					return view('site.partials.home.primary.style_2',compact('featuredSliderPosts','featuredSubCategories','galleryVideos','breakingNewss','featuredScheduledPostsAll','featuredScheduledPostsIds','galleryImages','language'));
	
				}

				// else if(str_contains($slug, 'saudi') || str_contains($slug, 'سعودی'))
				// {

				// 	$saudiCategory = Category::where('slug', 'like', '%' . $slug. '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
	
				// 	$category_id = $saudiCategory->id;
				// 	// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1'])->with(['postCategory'])->whereHas('postCategory', function($query) use ($category_id){ 
				// 	// 	$query->where('category_id', $category_id);
				// 	//  })->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
	
				// 	$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
				// 		$query->where(['featured'=>'1','status' => 1,'slider' =>'1'])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
				// 	})
				// 	->where('category_id',$saudiCategory->id)
				// 	->groupBy('post_id')
				// 	->orderby('created_at','desc')
				// 	->get();

				// 	$featuredSubCategories = SubCategory::with(['postCategory'])->where('category_id',$id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
	
				// 	// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id' => $saudiCategory->id])
				// 	// ->whereDate('duration', Carbon::now()->toDateString())
				// 	// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 	// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// ->orderBy('order','asc')
				// 	// ->limit(3)
				// 	// ->get();

				// 	$featuredScheduledPosts = PostCategory::with(['post','category'])->whereHas('post', function ($query) {
				// 		$query->where('featured','1')
				// 		->whereDate('duration', Carbon::now()->toDateString())
				// 		->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 		->orderBy('order','asc');
				// 	})->where(['category_id' => $saudiCategory->id])
				// 	->limit(3)
				// 	->get();


				// 	$featuredScheduledPostsIds = $featuredScheduledPosts->pluck('post_id')->toArray();


				// 	$galleryVideo = new GalleryVideo;
	
				// 	// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
					
				// 	$galleryVideos = GalleryVideo::get();

				// 	$galleryImages = imagesGallery::get();


				// 	$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
				// 		return Post::select('id', 'slug', 'title','updated_at')->orderBy('created_at','desc')
				// 			->where('breaking',1)
				// 			->where('visibility', 1)
				// 			->where('status', 1)
				// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 			->limit(10)->get();
				// 		});

				// 	return view('site.partials.home.primary.style_3',compact('featuredSliderPosts','featuredSubCategories','galleryVideos','breakingNewss','featuredScheduledPosts','featuredScheduledPostsIds','galleryImages','language'));
	
				// }
				// else if(str_contains($slug, 'economy') || str_contains($slug, 'culture') || str_contains($slug, 'human-rights')  || str_contains($slug, 'ثقافت')  || str_contains($slug, 'معیشت')  || str_contains($slug, 'حقوق'))
				// {
				// 	$subCategories 			= [];
				// 	$featuredSliderPosts 	= [];
				// 	$featuredSubCategories 	= [];
				// 	// $category = Category::where('category_name', 'like', '%' . "economy" . '%')->orWhere('category_name', 'like', '%' . "culture" . '%')->orWhere('category_name', 'like', '%' . "human-rights" . '%')->first();
				// 	$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

				// 	if(isset($category->id))
				// 	{
				// 		$subCategories = $category->subCategory;
				// 		$category_id = $category->id;

				// 		// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1','category_id' => $category->id])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();

				// 		// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1'])->with(['postCategory'])->whereHas('postCategory', function($query) use ($category_id){ 
				// 		// 		$query->where('category_id', $category_id);
				// 		// 	 })
				// 		// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->orderBy('id','desc')->get();
		
				// 		$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
				// 			$query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility'=> 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
				// 		})
				// 		->where('category_id',$category_id)
				// 		->groupBy('post_id')
				// 		->orderBy('id','DESC')
				// 		->get();


				// 		$featuredSubCategories = SubCategory::where('category_id',$id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();

							
				// 		// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id' => $category->id])
				// 		// ->whereDate('duration', Carbon::now()->toDateString())
				// 		// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 		// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 		// ->orderBy('order','asc')
				// 		// ->limit(3)
				// 		// ->get();

						
				// 		$featuredScheduledPosts = PostCategory::with(['post','category'])->whereHas('post', function ($query) {
				// 			$query->where('featured','1')
				// 			->where('visibility', 1)
				// 			->whereDate('duration', Carbon::now()->toDateString())
				// 			->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 			->orderBy('order','asc');
				// 		})->where('category_id',$category_id)
				// 		->get();
				// 		$featuredScheduledPostsIds = $featuredScheduledPosts->pluck('post_id')->toArray();
		
				// 	}
				
				// 	$galleryVideo = new GalleryVideo;
	
				// 	// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
					
				// 	$galleryVideos = GalleryVideo::get();

				// 	$galleryImages = imagesGallery::get();

				// 	$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
				// 		return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
				// 			->where('breaking',1)
				// 			->where('visibility', 1)
				// 			->where('status', 1)
				// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 			->limit(10)->get();
				// 		});

				// 	$primary_menu = Cache::rememberForever('primary_menu', function (){
				// 		return MenuLocation::with(['menuItem.children', 'menuItem.page'])
				// 			->where('title', 'Primary')->first();
				// 	 });

				// 	 $primaryMenu = $primary_menu->menuItem->where('parent','==', '')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));

				// 	 view('site.pages.category_posts', compact('category','posts', 'widgets', 'totalPostCount', 'id','latest_posts','other_posts','featuredSliderPosts','featuredScheduledPosts','breakingNewss','featuredScheduledPostsIds'));
	
				// }
				else if(str_contains($slug, 'wealth') || str_contains($slug, 'دولت') || str_contains($slug,'ویلتھ'))
				{
					
					$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
					// dd($category);
					// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1','category_id' => $category->id])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
						$query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility'=> 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
					})
					->where('category_id',$category->id)
					->groupBy('post_id')
					->orderby('post_id','desc')
					->limit(10)
					->get();
			
					$featuredSliderPostsIds = $featuredSliderPosts->pluck('post_id')->toArray();
					// $otherPosts = Post::where(['status' => 1,'category_id' => $category->id])->whereNotIn('id', $featuredSliderPostsIds)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
					$otherPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
						$query->where(['status' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
					})
					->orderby('post_id','desc')
					->where('category_id',$category->id)
					->groupBy('post_id')

					->paginate('4');

					$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
						return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
							->where('breaking',1)
							->where('visibility', 1)
							->where('status', 1)
							->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
							->limit(10)->get();
						});
					// dd($other_posts);
					// dd($featuredSliderPosts);
					// $featuredSubCategories = SubCategory::where('category_id',$id)->get();
	
					$galleryVideo = new GalleryVideo;
	
					// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
					
					$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
					->leftJoin('videos','videos.id','gallery_videos.video_id')
					->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
					->where('gallery_videos.category_id', $category->id)
					->orderBy('gallery_videos.id','desc')
					->take(6)
					->get();
					// dd($galleryVideos);
					// $galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
					// ->leftJoin('videos','videos.id','gallery_videos.video_id')
					// ->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
					// ->where('albums.slug',"LIKE",'%wealth%')
					// ->get();

					// $galleryImages = imagesGallery::leftJoin('albums','albums.id','gallery_images.album_id')->select('albums.*', 'gallery_images.*', 'gallery_images.id as id')->whereHas('album',function($query){
					// 	$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
					// })
					// ->where('albums.slug',"LIKE",'%wealth%')
					// ->orderBy('gallery_images.created_at','desc')
					// ->take(6) // Limit the results to the last 4 images
					// ->get();
					$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

					$galleryImages = DB::table('sub_categories')
					->leftJoin("categories","categories.id","sub_categories.category_id")
					// ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
					// ->where('albums.slug',"LIKE",'%wealth%')
					->where('category_id',$category->id)
					->whereNotIn('sub_categories.id', [63, 65, 66, 67]) // Exclude sub_categories with these IDs
					->select('sub_categories.*','categories.category_name')
					// ->orderBy('gallery_images.id', 'desc')
					->take(6) // Limit the results to the last 4 images
					->get();
		// dd($galleryImages);

					$audios = DB::table('audio')->limit(6)->get();

					$language = LaravelLocalization::setLocale() ?? settingHelper('default_language');

					return view('site.partials.home.primary.style_4',compact('category','featuredSliderPosts','galleryVideos','otherPosts','breakingNewss','galleryImages','audios','language'));
	
				}
				else if($slug === "videos" || $slug === "ویڈیوز" )
				{
					$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
					$albums = DB::table('albums')->select('*')->get();
					$sub_category = SubCategory::where('category_id', $category->id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
					->leftJoin('videos','videos.id','gallery_videos.video_id')
					->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
					->orderBy('videos.id','desc')
					->take(200)
					->get();
					
					$galleryImages = [];

					return view('site.pages.gallery', compact('galleryVideos','slug','category','albums','sub_category'));
					
					// return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
	
				}
				else if($slug === "photos" || $slug === "تصاویر")
				{
					$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

					$galleryImages = DB::table('sub_categories')
					->leftJoin("categories","categories.id","sub_categories.category_id")
					->leftJoin("sub_classes","sub_classes.sub_category_id","sub_categories.id")
					// ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
					// ->where('albums.slug',"LIKE",'%wealth%')
					->where('sub_categories.category_id',$category->id)
					->select('sub_categories.*','categories.category_name', 'sub_classes.id as sub_class_id')
					// ->orderBy('gallery_images.id', 'desc')
					->groupBy('sub_categories.id') // Group by sub_categories to avoid duplicates
					->get();
					// dd($galleryImages);
				
				// 	$galleryImages = imagesGallery::whereHas('album',function($query){
				// 		$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})->orderBy('created_at','desc')->get();
					

					$galleryVideos = [];

					$albums = DB::table('albums')->where('language','en')->select('*')->get();
					
					return view('site.pages.gallery', compact('galleryImages','slug','category','albums'));
					
					// return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
	
				}
				else if($slug === "blogs")
				{
					// dd("here");
					
					$posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
						->where('status', 1)
						->when(Sentinel::check() == false, function ($query) {
							$query->where('auth_required', 0);
						})
						->orderBy('id', 'desc')
						->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->limit(6)
						->get();
						// dd($posts);
		
					$totalPostCount = Post::where('category_id', $id)->where('visibility', 1)
						->where('status', 1)
						->when(Sentinel::check() == false, function ($query) {
							$query->where('auth_required', 0);
						})
						->orderBy('id', 'desc')
						->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
						->count();
		
						// dd($totalPostCount);
					$widgetService = new WidgetService();
					$widgets = $widgetService->getWidgetDetails();
		
					//dd($relatedPost);
		
					$tracker = new VisitorTracker();
					$tracker->page_type = \App\Enums\VisitorPageType::PostByCategoryPage;
					$tracker->url = \Request::url();
					$tracker->source_url = \url()->previous();
					$tracker->ip = \Request()->ip();
					$tracker->agent_browser = UserAgentBrowser(\Request()->header('User-Agent'));
					$tracker->save();
		
					// $latest_posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
					// 	->where('status', 1)
					// 	->when(Sentinel::check() == false, function ($query) {
					// 		$query->where('auth_required', 0);
					// 	})
					// 	->orderBy('id', 'desc')
					// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
					// 	->latest()
					// 	->take(3)
					// 	->get();

					// $latest_posts= PostCategory::Join('posts','posts.id','=','post_category.post_id')
					// ->Join('categories','categories.id','=','post_category.category_id')
					// ->where('categories.id', $id)
					// ->where('posts.visibility', 1)
					// ->where('posts.status', 1)
					// ->when(Sentinel::check() == false, function ($query) {
					// 	$query->where('posts.auth_required', 0);
					// })
					// ->orderBy('posts.id', 'desc')
					// ->where('posts.language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
					// ->groupBy('posts.id','categories.id')
					// ->selectRaw('posts.id as posts_id,categories.category_name')
					// ->take(3)
					// ->get();

					
					$latest_posts = PostCategory::with(['post', 'category'])
					->whereHas('post', function ($query) {
						$query
						->where('featured','1')->where('visibility', 1)
						->where('status', 1)
						->when(Sentinel::check() == false, function ($query) {
								$query->where('auth_required', 0);
						})
						->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
					})
					->where('category_id', $id)
					->orderBy('post_id', 'desc')
					// ->latest()
					// ->take(3)
					->get();

					
					$latest_ids = $latest_posts->pluck('post_id')->toArray();
					
					// $other_posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
					// 	->where('status', 1)
					// 	->when(Sentinel::check() == false, function ($query) {
					// 		$query->where('auth_required', 0);
					// 	})
					// 	->orderBy('id', 'desc')
					// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
					// 	->latest()
					// 	->whereNotIn('id',$latest_ids)
					// 	->paginate('50');
					
					$other_posts = PostCategory::with(['post', 'category'])
					->whereHas('post', function ($query) {
						$query->where('status', 1)
						->when(Sentinel::check() == false, function ($query) {
							$query->where('auth_required', 0);
					})->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
					})
					->where('category_id', $id)
					->orderBy('post_id','desc')
					->paginate('50');
					
					$featuredSliderPosts = Post::where(['featured'=>1,'status' => 1,'slider' =>'1','category_id' => $category->id])->where('visibility', 1)
					->where('status', 1)
					->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with('category')->get();
				

					// $random_posts = Post::with(['image', 'user'])->where('visibility', 1)
					// ->where('status', 1)
					// ->when(Sentinel::check() == false, function ($query) {
					// 	$query->where('auth_required', 0);
					// })->orderBy('id', 'desc')
					// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
					// ->get();


					
					// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id'=> $category->id])
					// ->whereDate('duration', Carbon::now()->toDateString())
					// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
					// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
					// ->orderBy('order','asc')
					// ->limit(3)
					// ->get();

						
					$featuredScheduledPosts = PostCategory::with(['post', 'category'])
					->whereHas('post', function ($query) {
						$query->where('featured','1')
						->where('visibility', 1)
						->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
						// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
						->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
						->orderBy('order', 'asc');
					})
					->where('category_id', $id)
					->orderBy('post_id','desc')
					->take(3)
					->get();

					$featuredScheduledPostsIds = $featuredScheduledPosts->pluck('post_id')->toArray();


					$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
						return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
							->where('breaking',1)
							->where('visibility', 1)
							->where('status', 1)
							->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
							->limit(10)->get();
						});
					
					// $random_posts = Post::with(['image', 'user'])->where('visibility', 1)
					// ->where('status', 1)
					// ->when(Sentinel::check() == false, function ($query) {
					// 	$query->where('auth_required', 0);
					// });
					// dd($posts);
// 					dd([
// 						'category' => $category,
// 						'posts' => $posts,
// 						'widgets' => $widgets,
// 						'totalPostCount' => $totalPostCount,
// 						'id' => $id,
// 						'latest_posts' => $latest_posts,
// 						'other_posts' => $other_posts,
// 						'featuredSliderPosts' => $featuredSliderPosts,
// 						'featuredScheduledPosts' => $featuredScheduledPosts,
// 						'breakingNewss' => $breakingNewss,
// 						'featuredScheduledPostsIds' => $featuredScheduledPostsIds
// 					]
// );

					return view('site.pages.category_posts_new', compact('category','posts', 'widgets', 'totalPostCount', 'id','latest_posts','other_posts','featuredSliderPosts','featuredScheduledPosts','breakingNewss','featuredScheduledPostsIds'));
				}
				
				else{
					// dd("here");
					
					$posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
						->where('status', 1)
						->when(Sentinel::check() == false, function ($query) {
							$query->where('auth_required', 0);
						})
						->orderBy('id', 'desc')
						->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->limit(6)
						->get();
		
					$totalPostCount = Post::where('category_id', $id)->where('visibility', 1)
						->where('status', 1)
						->when(Sentinel::check() == false, function ($query) {
							$query->where('auth_required', 0);
						})
						->orderBy('id', 'desc')
						->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
						->count();
		
					$widgetService = new WidgetService();
					$widgets = $widgetService->getWidgetDetails();
		
					//dd($relatedPost);
		
					$tracker = new VisitorTracker();
					$tracker->page_type = \App\Enums\VisitorPageType::PostByCategoryPage;
					$tracker->url = \Request::url();
					$tracker->source_url = \url()->previous();
					$tracker->ip = \Request()->ip();
					$tracker->agent_browser = UserAgentBrowser(\Request()->header('User-Agent'));
					$tracker->save();
		
					// $latest_posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
					// 	->where('status', 1)
					// 	->when(Sentinel::check() == false, function ($query) {
					// 		$query->where('auth_required', 0);
					// 	})
					// 	->orderBy('id', 'desc')
					// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
					// 	->latest()
					// 	->take(3)
					// 	->get();

					// $latest_posts= PostCategory::Join('posts','posts.id','=','post_category.post_id')
					// ->Join('categories','categories.id','=','post_category.category_id')
					// ->where('categories.id', $id)
					// ->where('posts.visibility', 1)
					// ->where('posts.status', 1)
					// ->when(Sentinel::check() == false, function ($query) {
					// 	$query->where('posts.auth_required', 0);
					// })
					// ->orderBy('posts.id', 'desc')
					// ->where('posts.language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
					// ->groupBy('posts.id','categories.id')
					// ->selectRaw('posts.id as posts_id,categories.category_name')
					// ->take(3)
					// ->get();

					
					$latest_posts = PostCategory::with(['post', 'category'])
					->whereHas('post', function ($query) {
						$query
						->where('featured','1')->where('visibility', 1)
						->where('status', 1)
						->when(Sentinel::check() == false, function ($query) {
								$query->where('auth_required', 0);
						})
						->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
					})
					->where('category_id', $id)
					->orderBy('post_id', 'desc')
					// ->latest()
					// ->take(3)
					->get();

					
					$latest_ids = $latest_posts->pluck('post_id')->toArray();
					
					// $other_posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
					// 	->where('status', 1)
					// 	->when(Sentinel::check() == false, function ($query) {
					// 		$query->where('auth_required', 0);
					// 	})
					// 	->orderBy('id', 'desc')
					// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
					// 	->latest()
					// 	->whereNotIn('id',$latest_ids)
					// 	->paginate('50');
					
					$other_posts = PostCategory::with(['post', 'category'])
					->whereHas('post', function ($query) {
						$query->where('status', 1)
						->when(Sentinel::check() == false, function ($query) {
							$query->where('auth_required', 0);
					})->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
					})
					->where('category_id', $id)
					->orderBy('post_id','desc')
					->paginate('50');
					
					$featuredSliderPosts = Post::where(['featured'=>1,'status' => 1,'slider' =>'1','category_id' => $category->id])->where('visibility', 1)
					->where('status', 1)
					->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with('category')->get();
				

					// $random_posts = Post::with(['image', 'user'])->where('visibility', 1)
					// ->where('status', 1)
					// ->when(Sentinel::check() == false, function ($query) {
					// 	$query->where('auth_required', 0);
					// })->orderBy('id', 'desc')
					// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
					// ->get();


					
					// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id'=> $category->id])
					// ->whereDate('duration', Carbon::now()->toDateString())
					// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
					// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
					// ->orderBy('order','asc')
					// ->limit(3)
					// ->get();

						
					$featuredScheduledPosts = PostCategory::with(['post', 'category'])
					->whereHas('post', function ($query) {
						$query->where('featured','1')
						->where('visibility', 1)
						->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
						// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
						->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
						->orderBy('order', 'asc');
					})
					->where('category_id', $id)
					->orderBy('post_id','desc')
					->take(3)
					->get();

					$featuredScheduledPostsIds = $featuredScheduledPosts->pluck('post_id')->toArray();


					$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
						return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
							->where('breaking',1)
							->where('visibility', 1)
							->where('status', 1)
							->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
							->limit(10)->get();
						});
					
					// $random_posts = Post::with(['image', 'user'])->where('visibility', 1)
					// ->where('status', 1)
					// ->when(Sentinel::check() == false, function ($query) {
					// 	$query->where('auth_required', 0);
					// });
					
					return view('site.pages.category_posts', compact('category','posts', 'widgets', 'totalPostCount', 'id','latest_posts','other_posts','featuredSliderPosts','featuredScheduledPosts','breakingNewss','featuredScheduledPostsIds'));
				}
			}
			
			
		} catch (\Exception $e) {
			\Log::info($e);
			return $e->getMessage();
			return view('site.pages.404');
		}
	}

	// public function postByCategoryNew($slug)
	// {
	// 	try {
	// 		$category = Category::where('slug', $slug)->first();
	// 		$locale  = Config::get('app.locale');
	// 		$language =  Language::where('code',$locale)->first();

	// 		if(isset($category->id))
	// 		{
	// 			$id = $category->id;
				
	// 			$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
	// 				$query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
	// 			})
	// 			->where('category_id',$category->id)
	// 			->groupBy('post_id')
	// 			->orderBy('id','DESC')
	// 			->limit(10)
	// 			->get();

	// 			$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
	// 				return Post::select('id', 'slug', 'title','updated_at')->orderBy('created_at','desc')
	// 					->where('breaking',1)
	// 					->where('visibility', 1)
	// 					->where('status', 1)
	// 					->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 					->limit(10)->get();
	// 			});

	// 			$featuredScheduledPostsAll = PostCategory::with(['post','category'])->whereHas('post', function ($query) {
	// 				$query->where('featured','1')
	// 				->where('visibility', 1)
	// 				->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
	// 				->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
	// 				->orderBy('order','asc');
	// 			})->where('category_id',$category->id)
	// 			->get();

	// 			$featuredScheduledPostsIds = $featuredScheduledPostsAll->pluck('post_id')->toArray();

	// 			$latest_posts = PostCategory::with(['post','category'])->whereHas('post',function($query){
	// 				$query->where(['status' => 1,'visibility' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 			})
	// 			->where('category_id',$category->id)
	// 			->groupBy('post_id')
	// 			->orderBy('id','DESC')
	// 			->limit(10)
	// 			->get();

	// 			$other_posts = PostCategory::with(['post','category'])->whereHas('post',function($query){
	// 				$query->where(['status' => 1,'visibility' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
	// 			})
	// 			->where('category_id',$category->id)
	// 			->groupBy('post_id')
	// 			->orderBy('id','DESC')
	// 			->paginate(12);

	// 			$widgetService = new WidgetService();
	// 			$widgets = $widgetService->getWidgetDetails();

	// 			return view('site.pages.category_posts_new', compact('category','widgets','latest_posts','other_posts','featuredSliderPosts','featuredScheduledPostsAll','breakingNewss','featuredScheduledPostsIds'));
	// 		}
	// 	} catch (\Exception $e) {
	// 		\Log::info($e);
	// 		return $e->getMessage();
	// 		return view('site.pages.404');
	// 	}
	// }

	public function postByClassName($category_slug,$slug,$sub_class_id)
	{
		// dd($category_slug,$slug,$sub_class_id);
		// dd($slug);
		// dd($category_slug);
		// dd($category_name);

		try {
			$sub_category = SubCategory::where('slug', $slug)->where('category_id', $category_slug)->first();

			$locale  = Config::get('app.locale');

			$language =  Language::where('code',$locale)->first();
			if(isset($sub_category->id))
			{
				$id = $sub_category->id;
			
				// if(str_contains($slug, 'xinhua') || str_contains($slug, 'شِنہوا') || str_contains($slug, 'شنہوا'))
				// {
					
				// 	$xinhuaCategory = Category::where('slug', 'like', '%' .$slug. '%')->first();
				// 	$category_id = $xinhuaCategory->id;
					
				// 	// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1'])->with(['postCategory'])->whereHas('postCategory', function($query) use ($category_id){ 
				// 	// 	$query->where('category_id', $category_id);
				// 	//  })->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
				// 	$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
				// 		$query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
				// 	})
				// 	->where('category_id',$xinhuaCategory->id)
				// 	->groupBy('post_id')
				// 	->orderBy('id','DESC')
				// 	->limit(10)
				// 	->get();

				// 	$featuredSubCategories = SubCategory::where('category_id',$category_id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
				// 	$galleryVideos = GalleryVideo::where('video_url_type','=', 'mp4_url')->orWhereNull('video_url_type')->get();

				// 	// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
				// 	$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
				// 		return Post::select('id', 'slug', 'title','updated_at')->orderBy('created_at','desc')
				// 			->where('breaking',1)
				// 			->where('visibility', 1)
				// 			->where('status', 1)
				// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 			->limit(10)->get();
				// 		});

				// 	// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id' => $xinhuaCategory->id])
				// 	// ->whereDate('duration', Carbon::now()->toDateString())
				// 	// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 	// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// ->orderBy('order','asc')
				// 	// ->limit(3)
				// 	// ->get();

				// 	$featuredScheduledPostsAll = PostCategory::with(['post','category'])->whereHas('post', function ($query) {
				// 		$query->where('featured','1')
				// 		->where('visibility', 1)
				// 		->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
				// 		// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 		->orderBy('order','asc');
				// 	})->where('category_id',$xinhuaCategory->id)
				// 	// ->groupBy('post_id')

				// 	->get();

				// 	$featuredScheduledPostsIds = $featuredScheduledPostsAll->pluck('post_id')->toArray();

				// 	$galleryImages = imagesGallery::whereHas('album',function($query){
				// 		$query->where('slug', 'like', '%' ."photo-bank". '%');
				// 	})->orderBy('id','desc')->get();

					
				// 	return view('site.partials.home.primary.style_2',compact('featuredSliderPosts','featuredSubCategories','galleryVideos','breakingNewss','featuredScheduledPostsAll','featuredScheduledPostsIds','galleryImages','language'));
	
				// }

				// else if(str_contains($slug, 'wealth') || str_contains($slug, 'دولت') || str_contains($slug,'ویلتھ'))
				// {
					
				// 	$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
	
				// 	// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1','category_id' => $category->id])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
				// 	$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
				// 		$query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility'=> 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
				// 	})
				// 	->where('category_id',$category->id)
				// 	->groupBy('post_id')
				// 	->orderby('post_id','desc')
				// 	->limit(10)
				// 	->get();
			
				// 	$featuredSliderPostsIds = $featuredSliderPosts->pluck('post_id')->toArray();
				// 	// $otherPosts = Post::where(['status' => 1,'category_id' => $category->id])->whereNotIn('id', $featuredSliderPostsIds)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
				// 	$otherPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
				// 		$query->where(['status' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})
				// 	->orderby('post_id','desc')
				// 	->where('category_id',$category->id)
				// 	->groupBy('post_id')

				// 	->paginate('4');

				// 	$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
				// 		return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
				// 			->where('breaking',1)
				// 			->where('visibility', 1)
				// 			->where('status', 1)
				// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 			->limit(10)->get();
				// 		});
				// 	// dd($other_posts);
				// 	// dd($featuredSliderPosts);
				// 	// $featuredSubCategories = SubCategory::where('category_id',$id)->get();
	
				// 	$galleryVideo = new GalleryVideo;
	
				// 	// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
					
				// 	$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
				// 	->leftJoin('videos','videos.id','gallery_videos.video_id')
				// 	->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
				// 	->where('albums.slug',"LIKE",'%wealth%')
				// 	->take(6)
				// 	->get();
				// 	// $galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
				// 	// ->leftJoin('videos','videos.id','gallery_videos.video_id')
				// 	// ->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
				// 	// ->where('albums.slug',"LIKE",'%wealth%')
				// 	// ->get();

				// 	$galleryImages = imagesGallery::leftJoin('albums','albums.id','gallery_images.album_id')->select('albums.*', 'gallery_images.*', 'gallery_images.id as id')->whereHas('album',function($query){
				// 		$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})
				// 	->where('albums.slug',"LIKE",'%wealth%')
				// 	->orderBy('gallery_images.created_at','desc')
				// 	->take(6) // Limit the results to the last 4 images
				// 	->get();

				// 	$audios = DB::table('audio')->limit(6)->get();


				// 	return view('site.partials.home.primary.style_4',compact('category','featuredSliderPosts','galleryVideos','otherPosts','breakingNewss','galleryImages','audios'));
	
				// }
				// else if($slug === "videos" || $slug === "ویڈیوز" )
				// {
				// 	$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
				// 	$albums = DB::table('albums')->select('*')->get();

				// 	$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
				// 	->leftJoin('videos','videos.id','gallery_videos.video_id')
				// 	->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
				// 	->orderBy('videos.id','desc')
				// 	->take(200)
				// 	->get();
					
				// 	$galleryImages = [];

				// 	return view('site.pages.gallery', compact('galleryVideos','slug','category','albums'));
					
				// 	// return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
	
				// }
				if($sub_class_id == "0" || $sub_class_id == 0)
				{
					$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

					$galleryImages = DB::table('gallery_images')
					->leftJoin("sub_categories","sub_categories.id","gallery_images.sub_category_id")
					->leftJoin("categories","categories.id","sub_categories.category_id")

					// // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
					->where('gallery_images.sub_category_id',$sub_category->id)
					// ->where('sub_categories.category_id',$category->id)
					// ->where('gallery_images.sub_class_id',$sub_class_id)
					// ->where('category_id',$category->id)
					->select("gallery_images.*","sub_categories.slug","sub_categories.sub_category_name","categories.category_name")
					->orderBy('gallery_images.id', 'desc')
					->get();
					// dd($galleryImages);
				
						// $galleryImages = imagesGallery::whereHas('album',function($query){
						// 	$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						// })->orderBy('created_at','desc')->get();
					

					$galleryVideos = [];

					$albums = DB::table('albums')->where('language','en')->select('*')->get();
					
					// return view('site.pages.gallery', compact('subClasses'));
					
					return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
					// return view('site.pages.gallery',compact('subClasses'));
				}
				else
				$subClasses = SubClass::where('sub_category_id',$id)->get();
				$subClassIds = SubClass::where('sub_category_id', $id)->pluck('id')->toArray();
				// dd($subClassIds);
				$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

				// dd($category);
				// dd($sub_category->id);
				$galleryImages = DB::table('gallery_images')
				->leftJoin("sub_categories","sub_categories.id","gallery_images.sub_category_id")
				->leftJoin("categories","categories.id","sub_categories.category_id")
				->whereNull('gallery_images.sub_class_id') // Only include records where sub_class_id is null
				// // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
				->where('gallery_images.sub_category_id',$sub_category->id)
				// ->where('gallery_images.sub_class_id',$sub_class_id)
				// ->where('gallery_images.category_id',$category->id)
				// ->whereNotIn('gallery_images.sub_class_id', $subClassIds)
				->select("gallery_images.*","sub_categories.slug","sub_categories.sub_category_name","categories.category_name")
				->orderBy('gallery_images.id', 'desc')
				->get();

				// $galleryImages = imagesGallery::whereHas('album',function($query){
				// 	$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// })->orderBy('created_at','desc')->get();

				// dd($galleryImages);
			// dd($subClasses);

					// $category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

					// $galleryImages = DB::table('gallery_images')
					// ->leftJoin("sub_categories","sub_categories.id","gallery_images.sub_category_id")
					// ->leftJoin("categories","categories.id","sub_categories.category_id")

					// // // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
					// ->where('gallery_images.sub_category_id',$sub_category->id)
					// // ->where('gallery_images.sub_class_id',$sub_class_id)
					// // ->where('category_id',$category->id)
					// ->select("gallery_images.*","sub_categories.slug","sub_categories.sub_category_name","categories.category_name")
					// ->orderBy('gallery_images.id', 'desc')
					// ->get();
					// dd($galleryImages);
				
					// 	$galleryImages = imagesGallery::whereHas('album',function($query){
					// 		$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
					// 	})->orderBy('created_at','desc')->get();
					

					// $galleryVideos = [];

					// $albums = DB::table('albums')->where('language','en')->select('*')->get();
					
					return view('site.pages.gallery', compact('subClasses','galleryImages'));
					
					// return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
	
				// }
				// else{
					
				// 	$posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
				// 		->where('status', 1)
				// 		->when(Sentinel::check() == false, function ($query) {
				// 			$query->where('auth_required', 0);
				// 		})
				// 		->orderBy('id', 'desc')
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->limit(6)
				// 		->get();
		
				// 	$totalPostCount = Post::where('category_id', $id)->where('visibility', 1)
				// 		->where('status', 1)
				// 		->when(Sentinel::check() == false, function ($query) {
				// 			$query->where('auth_required', 0);
				// 		})
				// 		->orderBy('id', 'desc')
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 		->count();
		
				// 	$widgetService = new WidgetService();
				// 	$widgets = $widgetService->getWidgetDetails();
		
				// 	//dd($relatedPost);
		
				// 	$tracker = new VisitorTracker();
				// 	$tracker->page_type = \App\Enums\VisitorPageType::PostByCategoryPage;
				// 	$tracker->url = \Request::url();
				// 	$tracker->source_url = \url()->previous();
				// 	$tracker->ip = \Request()->ip();
				// 	$tracker->agent_browser = UserAgentBrowser(\Request()->header('User-Agent'));
				// 	$tracker->save();
		
				// 	// $latest_posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
				// 	// 	->where('status', 1)
				// 	// 	->when(Sentinel::check() == false, function ($query) {
				// 	// 		$query->where('auth_required', 0);
				// 	// 	})
				// 	// 	->orderBy('id', 'desc')
				// 	// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// 	->latest()
				// 	// 	->take(3)
				// 	// 	->get();

				// 	// $latest_posts= PostCategory::Join('posts','posts.id','=','post_category.post_id')
				// 	// ->Join('categories','categories.id','=','post_category.category_id')
				// 	// ->where('categories.id', $id)
				// 	// ->where('posts.visibility', 1)
				// 	// ->where('posts.status', 1)
				// 	// ->when(Sentinel::check() == false, function ($query) {
				// 	// 	$query->where('posts.auth_required', 0);
				// 	// })
				// 	// ->orderBy('posts.id', 'desc')
				// 	// ->where('posts.language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// ->groupBy('posts.id','categories.id')
				// 	// ->selectRaw('posts.id as posts_id,categories.category_name')
				// 	// ->take(3)
				// 	// ->get();

					
				// 	$latest_posts = PostCategory::with(['post', 'category'])
				// 	->whereHas('post', function ($query) {
				// 		$query
				// 		->where('featured','1')->where('visibility', 1)
				// 		->where('status', 1)
				// 		->when(Sentinel::check() == false, function ($query) {
				// 				$query->where('auth_required', 0);
				// 		})
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})
				// 	->where('category_id', $id)
				// 	->orderBy('post_id', 'desc')
				// 	// ->latest()
				// 	// ->take(3)
				// 	->get();

					
				// 	$latest_ids = $latest_posts->pluck('post_id')->toArray();
					
				// 	// $other_posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
				// 	// 	->where('status', 1)
				// 	// 	->when(Sentinel::check() == false, function ($query) {
				// 	// 		$query->where('auth_required', 0);
				// 	// 	})
				// 	// 	->orderBy('id', 'desc')
				// 	// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// 	->latest()
				// 	// 	->whereNotIn('id',$latest_ids)
				// 	// 	->paginate('50');
					
				// 	$other_posts = PostCategory::with(['post', 'category'])
				// 	->whereHas('post', function ($query) {
				// 		$query->where('status', 1)
				// 		->when(Sentinel::check() == false, function ($query) {
				// 			$query->where('auth_required', 0);
				// 	})->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})
				// 	->where('category_id', $id)
				// 	->orderBy('post_id','desc')
				// 	->paginate('50');
					
				// 	$featuredSliderPosts = Post::where(['featured'=>1,'status' => 1,'slider' =>'1','category_id' => $category->id])->where('visibility', 1)
				// 	->where('status', 1)
				// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with('category')->get();
				

				// 	// $random_posts = Post::with(['image', 'user'])->where('visibility', 1)
				// 	// ->where('status', 1)
				// 	// ->when(Sentinel::check() == false, function ($query) {
				// 	// 	$query->where('auth_required', 0);
				// 	// })->orderBy('id', 'desc')
				// 	// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// ->get();


					
				// 	// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id'=> $category->id])
				// 	// ->whereDate('duration', Carbon::now()->toDateString())
				// 	// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 	// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// ->orderBy('order','asc')
				// 	// ->limit(3)
				// 	// ->get();

						
				// 	$featuredScheduledPosts = PostCategory::with(['post', 'category'])
				// 	->whereHas('post', function ($query) {
				// 		$query->where('featured','1')
				// 		->where('visibility', 1)
				// 		->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
				// 		// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 		->orderBy('order', 'asc');
				// 	})
				// 	->where('category_id', $id)
				// 	->orderBy('post_id','desc')
				// 	->take(3)
				// 	->get();

				// 	$featuredScheduledPostsIds = $featuredScheduledPosts->pluck('post_id')->toArray();


				// 	$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
				// 		return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
				// 			->where('breaking',1)
				// 			->where('visibility', 1)
				// 			->where('status', 1)
				// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 			->limit(10)->get();
				// 		});
					
				// 	// $random_posts = Post::with(['image', 'user'])->where('visibility', 1)
				// 	// ->where('status', 1)
				// 	// ->when(Sentinel::check() == false, function ($query) {
				// 	// 	$query->where('auth_required', 0);
				// 	// });
					
				// 	return view('site.pages.category_posts', compact('category','posts', 'widgets', 'totalPostCount', 'id','latest_posts','other_posts','featuredSliderPosts','featuredScheduledPosts','breakingNewss','featuredScheduledPostsIds'));
				// }
			}
			
			
		} catch (\Exception $e) {
			\Log::info($e);
			return $e->getMessage();
			return view('site.pages.404');
		}
	}

	public function postByClassNameDetail($category_id,$slug,$sub_category_id,$sub_class_id)
	{
		// dd($category_id,$slug,$sub_category_id,$sub_class_id);
		// dd($slug);
		// dd($category_slug);
		// dd($category_name);

		try {

			$subClassName = SubClass::where('id', $sub_class_id)->select('sub_class_name')->first();

			$sub_category = SubCategory::where('id', $sub_category_id)->first();

			$category = Category::where('id', $category_id)->first();
			// dd($sub_category, $category);

			if(isset($category->category_name))
			{
				$category_name = $category->category_name;
			}
			else
			$category_name = 'Photos';
			// dd($category,$sub_category);
			// dd($category_name);
			$locale  = Config::get('app.locale');

			$language =  Language::where('code',$locale)->first();
			if(isset($sub_category->id))
			{
				$id = $sub_category->id;
			
				// dd($id);
				// if(str_contains($slug, 'xinhua') || str_contains($slug, 'شِنہوا') || str_contains($slug, 'شنہوا'))
				// {
					
				// 	$xinhuaCategory = Category::where('slug', 'like', '%' .$slug. '%')->first();
				// 	$category_id = $xinhuaCategory->id;
					
				// 	// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1'])->with(['postCategory'])->whereHas('postCategory', function($query) use ($category_id){ 
				// 	// 	$query->where('category_id', $category_id);
				// 	//  })->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
				// 	$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
				// 		$query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
				// 	})
				// 	->where('category_id',$xinhuaCategory->id)
				// 	->groupBy('post_id')
				// 	->orderBy('id','DESC')
				// 	->limit(10)
				// 	->get();

				// 	$featuredSubCategories = SubCategory::where('category_id',$category_id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
				// 	$galleryVideos = GalleryVideo::where('video_url_type','=', 'mp4_url')->orWhereNull('video_url_type')->get();

				// 	// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
				// 	$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
				// 		return Post::select('id', 'slug', 'title','updated_at')->orderBy('created_at','desc')
				// 			->where('breaking',1)
				// 			->where('visibility', 1)
				// 			->where('status', 1)
				// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 			->limit(10)->get();
				// 		});

				// 	// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id' => $xinhuaCategory->id])
				// 	// ->whereDate('duration', Carbon::now()->toDateString())
				// 	// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 	// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// ->orderBy('order','asc')
				// 	// ->limit(3)
				// 	// ->get();

				// 	$featuredScheduledPostsAll = PostCategory::with(['post','category'])->whereHas('post', function ($query) {
				// 		$query->where('featured','1')
				// 		->where('visibility', 1)
				// 		->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
				// 		// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 		->orderBy('order','asc');
				// 	})->where('category_id',$xinhuaCategory->id)
				// 	// ->groupBy('post_id')

				// 	->get();

				// 	$featuredScheduledPostsIds = $featuredScheduledPostsAll->pluck('post_id')->toArray();

				// 	$galleryImages = imagesGallery::whereHas('album',function($query){
				// 		$query->where('slug', 'like', '%' ."photo-bank". '%');
				// 	})->orderBy('id','desc')->get();

					
				// 	return view('site.partials.home.primary.style_2',compact('featuredSliderPosts','featuredSubCategories','galleryVideos','breakingNewss','featuredScheduledPostsAll','featuredScheduledPostsIds','galleryImages','language'));
	
				// }

				// else if(str_contains($slug, 'wealth') || str_contains($slug, 'دولت') || str_contains($slug,'ویلتھ'))
				// {
					
				// 	$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
	
				// 	// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1','category_id' => $category->id])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
				// 	$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
				// 		$query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility'=> 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
				// 	})
				// 	->where('category_id',$category->id)
				// 	->groupBy('post_id')
				// 	->orderby('post_id','desc')
				// 	->limit(10)
				// 	->get();
			
				// 	$featuredSliderPostsIds = $featuredSliderPosts->pluck('post_id')->toArray();
				// 	// $otherPosts = Post::where(['status' => 1,'category_id' => $category->id])->whereNotIn('id', $featuredSliderPostsIds)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
				// 	$otherPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
				// 		$query->where(['status' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})
				// 	->orderby('post_id','desc')
				// 	->where('category_id',$category->id)
				// 	->groupBy('post_id')

				// 	->paginate('4');

				// 	$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
				// 		return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
				// 			->where('breaking',1)
				// 			->where('visibility', 1)
				// 			->where('status', 1)
				// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 			->limit(10)->get();
				// 		});
				// 	// dd($other_posts);
				// 	// dd($featuredSliderPosts);
				// 	// $featuredSubCategories = SubCategory::where('category_id',$id)->get();
	
				// 	$galleryVideo = new GalleryVideo;
	
				// 	// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
					
				// 	$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
				// 	->leftJoin('videos','videos.id','gallery_videos.video_id')
				// 	->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
				// 	->where('albums.slug',"LIKE",'%wealth%')
				// 	->take(6)
				// 	->get();
				// 	// $galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
				// 	// ->leftJoin('videos','videos.id','gallery_videos.video_id')
				// 	// ->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
				// 	// ->where('albums.slug',"LIKE",'%wealth%')
				// 	// ->get();

				// 	$galleryImages = imagesGallery::leftJoin('albums','albums.id','gallery_images.album_id')->select('albums.*', 'gallery_images.*', 'gallery_images.id as id')->whereHas('album',function($query){
				// 		$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})
				// 	->where('albums.slug',"LIKE",'%wealth%')
				// 	->orderBy('gallery_images.created_at','desc')
				// 	->take(6) // Limit the results to the last 4 images
				// 	->get();

				// 	$audios = DB::table('audio')->limit(6)->get();


				// 	return view('site.partials.home.primary.style_4',compact('category','featuredSliderPosts','galleryVideos','otherPosts','breakingNewss','galleryImages','audios'));
	
				// }
				// else if($slug === "videos" || $slug === "ویڈیوز" )
				// {
				// 	$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
				// 	$albums = DB::table('albums')->select('*')->get();

				// 	$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
				// 	->leftJoin('videos','videos.id','gallery_videos.video_id')
				// 	->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
				// 	->orderBy('videos.id','desc')
				// 	->take(200)
				// 	->get();
					
				// 	$galleryImages = [];

				// 	return view('site.pages.gallery', compact('galleryVideos','slug','category','albums'));
					
				// 	// return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
	
				// }
				if($category_name === "Photos" || $category_name === "تصاویر")
				{
					$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

					$galleryImages = DB::table('gallery_images')
					->leftJoin("sub_categories","sub_categories.id","gallery_images.sub_category_id")
					->leftJoin("categories","categories.id","sub_categories.category_id")

					// // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
					->where('gallery_images.sub_category_id',$sub_category->id)
					->where('gallery_images.sub_class_id',$sub_class_id)
					// ->where('category_id',$category->id)
					->select("gallery_images.*","sub_categories.slug","sub_categories.sub_category_name","categories.category_name")
					->orderBy('gallery_images.id', 'desc')
					->get();
					// dd($galleryImages);
				
				// 	$galleryImages = imagesGallery::whereHas('album',function($query){
				// 		$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})->orderBy('created_at','desc')->get();
					

					$galleryVideos = [];

					$albums = DB::table('albums')->where('language','en')->select('*')->get();
					
					return view('site.pages.gallery', compact('galleryImages','slug','category','albums'));
					
					// return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
	
				}

				else if($category_name === "INP-Wealthpk" || $category_name === "آئی این پی ویلتھ پی کے")
				{
					// dd($sub_category->id,$sub_class_id);
					$galleryImages = DB::table('gallery_images')
					->leftJoin("albums","albums.id","gallery_images.album_id")
					// // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
					->where('gallery_images.sub_category_id',$sub_category->id)
					->where('gallery_images.sub_class_id',$sub_class_id)
					
					// ->where('category_id',$category->id)
					->select("gallery_images.*")
					->orderBy('gallery_images.id', 'desc')
					->get();
					// dd($galleryImages);
				
				// 	$galleryImages = imagesGallery::whereHas('album',function($query){
				// 		$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})->orderBy('created_at','desc')->get();
					

				$subCategory = $sub_category;
					$galleryVideos = [];

					$albums = DB::table('albums')->where('language','en')->select('*')->get();
					
					return view('site.pages.wpk_photos',compact('galleryVideos','galleryImages','slug','category','subCategory','language', 'subClassName'));

					// return view('site.pages.gallery', compact('galleryImages','slug','category','albums'));
					
					// return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
	
				}
				// else{
					
				// 	$posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
				// 		->where('status', 1)
				// 		->when(Sentinel::check() == false, function ($query) {
				// 			$query->where('auth_required', 0);
				// 		})
				// 		->orderBy('id', 'desc')
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->limit(6)
				// 		->get();
		
				// 	$totalPostCount = Post::where('category_id', $id)->where('visibility', 1)
				// 		->where('status', 1)
				// 		->when(Sentinel::check() == false, function ($query) {
				// 			$query->where('auth_required', 0);
				// 		})
				// 		->orderBy('id', 'desc')
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 		->count();
		
				// 	$widgetService = new WidgetService();
				// 	$widgets = $widgetService->getWidgetDetails();
		
				// 	//dd($relatedPost);
		
				// 	$tracker = new VisitorTracker();
				// 	$tracker->page_type = \App\Enums\VisitorPageType::PostByCategoryPage;
				// 	$tracker->url = \Request::url();
				// 	$tracker->source_url = \url()->previous();
				// 	$tracker->ip = \Request()->ip();
				// 	$tracker->agent_browser = UserAgentBrowser(\Request()->header('User-Agent'));
				// 	$tracker->save();
		
				// 	// $latest_posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
				// 	// 	->where('status', 1)
				// 	// 	->when(Sentinel::check() == false, function ($query) {
				// 	// 		$query->where('auth_required', 0);
				// 	// 	})
				// 	// 	->orderBy('id', 'desc')
				// 	// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// 	->latest()
				// 	// 	->take(3)
				// 	// 	->get();

				// 	// $latest_posts= PostCategory::Join('posts','posts.id','=','post_category.post_id')
				// 	// ->Join('categories','categories.id','=','post_category.category_id')
				// 	// ->where('categories.id', $id)
				// 	// ->where('posts.visibility', 1)
				// 	// ->where('posts.status', 1)
				// 	// ->when(Sentinel::check() == false, function ($query) {
				// 	// 	$query->where('posts.auth_required', 0);
				// 	// })
				// 	// ->orderBy('posts.id', 'desc')
				// 	// ->where('posts.language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// ->groupBy('posts.id','categories.id')
				// 	// ->selectRaw('posts.id as posts_id,categories.category_name')
				// 	// ->take(3)
				// 	// ->get();

					
				// 	$latest_posts = PostCategory::with(['post', 'category'])
				// 	->whereHas('post', function ($query) {
				// 		$query
				// 		->where('featured','1')->where('visibility', 1)
				// 		->where('status', 1)
				// 		->when(Sentinel::check() == false, function ($query) {
				// 				$query->where('auth_required', 0);
				// 		})
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})
				// 	->where('category_id', $id)
				// 	->orderBy('post_id', 'desc')
				// 	// ->latest()
				// 	// ->take(3)
				// 	->get();

					
				// 	$latest_ids = $latest_posts->pluck('post_id')->toArray();
					
				// 	// $other_posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
				// 	// 	->where('status', 1)
				// 	// 	->when(Sentinel::check() == false, function ($query) {
				// 	// 		$query->where('auth_required', 0);
				// 	// 	})
				// 	// 	->orderBy('id', 'desc')
				// 	// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// 	->latest()
				// 	// 	->whereNotIn('id',$latest_ids)
				// 	// 	->paginate('50');
					
				// 	$other_posts = PostCategory::with(['post', 'category'])
				// 	->whereHas('post', function ($query) {
				// 		$query->where('status', 1)
				// 		->when(Sentinel::check() == false, function ($query) {
				// 			$query->where('auth_required', 0);
				// 	})->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})
				// 	->where('category_id', $id)
				// 	->orderBy('post_id','desc')
				// 	->paginate('50');
					
				// 	$featuredSliderPosts = Post::where(['featured'=>1,'status' => 1,'slider' =>'1','category_id' => $category->id])->where('visibility', 1)
				// 	->where('status', 1)
				// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with('category')->get();
				

				// 	// $random_posts = Post::with(['image', 'user'])->where('visibility', 1)
				// 	// ->where('status', 1)
				// 	// ->when(Sentinel::check() == false, function ($query) {
				// 	// 	$query->where('auth_required', 0);
				// 	// })->orderBy('id', 'desc')
				// 	// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// ->get();


					
				// 	// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id'=> $category->id])
				// 	// ->whereDate('duration', Carbon::now()->toDateString())
				// 	// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 	// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// ->orderBy('order','asc')
				// 	// ->limit(3)
				// 	// ->get();

						
				// 	$featuredScheduledPosts = PostCategory::with(['post', 'category'])
				// 	->whereHas('post', function ($query) {
				// 		$query->where('featured','1')
				// 		->where('visibility', 1)
				// 		->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
				// 		// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 		->orderBy('order', 'asc');
				// 	})
				// 	->where('category_id', $id)
				// 	->orderBy('post_id','desc')
				// 	->take(3)
				// 	->get();

				// 	$featuredScheduledPostsIds = $featuredScheduledPosts->pluck('post_id')->toArray();


				// 	$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
				// 		return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
				// 			->where('breaking',1)
				// 			->where('visibility', 1)
				// 			->where('status', 1)
				// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 			->limit(10)->get();
				// 		});
					
				// 	// $random_posts = Post::with(['image', 'user'])->where('visibility', 1)
				// 	// ->where('status', 1)
				// 	// ->when(Sentinel::check() == false, function ($query) {
				// 	// 	$query->where('auth_required', 0);
				// 	// });
					
				// 	return view('site.pages.category_posts', compact('category','posts', 'widgets', 'totalPostCount', 'id','latest_posts','other_posts','featuredSliderPosts','featuredScheduledPosts','breakingNewss','featuredScheduledPostsIds'));
				// }
			}
			else
			{
				if($category_name === "Photos" || $category_name === "تصاویر")
				{

					$galleryImages = DB::table('gallery_images')
					->leftJoin("sub_categories","sub_categories.id","gallery_images.sub_category_id")
					->leftJoin("categories","categories.id","sub_categories.category_id")

					// // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
					// ->where('gallery_images.sub_category_id',$sub_category->id)
					// ->where('gallery_images.sub_class_id',$sub_class_id)
					// ->where('category_id',$category->id)
					->where('gallery_images.language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
					->select("gallery_images.*","sub_categories.slug","sub_categories.sub_category_name","categories.category_name")
					->orderBy('gallery_images.id', 'desc')
					->get();
					// dd($galleryImages);
				
				// 	$galleryImages = imagesGallery::whereHas('album',function($query){
				// 		$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})->orderBy('created_at','desc')->get();
					

					$galleryVideos = [];

					$albums = DB::table('albums')->where('language','en')->select('*')->get();
					
					return view('site.pages.gallery', compact('galleryImages','slug','albums'));
					
					// return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
	
				}
			}
			
			
		} catch (\Exception $e) {
			\Log::info($e);
			return $e->getMessage();
			return view('site.pages.404');
		}
	}

	public function postByCategoryName($category,$slug,$category_name)
	{
		dd($category,$slug,$category_name);
		// dd($category_slug,$slug,$category_name);
		// dd($slug);
		// dd($category_slug);
		// dd($category_name);
		$sub_category_id = $category_name;
		$category_id = $category;

		try {
			$sub_category = SubCategory::where('id', $sub_category_id)->first();

			$category = Category::where('id', $category_id)->first();

			// dd($sub_category);
			$locale  = Config::get('app.locale');

			if(isset($category->category_name))
			{
				$category_name = $category->category_name;
			}
			else
			$category_name = 'Photos';

			// dd($category_name);
			$language =  Language::where('code',$locale)->first();
			if(isset($sub_category->id))
			{
				$id = $sub_category->id;
			
				// if(str_contains($slug, 'xinhua') || str_contains($slug, 'شِنہوا') || str_contains($slug, 'شنہوا'))
				// {
					
				// 	$xinhuaCategory = Category::where('slug', 'like', '%' .$slug. '%')->first();
				// 	$category_id = $xinhuaCategory->id;
					
				// 	// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1'])->with(['postCategory'])->whereHas('postCategory', function($query) use ($category_id){ 
				// 	// 	$query->where('category_id', $category_id);
				// 	//  })->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
				// 	$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
				// 		$query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
				// 	})
				// 	->where('category_id',$xinhuaCategory->id)
				// 	->groupBy('post_id')
				// 	->orderBy('id','DESC')
				// 	->limit(10)
				// 	->get();

				// 	$featuredSubCategories = SubCategory::where('category_id',$category_id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
				// 	$galleryVideos = GalleryVideo::where('video_url_type','=', 'mp4_url')->orWhereNull('video_url_type')->get();

				// 	// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
				// 	$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
				// 		return Post::select('id', 'slug', 'title','updated_at')->orderBy('created_at','desc')
				// 			->where('breaking',1)
				// 			->where('visibility', 1)
				// 			->where('status', 1)
				// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 			->limit(10)->get();
				// 		});

				// 	// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id' => $xinhuaCategory->id])
				// 	// ->whereDate('duration', Carbon::now()->toDateString())
				// 	// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 	// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// ->orderBy('order','asc')
				// 	// ->limit(3)
				// 	// ->get();

				// 	$featuredScheduledPostsAll = PostCategory::with(['post','category'])->whereHas('post', function ($query) {
				// 		$query->where('featured','1')
				// 		->where('visibility', 1)
				// 		->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
				// 		// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 		->orderBy('order','asc');
				// 	})->where('category_id',$xinhuaCategory->id)
				// 	// ->groupBy('post_id')

				// 	->get();

				// 	$featuredScheduledPostsIds = $featuredScheduledPostsAll->pluck('post_id')->toArray();

				// 	$galleryImages = imagesGallery::whereHas('album',function($query){
				// 		$query->where('slug', 'like', '%' ."photo-bank". '%');
				// 	})->orderBy('id','desc')->get();

					
				// 	return view('site.partials.home.primary.style_2',compact('featuredSliderPosts','featuredSubCategories','galleryVideos','breakingNewss','featuredScheduledPostsAll','featuredScheduledPostsIds','galleryImages','language'));
	
				// }

				// else if(str_contains($slug, 'wealth') || str_contains($slug, 'دولت') || str_contains($slug,'ویلتھ'))
				// {
					
				// 	$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
	
				// 	// $featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'slider' =>'1','category_id' => $category->id])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
				// 	$featuredSliderPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
				// 		$query->where(['featured'=>'1','status' => 1,'slider' =>'1','visibility'=> 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with(['bannerImage']);
				// 	})
				// 	->where('category_id',$category->id)
				// 	->groupBy('post_id')
				// 	->orderby('post_id','desc')
				// 	->limit(10)
				// 	->get();
			
				// 	$featuredSliderPostsIds = $featuredSliderPosts->pluck('post_id')->toArray();
				// 	// $otherPosts = Post::where(['status' => 1,'category_id' => $category->id])->whereNotIn('id', $featuredSliderPostsIds)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
					
				// 	$otherPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
				// 		$query->where(['status' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})
				// 	->orderby('post_id','desc')
				// 	->where('category_id',$category->id)
				// 	->groupBy('post_id')

				// 	->paginate('4');

				// 	$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
				// 		return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
				// 			->where('breaking',1)
				// 			->where('visibility', 1)
				// 			->where('status', 1)
				// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 			->limit(10)->get();
				// 		});
				// 	// dd($other_posts);
				// 	// dd($featuredSliderPosts);
				// 	// $featuredSubCategories = SubCategory::where('category_id',$id)->get();
	
				// 	$galleryVideo = new GalleryVideo;
	
				// 	// $galleryVideos = $galleryVideo->getYoutubeVideoDetail();
					
				// 	$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
				// 	->leftJoin('videos','videos.id','gallery_videos.video_id')
				// 	->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
				// 	->where('albums.slug',"LIKE",'%wealth%')
				// 	->take(6)
				// 	->get();
				// 	// $galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
				// 	// ->leftJoin('videos','videos.id','gallery_videos.video_id')
				// 	// ->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
				// 	// ->where('albums.slug',"LIKE",'%wealth%')
				// 	// ->get();

				// 	$galleryImages = imagesGallery::leftJoin('albums','albums.id','gallery_images.album_id')->select('albums.*', 'gallery_images.*', 'gallery_images.id as id')->whereHas('album',function($query){
				// 		$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})
				// 	->where('albums.slug',"LIKE",'%wealth%')
				// 	->orderBy('gallery_images.created_at','desc')
				// 	->take(6) // Limit the results to the last 4 images
				// 	->get();

				// 	$audios = DB::table('audio')->limit(6)->get();


				// 	return view('site.partials.home.primary.style_4',compact('category','featuredSliderPosts','galleryVideos','otherPosts','breakingNewss','galleryImages','audios'));
	
				// }
				// else if($slug === "videos" || $slug === "ویڈیوز" )
				// {
				// 	$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
				// 	$albums = DB::table('albums')->select('*')->get();

				// 	$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
				// 	->leftJoin('videos','videos.id','gallery_videos.video_id')
				// 	->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
				// 	->orderBy('videos.id','desc')
				// 	->take(200)
				// 	->get();
					
				// 	$galleryImages = [];

				// 	return view('site.pages.gallery', compact('galleryVideos','slug','category','albums'));
					
				// 	// return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
	
				// }
				if($category_name === "Photos" || $category_name === "تصاویر")
				{
					$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

					$galleryImages = DB::table('gallery_images')
					->leftJoin("sub_categories","sub_categories.id","gallery_images.sub_category_id")
					->leftJoin("categories","categories.id","sub_categories.category_id")

					// // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
					->where('gallery_images.sub_category_id',$sub_category->id)
					// ->where('category_id',$category->id)
					->select("gallery_images.*","sub_categories.slug","sub_categories.sub_category_name","categories.category_name")
					->orderBy('gallery_images.id', 'desc')
					->get();
					// dd($galleryImages);
				
				// 	$galleryImages = imagesGallery::whereHas('album',function($query){
				// 		$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})->orderBy('created_at','desc')->get();
					

					$galleryVideos = [];

					$albums = DB::table('albums')->where('language','en')->select('*')->get();
					
					return view('site.pages.gallery', compact('galleryImages','slug','category','albums'));
					
					// return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
	
				}
				// else{
					
				// 	$posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
				// 		->where('status', 1)
				// 		->when(Sentinel::check() == false, function ($query) {
				// 			$query->where('auth_required', 0);
				// 		})
				// 		->orderBy('id', 'desc')
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->limit(6)
				// 		->get();
		
				// 	$totalPostCount = Post::where('category_id', $id)->where('visibility', 1)
				// 		->where('status', 1)
				// 		->when(Sentinel::check() == false, function ($query) {
				// 			$query->where('auth_required', 0);
				// 		})
				// 		->orderBy('id', 'desc')
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 		->count();
		
				// 	$widgetService = new WidgetService();
				// 	$widgets = $widgetService->getWidgetDetails();
		
				// 	//dd($relatedPost);
		
				// 	$tracker = new VisitorTracker();
				// 	$tracker->page_type = \App\Enums\VisitorPageType::PostByCategoryPage;
				// 	$tracker->url = \Request::url();
				// 	$tracker->source_url = \url()->previous();
				// 	$tracker->ip = \Request()->ip();
				// 	$tracker->agent_browser = UserAgentBrowser(\Request()->header('User-Agent'));
				// 	$tracker->save();
		
				// 	// $latest_posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
				// 	// 	->where('status', 1)
				// 	// 	->when(Sentinel::check() == false, function ($query) {
				// 	// 		$query->where('auth_required', 0);
				// 	// 	})
				// 	// 	->orderBy('id', 'desc')
				// 	// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// 	->latest()
				// 	// 	->take(3)
				// 	// 	->get();

				// 	// $latest_posts= PostCategory::Join('posts','posts.id','=','post_category.post_id')
				// 	// ->Join('categories','categories.id','=','post_category.category_id')
				// 	// ->where('categories.id', $id)
				// 	// ->where('posts.visibility', 1)
				// 	// ->where('posts.status', 1)
				// 	// ->when(Sentinel::check() == false, function ($query) {
				// 	// 	$query->where('posts.auth_required', 0);
				// 	// })
				// 	// ->orderBy('posts.id', 'desc')
				// 	// ->where('posts.language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// ->groupBy('posts.id','categories.id')
				// 	// ->selectRaw('posts.id as posts_id,categories.category_name')
				// 	// ->take(3)
				// 	// ->get();

					
				// 	$latest_posts = PostCategory::with(['post', 'category'])
				// 	->whereHas('post', function ($query) {
				// 		$query
				// 		->where('featured','1')->where('visibility', 1)
				// 		->where('status', 1)
				// 		->when(Sentinel::check() == false, function ($query) {
				// 				$query->where('auth_required', 0);
				// 		})
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})
				// 	->where('category_id', $id)
				// 	->orderBy('post_id', 'desc')
				// 	// ->latest()
				// 	// ->take(3)
				// 	->get();

					
				// 	$latest_ids = $latest_posts->pluck('post_id')->toArray();
					
				// 	// $other_posts = Post::with(['image', 'user'])->where('category_id', $id)->where('visibility', 1)
				// 	// 	->where('status', 1)
				// 	// 	->when(Sentinel::check() == false, function ($query) {
				// 	// 		$query->where('auth_required', 0);
				// 	// 	})
				// 	// 	->orderBy('id', 'desc')
				// 	// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// 	->latest()
				// 	// 	->whereNotIn('id',$latest_ids)
				// 	// 	->paginate('50');
					
				// 	$other_posts = PostCategory::with(['post', 'category'])
				// 	->whereHas('post', function ($query) {
				// 		$query->where('status', 1)
				// 		->when(Sentinel::check() == false, function ($query) {
				// 			$query->where('auth_required', 0);
				// 	})->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
				// 	})
				// 	->where('category_id', $id)
				// 	->orderBy('post_id','desc')
				// 	->paginate('50');
					
				// 	$featuredSliderPosts = Post::where(['featured'=>1,'status' => 1,'slider' =>'1','category_id' => $category->id])->where('visibility', 1)
				// 	->where('status', 1)
				// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->with('category')->get();
				

				// 	// $random_posts = Post::with(['image', 'user'])->where('visibility', 1)
				// 	// ->where('status', 1)
				// 	// ->when(Sentinel::check() == false, function ($query) {
				// 	// 	$query->where('auth_required', 0);
				// 	// })->orderBy('id', 'desc')
				// 	// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// ->get();


					
				// 	// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id'=> $category->id])
				// 	// ->whereDate('duration', Carbon::now()->toDateString())
				// 	// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 	// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 	// ->orderBy('order','asc')
				// 	// ->limit(3)
				// 	// ->get();

						
				// 	$featuredScheduledPosts = PostCategory::with(['post', 'category'])
				// 	->whereHas('post', function ($query) {
				// 		$query->where('featured','1')
				// 		->where('visibility', 1)
				// 		->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
				// 		// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
				// 		->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 		->orderBy('order', 'asc');
				// 	})
				// 	->where('category_id', $id)
				// 	->orderBy('post_id','desc')
				// 	->take(3)
				// 	->get();

				// 	$featuredScheduledPostsIds = $featuredScheduledPosts->pluck('post_id')->toArray();


				// 	$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
				// 		return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
				// 			->where('breaking',1)
				// 			->where('visibility', 1)
				// 			->where('status', 1)
				// 			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
				// 			->limit(10)->get();
				// 		});
					
				// 	// $random_posts = Post::with(['image', 'user'])->where('visibility', 1)
				// 	// ->where('status', 1)
				// 	// ->when(Sentinel::check() == false, function ($query) {
				// 	// 	$query->where('auth_required', 0);
				// 	// });
					
				// 	return view('site.pages.category_posts', compact('category','posts', 'widgets', 'totalPostCount', 'id','latest_posts','other_posts','featuredSliderPosts','featuredScheduledPosts','breakingNewss','featuredScheduledPostsIds'));
				// }
			}
				else
				{
					// dd("hee");
					if($category_name === "Photos" || $category_name === "تصاویر")
					{
	
						$galleryImages = DB::table('gallery_images')
						->leftJoin("sub_categories","sub_categories.id","gallery_images.sub_category_id")
						->leftJoin("categories","categories.id","sub_categories.category_id")
	
						// // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
						// ->where('gallery_images.sub_category_id',$sub_category->id)
						// ->where('gallery_images.sub_class_id',$sub_class_id)
						// ->where('category_id',$category->id)
						->where('gallery_images.language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
						->select("gallery_images.*","sub_categories.slug","sub_categories.sub_category_name","categories.category_name")
						->orderBy('gallery_images.id', 'desc')
						->get();
						// dd($galleryImages);
					
					// 	$galleryImages = imagesGallery::whereHas('album',function($query){
					// 		$query->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
					// 	})->orderBy('created_at','desc')->get();
						
	
						$galleryVideos = [];
	
						$albums = DB::table('albums')->where('language','en')->select('*')->get();
						
						return view('site.pages.gallery', compact('galleryImages','slug','albums'));
						
						// return view('site.pages.gallery',compact('galleryVideos','slug','galleryImages'));
		
					}
				}
			
			
		} catch (\Exception $e) {
			\Log::info($e);
			return $e->getMessage();
			return view('site.pages.404');
		}
	}
	public function postByVideoCategory($category_slug,$slug)
	{
		// dd($category_slug);
		// dd($category_name);

		try {
			$sub_category = SubCategory::where('slug', $slug)->where('category_id', $category_slug)->first();

			$locale  = Config::get('app.locale');

			$language =  Language::where('code',$locale)->first();
			if(isset($sub_category->id))
			{
				$id = $sub_category->id;
			
					$category = Category::where('slug', 'like', '%' . $slug . '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

					$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
					->leftJoin('videos','videos.id','gallery_videos.video_id')
					->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
					->where('gallery_videos.sub_category_id',$id)
					->get();
					// $galleryVideos = [];

					$albums = DB::table('albums')->where('language','en')->select('*')->get();
					
					return view('site.pages.gallery', compact('galleryVideos','slug','category','albums'));
					
	
			}
			
			
		} catch (\Exception $e) {
			\Log::info($e);
			return $e->getMessage();
			return view('site.pages.404');
		}
	}
	//post by sub category

	public function getReadMorePostCategory(Request $request)
	{

		$skip = $request->last_id * 6;
		$postCount = Post::where('category_id', $request->category_id)->where('visibility', 1)
			->where('status', 1)
			->when(Sentinel::check() == false, function ($query) {
				$query->where('auth_required', 0);
			})
			->orderBy('id', 'desc')
			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
			->count();

		$hideReadMore = 0;
		if ($skip >= $postCount) {
			$hideReadMore = 1;
		}
		$posts = Post::with(['image', 'user'])->where('category_id', $request->category_id)->where('visibility', 1)
			->where('status', 1)
			->when(Sentinel::check() == false, function ($query) {
				$query->where('auth_required', 0);
			})
			->orderBy('id', 'desc')
			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->limit(6)->skip($skip)->get();

		$allPosts = [];
		foreach ($posts as $post) {
			$appendRow = '';
			$appendRow .= "<div class='sg-post medium-post-style-1'>";
			$appendRow .= "<div class='entry-header'>";
			$appendRow .= "<div class='entry-thumbnail'>";
			$appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . "'>";

			if (isFileExist($post->image, $result = @$post->image->medium_image)) {
				$appendRow .= "<img  src=' " . basePath($post->image) . '/' . $result . " ' class='img-fluid'   alt='" . $post->title . "  '>";
			} else {
				$appendRow .= "<img src='" . static_asset('default-image/default-240x160.png') . " '  class='img-fluid'   alt='" . $post->title . "' >";
			}
			$appendRow .= "</a>";
			$appendRow .= "</div>";
			if ($post->post_type == "video"):
				$appendRow .= "<div class='video-icon large-block'>";
				$appendRow .= "<img src='" . static_asset('default-image/video-icon.svg') . " ' alt='video-icon' >";
				$appendRow .= "</div>";
			elseif ($post->post_type == "audio"):
				$appendRow .= "<div class='video-icon large-block'>";
				$appendRow .= "<img src='" . static_asset('default-image/audio-icon.svg') . " ' alt='audio-icon' >";
				$appendRow .= "</div>";
			endif;
//            $appendRow .= "<div class='category'>";
//            $appendRow .= "<ul class='global-list'>";
//            if ($post->category != "") :
//                $appendRow .= "<li><a href='" . url('category', $post->category->slug) . "'> " . $post->category->category_name . "</a></li>";
//            endif;
//            $appendRow .= "</ul>";
//            $appendRow .= "</div>";
			$appendRow .= "</div>";
			$appendRow .= "<div class='entry-content align-self-center'>";
			$appendRow .= "<h3 class='entry-title'>";
			$appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . " '> " . \Illuminate\Support\Str::limit($post->title, 60) . " ";
			$appendRow .= "</a>";
			$appendRow .= "</h3>";

			$appendRow .= "<div class='entry-meta mb-2'>";
			$appendRow .= "<ul class='global-list'>";
			$appendRow .= "<li> " . __('post_by') . " <a href='" . route('site.author', ['id' => $post->user->id]) . "'> " . data_get($post, 'user.first_name') . " </a></li>";
			$appendRow .= "<li><a href='" . route('article.date', date('Y-m-d', strtotime($post->updated_at))) . "'> " . $post->updated_at->format('F j, Y') . "</a></li>";
			$appendRow .= "</ul>";
			$appendRow .= "</div> ";
			$appendRow .= "<p>" . strip_tags(\Illuminate\Support\Str::limit($post->content, 150)) . "</p>";
			$appendRow .= "</div>";
			$appendRow .= "</div>";

			$allPosts[] = $appendRow;

		}
		return response()->json([$allPosts, $hideReadMore]);
	}

	public function postBySubCategory($category_slug,$slug)
	{
		// dd($category_slug,$slug);
	
		try {

			$category = Category::where('slug',$category_slug)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();

			// dd($category);
			if(isset($category->id))
			{
				$category_id = $category->id;
			
				// dd($category_id,$slug);

				$subCategory = SubCategory::where(['category_id' => $category->id,'slug'=> $slug])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
				// dd($subCategory);
				if(isset($subCategory->id))
				{
					$id = $subCategory->id;
					
					$galleryImages = [];
					$galleryVideos = [];
					// dd(currentUrl());
					
					if($subCategory->sub_category_name === "Videos" || $subCategory->sub_category_name === "videos" || $subCategory->sub_category_name === "ویڈیوز")
					{
						$galleryVideos = GalleryVideo::get();
					}
					
					if($subCategory->sub_category_name === "Photos" || $subCategory->sub_category_name === "photos" || $subCategory->sub_category_name === "تصاویر")
					{
						// dd("yes");
						$galleryImages = imagesGallery::get();
						// dd($galleryImages);
						// dd(unicode_urldecode(currentUrl()));
					}
					if(str_contains(CurrentUrl(), 'videos_wpk') && $subCategory->slug == "videos_wpk")
					{
						$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
						->leftJoin('videos','videos.id','gallery_videos.video_id')
						->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
						->where('gallery_videos.category_id', $category_id)
						->orderBy('gallery_videos.id','desc')
						->get();
						return view('site.pages.wpk_videos',compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					if(str_contains(CurrentUrl(), 'photos_wpk') && $subCategory->slug == "photos_wpk" || str_contains(unicode_urldecode(currentUrl()), 'تصاویر') )
					{
						$language = LaravelLocalization::setLocale() ?? settingHelper('default_language');

						// $galleryImages = DB::table('gallery_images')->leftJoin("albums","albums.id","gallery_images.album_id")
						// // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
						// // ->where('albums.slug',"LIKE",'%wealth%')
						// ->where('category_id',$category->id)
						// ->select("gallery_images.*")
						// ->orderBy('gallery_images.id', 'desc')
						// ->get();
						$galleryImages = DB::table('sub_categories')
						// ->leftJoin("albums","albums.id","gallery_images.album_id")
						// ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
						// ->where('albums.slug',"LIKE",'%wealth%')
						->where('category_id',$category->id)
						->whereNotIn('sub_categories.id', [63, 65, 66, 67]) // Exclude sub_categories with these IDs
						// ->select("gallery_images.*")
						// ->orderBy('gallery_images.id', 'desc')
						->get();
						// dd($galleryImages);
						return view('site.pages.wpk_photos_categories',compact('galleryVideos','galleryImages','slug','category','subCategory','language'));
					}
					if(str_contains(CurrentUrl(), 'podcast') && $subCategory->slug == "podcast")
					{
						$audios = DB::table('audio')->get();
						$otherPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
							$query->where(['status' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						})
						->orderby('post_id','desc')
						->where('category_id',$category->id)
						->groupBy('post_id')
	
						->paginate('4');
						return view('site.pages.wpk_podcast',compact('otherPosts','galleryVideos','galleryImages','slug','category','subCategory','audios'));
					}
					if(str_contains(CurrentUrl(), 'photos') || str_contains(CurrentUrl(), 'videos'))
					{
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','subCategory'));
					}
					else if(str_contains(CurrentUrl(), 'photo-bank') || str_contains(CurrentUrl(), 'xinhua-photo-bank'))
					{
						$galleryImages = imagesGallery::whereHas('album',function($query){
							$query->where('slug', 'like', '%' ."photo-bank". '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						})->orderBy('id','desc')->get();
						
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					else if(str_contains(unicode_urldecode(currentUrl()), 'فوٹو-بینک'))
					{
						$galleryImages = imagesGallery::whereHas('album',function($query){
							$query->where('slug', 'like', '%' ."فوٹو-بینک". '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						})->orderBy('id','desc')->get();
						
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					else if(str_contains(CurrentUrl(), 'xinhua-video') || str_contains(CurrentUrl(), 'xinhua-pakistan-video-service'))
					{
					    $galleryVideos = GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')
						->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')->whereHas('album',function($query){
							$query->where('slug', 'like', '%' ."xinhua-video". '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						})
						->orderBy('gallery_videos.id','desc')->get();
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					else if(str_contains(unicode_urldecode(currentUrl()), 'ویڈیوسروس-شِنہوا') || str_contains(unicode_urldecode(currentUrl()), 'شِنہواپاکستان-ویڈیوسروس')) 
					{
						$galleryVideos = GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')
						->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')->whereHas('album',function($query){
							$query->where('slug', 'like', '%' ."شِنہواپاکستان-ویڈیوسروس". '%');
						})->orderBy('gallery_videos.id','desc')->get();
						
						
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					else if(str_contains(CurrentUrl(), 'globalink'))
					{
						$galleryVideos = GalleryVideo::whereHas('album',function($query){
							$query->where('slug', 'like', '%' ."globalink". '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						})->orderBy('id','desc')->get();
						
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					else if(str_contains(CurrentUrl(), 'articles'))
					{
						$otherPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
							$query->where(['status' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						})
						->orderby('post_id','desc')
						->where('category_id',$subCategory->category_id)
						->groupBy('post_id')
	
						->paginate('50');
						return view('site.pages.wpk_articles', compact('galleryVideos','galleryImages','slug','category','subCategory','otherPosts'));
					}
					else if(str_contains(unicode_urldecode(currentUrl()), 'گلوبل-لنک') || str_contains(unicode_urldecode(currentUrl()), 'گلوبل') || str_contains(unicode_urldecode(currentUrl()), 'عالمی-لنک')) 
					{
						$galleryVideos = GalleryVideo::whereHas('album',function($query){
							$query->where('slug', 'like', '%' ."لنک". '%');
						})->orderBy('id','desc')->get();
						
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					else{
						if($subCategory->category_id == $category_id)
						{
							$category_name = Category::find($category_id)->category_name;
		
							// $latest_posts = Post::with(['image', 'user'])->where('sub_category_id', $id,)->where('visibility', 1)
							// ->where('status', 1)
							// ->when(Sentinel::check() == false, function ($query) {
							// 	$query->where('auth_required', 0);
							// })
							// ->orderBy('id', 'desc')
							// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
							// ->latest()
							// ->take(3)
							// ->get();
		
							$latest_posts = PostCategory::with(['post', 'subCategory'])
							->whereHas('post', function ($query) {
								$query
								->where('featured','1')
								->where('visibility', 1)
								->where('status', 1)
								->when(Sentinel::check() == false, function ($query) {
										$query->where('auth_required', 0);
								})
								->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
							})
							->where('sub_category_id', $subCategory->id)
							->orderBy('post_id', 'desc')
							->take(10)
							->get();

							$latest_ids = $latest_posts->pluck('post_id')->toArray();
							
							// $other_posts = Post::with(['image', 'user'])->where('sub_category_id', $id)->where('visibility', 1)
							// 	->where('status', 1)
							// 	->when(Sentinel::check() == false, function ($query) {
							// 		$query->where('auth_required', 0);
							// 	})
							// 	->orderBy('id', 'desc')
							// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
							// 	->latest()
							// 	->whereNotIn('id',$latest_ids)
							// 	->paginate('50');
		
							$other_posts = PostCategory::with(['post', 'subCategory'])
							->whereHas('post', function ($query) {
								$query->where('status', 1)
								->when(Sentinel::check() == false, function ($query) {
									$query->where('auth_required', 0);
							})->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
							})
							->where(['category_id' => $subCategory->category_id,'sub_category_id' => $subCategory->id])
							->whereNotIn('id',$latest_ids)
							->orderBy('post_id', 'desc')
							->paginate('50');
		
								$random_posts = Post::with(['image', 'user'])->where(['category_id'=>$subCategory->category_id,'visibility'=> 1,'sub_category_id'=>$subCategory->id])
								->where('status', 1)
								->when(Sentinel::check() == false, function ($query) {
									$query->where('auth_required', 0);
								})
								->orderBy('id', 'desc')
								->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
								->get();
		
								$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
									return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
										->where('breaking',1)
										->where('visibility', 1)
										->where('status', 1)
										->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
										->limit(10)->get();
									});
		
							$featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'category_id' => $category->id])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->where('visibility', 1)->with('category')->get();
		
							// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id' => $category->id])
							// ->whereDate('duration', Carbon::now()->toDateString())
							// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
							// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
							// ->orderBy('order','asc')
							// ->limit(3)
							// ->get();
		
							$featuredScheduledPosts = PostCategory::with(['post', 'category'])
							->whereHas('post', function ($query) {
								$query->where(['featured'=>'1'])
								->where('visibility', 1)
								->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
								// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
								->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
								->orderBy('order', 'asc');
							})
							->where('sub_category_id', $subCategory->id)
							->orderBy('post_id', 'desc')
							->take(3)
							->get();
							
							//dd($featuredScheduledPosts);
							$featuredScheduledPostsIds = $featuredScheduledPosts->pluck('post_id')->toArray();
		
							return view('site.pages.sub_category_posts', compact('category','slug','category_name','latest_posts','other_posts','random_posts','featuredSliderPosts','breakingNewss','featuredScheduledPosts','featuredScheduledPostsIds','subCategory'));
		
						}
					}
				

				}
				else{
					return view('site.pages.404');
					\Log::info($e);
				}	
			}
			
		
		} catch (\Exception $e) {
			// return $e->getMessage();
			\Log::info($e);
			// return $e->getMessage();
			return view('site.pages.404');
		}
	}





		public function postBySubCategoryName($category_slug,$slug)
	{
	// dd($category_slug,$slug);
		try {

			$category = Category::where('id',$category_slug)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
		// dd($category->id);

			if(isset($category->id))
			{
				// dd($catgory->id);
				$category_id = $category->id;
			
				// dd($category_id);

				$subCategory = SubCategory::where(['category_id' => $category->id,'slug'=> $slug])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->first();
				// dd($subCategory);

				$subClass = SubClass::where('category_id',$category->id)->where('sub_category_id', $subCategory->id)->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();

				// dd($subClass);
				if(isset($subCategory->id))
				{
					$id = $subCategory->id;
					
					$galleryImages = [];
					$galleryVideos = [];
					// dd(currentUrl());
					// dd($subCategory);
					
					if($subCategory->sub_category_name === "Videos" || $subCategory->sub_category_name === "videos")
					{
						$galleryVideos = GalleryVideo::get();
					}
					
					if($subCategory->sub_category_name === "Photos" || $subCategory->sub_category_name === "photos")
					{
						$galleryImages = imagesGallery::get();
					}
					if(str_contains(CurrentUrl(), 'videos_wpk') && $subCategory->slug == "videos_wpk")
					{
						$galleryVideos = GalleryVideo::leftJoin('albums','albums.id','gallery_videos.album_id')
						->leftJoin('videos','videos.id','gallery_videos.video_id')
						->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
						->where('albums.slug',"LIKE",'%wealth%')
						->get();
						return view('site.pages.wpk_videos',compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					if(str_contains(CurrentUrl(), 'photos_wpk'))
					{
						$language = LaravelLocalization::setLocale() ?? settingHelper('default_language');

						// $sub_class_id = $subClass->id;

						// $subClasses = DB::table('gallery_images')
						// ->leftJoin("albums","albums.id","gallery_images.album_id")
						// // // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
						// ->where('gallery_images.sub_class_id',$sub_class_id)
						// // ->where('category_id',$category->id)
						// ->select("gallery_images.*")
						// ->orderBy('gallery_images.id', 'desc')
						// ->get();
						// dd($subClasses);
						// dd($subCategory->id);
						$galleryImages = DB::table('gallery_images')->leftJoin("albums","albums.id","gallery_images.album_id")
						// // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
						->where('gallery_images.sub_category_id',$subCategory->id)
						->whereNull('gallery_images.sub_class_id')
						// ->where('category_id',$category->id)
						->select("gallery_images.*")
						->orderBy('gallery_images.id', 'desc')
						->get();
						// dd($galleryImages);
						$language = LaravelLocalization::setLocale() ?? settingHelper('default_language');

						// $galleryImages = DB::table('sub_categories')
						// // ->leftJoin("albums","albums.id","gallery_images.album_id")
						// // ->leftJoin("gallery_images","gallery_images.album_id","albums.id")
						// // ->where('albums.slug',"LIKE",'%wealth%')
						// ->where('category_id',$category->id)
						// // ->select("gallery_images.*")
						// // ->orderBy('gallery_images.id', 'desc')
						// ->get();
						// dd($galleryImages);
						return view('site.pages.wpk_photos',compact('galleryVideos','galleryImages','slug','category','subCategory','language', 'subClass'));
					}
					if(str_contains(CurrentUrl(), 'podcast') && $subCategory->slug == "podcast")
					{
						$audios = DB::table('audio')->get();
						$otherPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
							$query->where(['status' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						})
						->orderby('post_id','desc')
						->where('category_id',$category->id)
						->groupBy('post_id')
	
						->paginate('4');
						return view('site.pages.wpk_podcast',compact('otherPosts','galleryVideos','galleryImages','slug','category','subCategory','audios'));
					}
					if(str_contains(CurrentUrl(), 'photos') || str_contains(CurrentUrl(), 'videos'))
					{
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','subCategory'));
					}
					else if(str_contains(CurrentUrl(), 'photo-bank') || str_contains(CurrentUrl(), 'xinhua-photo-bank'))
					{
						$galleryImages = imagesGallery::whereHas('album',function($query){
							$query->where('slug', 'like', '%' ."photo-bank". '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						})->orderBy('id','desc')->get();
						
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					else if(str_contains(unicode_urldecode(currentUrl()), 'فوٹو-بینک'))
					{
						$galleryImages = imagesGallery::whereHas('album',function($query){
							$query->where('slug', 'like', '%' ."فوٹو-بینک". '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						})->orderBy('id','desc')->get();
						
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					else if(str_contains(CurrentUrl(), 'xinhua-video') || str_contains(CurrentUrl(), 'xinhua-pakistan-video-service'))
					{
					    $galleryVideos = GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')
						->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
						->whereHas('album',function($query){
							$query->where('slug', 'like', '%' ."xinhua-video". '%')
							->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						})
						->orderBy('gallery_videos.id','desc')->get();
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					else if(str_contains(unicode_urldecode(currentUrl()), 'ویڈیوسروس-شِنہوا') || str_contains(unicode_urldecode(currentUrl()), 'شِنہواپاکستان-ویڈیوسروس')) 
					{
						$galleryVideos = GalleryVideo::leftJoin('videos','videos.id','gallery_videos.video_id')
						->leftJoin('images','images.id','gallery_videos.video_thumbnail_id')
						->whereHas('album',function($query){
							$query->where('slug', 'like', '%' ."شِنہواپاکستان-ویڈیوسروس". '%')
							->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						})
						->orderBy('gallery_videos.id','desc')
						->get();
						
						
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					else if(str_contains(CurrentUrl(), 'globalink'))
					{
						$galleryVideos = GalleryVideo::whereHas('album',function($query){
							$query->where('slug', 'like', '%' ."globalink". '%')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						})->orderBy('id','desc')->get();
						
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					else if(str_contains(CurrentUrl(), 'articles'))
					{
						$otherPosts = PostCategory::with(['post','category'])->whereHas('post',function($query){
							$query->where(['status' => 1])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
						})
						->orderby('post_id','desc')
						->where('category_id',$subCategory->category_id)
						->groupBy('post_id')
	
						->paginate('10');
						return view('site.pages.wpk_articles', compact('galleryVideos','galleryImages','slug','category','subCategory','otherPosts'));
					}
					else if(str_contains(unicode_urldecode(currentUrl()), 'گلوبل-لنک') || str_contains(unicode_urldecode(currentUrl()), 'گلوبل') || str_contains(unicode_urldecode(currentUrl()), 'عالمی-لنک')) 
					{
						$galleryVideos = GalleryVideo::whereHas('album',function($query){
							$query->where('slug', 'like', '%' ."لنک". '%');
						})->orderBy('id','desc')->get();
						
						return view('site.pages.gallery', compact('galleryVideos','galleryImages','slug','category','subCategory'));
					}
					else{
						if($subCategory->category_id == $category_id)
						{
							$category_name = Category::find($category_id)->category_name;
		
							// $latest_posts = Post::with(['image', 'user'])->where('sub_category_id', $id,)->where('visibility', 1)
							// ->where('status', 1)
							// ->when(Sentinel::check() == false, function ($query) {
							// 	$query->where('auth_required', 0);
							// })
							// ->orderBy('id', 'desc')
							// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
							// ->latest()
							// ->take(3)
							// ->get();
		
							$latest_posts = PostCategory::with(['post', 'subCategory'])
							->whereHas('post', function ($query) {
								$query
								->where('featured','1')
								->where('visibility', 1)
								->where('status', 1)
								->when(Sentinel::check() == false, function ($query) {
										$query->where('auth_required', 0);
								})
								->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
							})
							->where('sub_category_id', $subCategory->id)
							->orderBy('post_id', 'desc')
							->take(10)
							->get();

							$latest_ids = $latest_posts->pluck('post_id')->toArray();
							
							// $other_posts = Post::with(['image', 'user'])->where('sub_category_id', $id)->where('visibility', 1)
							// 	->where('status', 1)
							// 	->when(Sentinel::check() == false, function ($query) {
							// 		$query->where('auth_required', 0);
							// 	})
							// 	->orderBy('id', 'desc')
							// 	->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
							// 	->latest()
							// 	->whereNotIn('id',$latest_ids)
							// 	->paginate('50');
		
							$other_posts = PostCategory::with(['post', 'subCategory'])
							->whereHas('post', function ($query) {
								$query->where('status', 1)
								->when(Sentinel::check() == false, function ($query) {
									$query->where('auth_required', 0);
							})->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
							})
							->where(['category_id' => $subCategory->category_id,'sub_category_id' => $subCategory->id])
							->whereNotIn('id',$latest_ids)
							->orderBy('post_id', 'desc')
							->paginate('50');
		
								$random_posts = Post::with(['image', 'user'])->where(['category_id'=>$subCategory->category_id,'visibility'=> 1,'sub_category_id'=>$subCategory->id])
								->where('status', 1)
								->when(Sentinel::check() == false, function ($query) {
									$query->where('auth_required', 0);
								})
								->orderBy('id', 'desc')
								->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
								->get();
		
								$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
									return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
										->where('breaking',1)
										->where('visibility', 1)
										->where('status', 1)
										->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
										->limit(10)->get();
									});
		
							$featuredSliderPosts = Post::where(['featured'=>'1','status' => 1,'category_id' => $category->id])->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->where('visibility', 1)->with('category')->get();
		
							// $featuredScheduledPosts = Post::where(['featured'=>'1','category_id' => $category->id])
							// ->whereDate('duration', Carbon::now()->toDateString())
							// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
							// ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
							// ->orderBy('order','asc')
							// ->limit(3)
							// ->get();
		
							$featuredScheduledPosts = PostCategory::with(['post', 'category'])
							->whereHas('post', function ($query) {
								$query->where(['featured'=>'1'])
								->where('visibility', 1)
								->whereDate('duration', '>=', Carbon::now()->format('Y-m-d H:i:s'))
								// ->whereTime('duration', '>=', Carbon::now()->toTimeString())
								->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
								->orderBy('order', 'asc');
							})
							->where('sub_category_id', $subCategory->id)
							->orderBy('post_id', 'desc')
							->take(3)
							->get();
							
							//dd($featuredScheduledPosts);
							$featuredScheduledPostsIds = $featuredScheduledPosts->pluck('post_id')->toArray();
		
							return view('site.pages.sub_category_posts', compact('category','slug','category_name','latest_posts','other_posts','random_posts','featuredSliderPosts','breakingNewss','featuredScheduledPosts','featuredScheduledPostsIds','subCategory'));
		
						}
					}
				

				}
				else{
					return view('site.pages.404');
					\Log::info($e);
				}	
			}
			
		
		} catch (\Exception $e) {
			// return $e->getMessage();
			\Log::info($e);
			// return $e->getMessage();
			return view('site.pages.404');
		}
	}









	//post by tags

	public function getPostSubcategory(Request $request)
	{

		$skip = $request->last_id * 6;
		$postCount = Post::where('sub_category_id', $request->sub_category_id)->where('visibility', 1)
			->where('status', 1)
			->when(Sentinel::check() == false, function ($query) {
				$query->where('auth_required', 0);
			})
			->orderBy('id', 'desc')
			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
			->count();

		$hideReadMore = 0;
		if ($skip >= $postCount) {
			$hideReadMore = 1;
		}
		$posts = Post::with(['image', 'user'])->where('sub_category_id', $request->sub_category_id)->where('visibility', 1)
			->where('status', 1)
			->when(Sentinel::check() == false, function ($query) {
				$query->where('auth_required', 0);
			})
			->orderBy('id', 'desc')
			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->limit(6)->skip($skip)
			->get();

		$allPosts = [];
		foreach ($posts as $post) {
			$appendRow = '';
			$appendRow .= "<div class='sg-post medium-post-style-1'>";
			$appendRow .= "<div class='entry-header'>";
			$appendRow .= "<div class='entry-thumbnail'>";
			$appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . "'>";

			if (isFileExist($post->image, $result = @$post->image->medium_image)) {
				$appendRow .= "<img  src=' " . basePath($post->image) . '/' . $result . " ' class='img-fluid'   alt='" . $post->title . "  '>";
			} else {
				$appendRow .= "<img src='" . static_asset('default-image/default-240x160.png') . " '  class='img-fluid'   alt='" . $post->title . "' >";
			}
			$appendRow .= "</a>";
			$appendRow .= "</div>";
			if ($post->post_type == "video"):
				$appendRow .= "<div class='video-icon large-block'>";
				$appendRow .= "<img src='" . static_asset('default-image/video-icon.svg') . " ' alt='video-icon' >";
				$appendRow .= "</div>";
			elseif ($post->post_type == "audio"):
				$appendRow .= "<div class='video-icon large-block'>";
				$appendRow .= "<img src='" . static_asset('default-image/audio-icon.svg') . " ' alt='audio-icon' >";
				$appendRow .= "</div>";
			endif;
			$appendRow .= "<div class='category'>";
			$appendRow .= "<ul class='global-list'>";
			if ($post->category != "") :
				$appendRow .= "<li><a href='" . url('category', $post->category->slug) . "'> " . $post->category->category_name . "</a></li>";
			endif;
			$appendRow .= "</div>";
			$appendRow .= "<div class='entry-content align-self-center'>";
			$appendRow .= "<h3 class='entry-title'>";
			$appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . " '> " . \Illuminate\Support\Str::limit($post->title, 60) . " ";
			$appendRow .= "</a>";
			$appendRow .= "</h3>";

			$appendRow .= "<div class='entry-meta mb-2'>";
			$appendRow .= "<ul class='global-list'>";
			$appendRow .= "<li> " . __('post_by') . " <a href='" . route('site.author', ['id' => $post->user->id]) . "'> " . data_get($post, 'user.first_name') . " </a></li>";
			$appendRow .= "<li><a href='" . route('article.date', date('Y-m-d', strtotime($post->updated_at))) . "'> " . $post->updated_at->format('F j, Y') . "</a></li>";
			$appendRow .= "</ul>";
			$appendRow .= "</div> ";
			$appendRow .= "<p>" . strip_tags(\Illuminate\Support\Str::limit($post->content, 150)) . "</p>";
			$appendRow .= "</div>";
			$appendRow .= "</div>";

			$allPosts[] = $appendRow;

		}
		return response()->json([$allPosts, $hideReadMore]);
	}

	public function postByTags($slug)
	{
		try {

			$posts = Post::with(['image', 'user'])->whereRaw("FIND_IN_SET('$slug',tags)")->where('visibility', 1)
				->where('status', 1)
				->when(Sentinel::check() == false, function ($query) {
					$query->where('auth_required', 0);
				})
				->orderBy('id', 'desc')
				->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->limit(6)->get();

			$totalPostCount = Post::whereRaw("FIND_IN_SET('$slug',tags)")->where('visibility', 1)
				->where('status', 1)
				->when(Sentinel::check() == false, function ($query) {
					$query->where('auth_required', 0);
				})
				->orderBy('id', 'desc')
				->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->count();


			$widgetService = new WidgetService();
			$widgets = $widgetService->getWidgetDetails();

			//dd($relatedPost);

			$tracker = new VisitorTracker();
			$tracker->page_type = \App\Enums\VisitorPageType::PostByTagsPage;
            $tracker->slug = $slug;
			$tracker->url = \Request::url();
			$tracker->source_url = \url()->previous();
			$tracker->ip = \Request()->ip();
			$tracker->agent_browser = UserAgentBrowser(\Request()->header('User-Agent'));
			$tracker->save();

			return view('site.pages.tags_posts', compact('posts', 'widgets', 'totalPostCount', 'slug'));
		} catch (\Exception $e) {
			return view('site.pages.404');
		}
	}

	//post by author

	public function getReadMorePostTags(Request $request)
	{

		$skip = $request->last_id * 6;
		$postCount = Post::where('tags', 'like', '%' . $request->tags . '%')->where('visibility', 1)
			->where('status', 1)
			->when(Sentinel::check() == false, function ($query) {
				$query->where('auth_required', 0);
			})
			->orderBy('id', 'desc')
			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->count();

		$hideReadMore = 0;
		if ($skip >= $postCount) {
			$hideReadMore = 1;
		}
		$posts = Post::with(['image', 'user'])->where('tags', 'like', '%' . $request->tags . '%')->where('visibility', 1)
			->where('status', 1)
			->when(Sentinel::check() == false, function ($query) {
				$query->where('auth_required', 0);
			})
			->orderBy('id', 'desc')
			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->limit(6)->skip($skip)->get();


		$allPosts = [];
		foreach ($posts as $post) {
			$appendRow = '';
			$appendRow .= "<div class='sg-post medium-post-style-1'>";
			$appendRow .= "<div class='entry-header'>";
			$appendRow .= "<div class='entry-thumbnail'>";
			$appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . "'>";

			if (isFileExist($post->image, $result = @$post->image->medium_image)) {
				$appendRow .= "<img  src=' " . basePath($post->image) . '/' . $result . " ' class='img-fluid'   alt='" . $post->title . "  '>";
			} else {
				$appendRow .= "<img src='" . static_asset('default-image/default-240x160.png') . " '  class='img-fluid'   alt='" . $post->title . "' >";
			}
			$appendRow .= "</a>";
			$appendRow .= "</div>";
			if ($post->post_type == "video"):
				$appendRow .= "<div class='video-icon large-block'>";
				$appendRow .= "<img src='" . static_asset('default-image/video-icon.svg') . " ' alt='video-icon' >";
				$appendRow .= "</div>";
			elseif ($post->post_type == "audio"):
				$appendRow .= "<div class='video-icon large-block'>";
				$appendRow .= "<img src='" . static_asset('default-image/audio-icon.svg') . " ' alt='audio-icon' >";
				$appendRow .= "</div>";
			endif;
			$appendRow .= "<div class='category'>";
			$appendRow .= "<ul class='global-list'>";
			if ($post->category != "") :
				$appendRow .= "<li><a href='" . url('category', $post->category->slug) . "'> " . $post->category->category_name . "</a></li>";
			endif;
			$appendRow .= "</ul>";
			$appendRow .= "</div>";
			$appendRow .= "</div>";
			$appendRow .= "<div class='entry-content align-self-center'>";
			$appendRow .= "<h3 class='entry-title'>";
			$appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . " '> " . \Illuminate\Support\Str::limit($post->title, 60) . " ";
			$appendRow .= "</a>";
			$appendRow .= "</h3>";

			$appendRow .= "<div class='entry-meta mb-2'>";
			$appendRow .= "<ul class='global-list'>";
			$appendRow .= "<li> " . __('post_by') . " <a href='" . route('site.author', ['id' => $post->user->id]) . "'> " . data_get($post, 'user.first_name') . " </a></li>";
			$appendRow .= "<li><a href='" . route('article.date', date('Y-m-d', strtotime($post->updated_at))) . "'> " . $post->updated_at->format('F j, Y') . "</a></li>";
			$appendRow .= "</ul>";
			$appendRow .= "</div> ";
			$appendRow .= "<p>" . strip_tags(\Illuminate\Support\Str::limit($post->content, 150)) . "</p>";
			$appendRow .= "</div>";
			$appendRow .= "</div>";

			$allPosts[] = $appendRow;
		}
		return response()->json([$allPosts, $hideReadMore]);

	}

	//post by author
	public function postByAuthor($id){
		try{
			$posts               =  Post::with(['image', 'user'])->where('user_id',$id)->where('visibility', 1)
								   ->where('status', 1)
								   ->when(Sentinel::check()== false, function ($query) {
									  $query->where('auth_required',0); })
								   ->orderBy('id', 'desc')
								   ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->paginate('10');

			$widgetService      = new WidgetService();
			$widgets            = $widgetService->getWidgetDetails();

			//dd($relatedPost);

			$breakingNewss  = Cache::rememberForever('breakingNewssAuth',function (){
				return Post::select('id', 'slug', 'title','updated_at')->orderBy('id','desc')
					->where('breaking',1)
					->where('visibility', 1)
					->where('status', 1)
					->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))
					->limit(10)->get();
				});
			$tracker = new VisitorTracker();
			$tracker->page_type = \App\Enums\VisitorPageType::PostByAuthorPage;
			$tracker->url = \Request::url();
			$tracker->source_url = \url()->previous();
			$tracker->ip = \Request()->ip();
			$tracker->agent_browser = UserAgentBrowser(\Request()->header('User-Agent'));
			$tracker->save();

			return view('site.pages.category_posts', compact('posts', 'widgets'));
		} catch (\Exception $e) {
			return view('site.pages.404');
		}
	}

	//post by date
	public function postByDate($date){


		try{
			$posts          =  Post::with(['image', 'user'])->whereDate('updated_at', $date)
								->where('visibility', 1)
								->where('status', 1)
								->when(Sentinel::check()== false, function ($query) {
									$query->where('auth_required',0); })
								->orderBy('id', 'desc')
								->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->limit(6)->get();


			$totalPostCount = Post::whereDate('updated_at', $date)
				->where('visibility', 1)
				->where('status', 1)
				->when(Sentinel::check() == false, function ($query) {
					$query->where('auth_required', 0);
				})
				->orderBy('id', 'desc')
				->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->count();


			$widgetService = new WidgetService();
			$widgets = $widgetService->getWidgetDetails();

			//dd($relatedPost);

			$tracker = new VisitorTracker();
			$tracker->page_type = \App\Enums\VisitorPageType::PostByDatePage;
			$tracker->url = \Request::url();
			$tracker->source_url = \url()->previous();
			$tracker->ip = \Request()->ip();
			$tracker->agent_browser = UserAgentBrowser(\Request()->header('User-Agent'));
			$tracker->save();


			return view('site.pages.date_posts', compact('posts', 'widgets', 'totalPostCount', 'date'));
		} catch (\Exception $e) {
			return view('site.pages.404');
		}
	}

	public function getReadMorePostDate(Request $request)
	{
		$skip = $request->last_id * 6;

		$postCount = Post::whereDate('updated_at', $request->date)
			->where('visibility', 1)
			->where('status', 1)
			->when(Sentinel::check() == false, function ($query) {
				$query->where('auth_required', 0);
			})
			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->count();

		$hideReadMore = 0;
		if ($skip >= $postCount) {
			$hideReadMore = 1;
		}

		$posts = Post::with(['image', 'user', 'category'])->whereDate('updated_at', $request->date)
			->where('status', 1)
			->when(Sentinel::check() == false, function ($query) {
				$query->where('auth_required', 0);
			})
			->orderBy('id', 'desc')
			->limit(6)
			->skip($skip)
			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();


		$allPosts = [];
		foreach ($posts as $post) {
			$appendRow = '';
			$appendRow .= "<div class='sg-post medium-post-style-1'>";
			$appendRow .= "<div class='entry-header'>";
			$appendRow .= "<div class='entry-thumbnail'>";
			$appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . "'>";

			if (isFileExist($post->image, $result = @$post->image->medium_image)) {
				$appendRow .= "<img  src=' " . basePath($post->image) . '/' . $result . " ' class='img-fluid'   alt='" . $post->title . "  '>";
			} else {
				$appendRow .= "<img src='" . static_asset('default-image/default-240x160.png') . " '  class='img-fluid'   alt='" . $post->title . "' >";
			}
			$appendRow .= "</a>";
			$appendRow .= "</div>";
			if ($post->post_type == "video"):
				$appendRow .= "<div class='video-icon large-block'>";
				$appendRow .= "<img src='" . static_asset('default-image/video-icon.svg') . " ' alt='video-icon' >";
				$appendRow .= "</div>";
			elseif ($post->post_type == "audio"):
				$appendRow .= "<div class='video-icon large-block'>";
				$appendRow .= "<img src='" . static_asset('default-image/audio-icon.svg') . " ' alt='audio-icon' >";
				$appendRow .= "</div>";
			endif;
			$appendRow .= "<div class='category'>";
			$appendRow .= "<ul class='global-list'>";
			if ($post->category != "") :
				$appendRow .= "<li><a href='" . url('category', $post->category->slug) . "'> " . $post->category->category_name . "</a></li>";
			endif;
			$appendRow .= "</ul>";
			$appendRow .= "</div>";
			$appendRow .= "</div>";
			$appendRow .= "<div class='entry-content align-self-center'>";
			$appendRow .= "<h3 class='entry-title'>";
			$appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . " '> " . \Illuminate\Support\Str::limit($post->title, 60) . " ";
			$appendRow .= "</a>";
			$appendRow .= "</h3>";

			$appendRow .= "<div class='entry-meta mb-2'>";
			$appendRow .= "<ul class='global-list'>";
			$appendRow .= "<li> " . __('post_by') . " <a href='" . route('site.author', ['id' => $post->user->id]) . "'> " . data_get($post, 'user.first_name') . " </a></li>";
			$appendRow .= "<li><a href='" . route('article.date', date('Y-m-d', strtotime($post->updated_at))) . "'> " . $post->updated_at->format('F j, Y') . "</a></li>";
			$appendRow .= "</ul>";
			$appendRow .= "</div> ";
			$appendRow .= "<p>" . strip_tags(\Illuminate\Support\Str::limit($post->content, 150)) . "</p>";
			$appendRow .= "</div>";
			$appendRow .= "</div>";

			$allPosts[] = $appendRow;
		}
		return response()->json([$allPosts, $hideReadMore]);
	}

	public function getReadMorePost(Request $request)
	{
		$skip = $request->last_id * 6;
		$postCount = Post::where('visibility', 1)
			->where('status', 1)
			->when(Sentinel::check() == false, function ($query) {
				$query->where('auth_required', 0);
			})
			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->count();
		$hideReadMore = 0;
		if ($skip >= $postCount) {
			$hideReadMore = 1;
		}
		$posts = Post::with(['image', 'user', 'category'])->where('visibility', 1)
			->where('status', 1)
			->when(Sentinel::check() == false, function ($query) {
				$query->where('auth_required', 0);
			})
			->orderBy('id', 'desc')
			->limit(6)
			->skip($skip)
			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();


		$allPosts = [];
		foreach ($posts as $post) {
			$appendRow = '';
			$appendRow .= "<div class='sg-post medium-post-style-1'>";
			$appendRow .= "<div class='entry-header'>";
			$appendRow .= "<div class='entry-thumbnail'>";
			$appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . "'>";

			if (isFileExist($post->image, $result = @$post->image->medium_image)) {
				$appendRow .= "<img  src=' " . basePath($post->image) . '/' . $result . " ' class='img-fluid'   alt='" . $post->title . "  '>";
			} else {
				$appendRow .= "<img src='" . static_asset('default-image/default-240x160.png') . " '  class='img-fluid'   alt='" . $post->title . "' >";
			}
			$appendRow .= "</a>";
			$appendRow .= "</div>";
			if ($post->post_type == "video"):
				$appendRow .= "<div class='video-icon large-block'>";
				$appendRow .= "<img src='" . static_asset('default-image/video-icon.svg') . " ' alt='video-icon' >";
				$appendRow .= "</div>";
			elseif ($post->post_type == "audio"):
				$appendRow .= "<div class='video-icon large-block'>";
				$appendRow .= "<img src='" . static_asset('default-image/audio-icon.svg') . " ' alt='audio-icon' >";
				$appendRow .= "</div>";
			endif;
			$appendRow .= "<div class='category'>";
			$appendRow .= "<ul class='global-list'>";
			if ($post->category != "") :
				$appendRow .= "<li><a href='" . url('category', $post->category->slug) . "'> " . $post->category->category_name . "</a></li>";
			endif;
			$appendRow .= "</ul>";
			$appendRow .= "</div>";
			$appendRow .= "</div>";
			$appendRow .= "<div class='entry-content align-self-center'>";
			$appendRow .= "<h3 class='entry-title'>";
			$appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . " '> " . \Illuminate\Support\Str::limit($post->title, 60) . " ";
			$appendRow .= "</a>";
			$appendRow .= "</h3>";

			$appendRow .= "<div class='entry-meta mb-2'>";
			$appendRow .= "<ul class='global-list'>";
			$appendRow .= "<li> " . __('post_by') . " <a href='" . route('site.author', ['id' => $post->user->id]) . "'> " . data_get($post, 'user.first_name') . " </a></li>";
			$appendRow .= "<li><a href='" . route('article.date', date('Y-m-d', strtotime($post->updated_at))) . "'> " . $post->updated_at->format('F j, Y') . "</a></li>";
			$appendRow .= "</ul>";
			$appendRow .= "</div> ";
			$appendRow .= "<p>" . strip_tags(\Illuminate\Support\Str::limit($post->content, 150)) . "</p>";
			$appendRow .= "</div>";
			$appendRow .= "</div>";

			$allPosts[] = $appendRow;
		}
		return response()->json([$allPosts, $hideReadMore]);
	}

	public function getReadMorePostProfile(Request $request)
	{
		$skip = $request->last_id_profile * 12;
		$author_id = $request->author_id;
		$postCount = Post::where('user_id', $author_id)->where('visibility', 1)
			->where('status', 1)
			->when(Sentinel::check() == false, function ($query) {
				$query->where('auth_required', 0);
			})
			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->count();
		$hideReadMore = 0;
		if ($skip >= $postCount) {
			$hideReadMore = 1;
		}
		$articles = Post::with(['image', 'user', 'category'])->where('visibility', 1)
			->where('status', 1)
			->when(Sentinel::check() == false, function ($query) {
				$query->where('auth_required', 0);
			})
			->orderBy('id', 'desc')
			->limit(12)
			->skip($skip)
			->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();


		$allPosts = [];

		foreach ($articles as $post) {
			$appendRow = "<div class='col-lg-4'>";
			$appendRow .= "<div class='sg-post'>";
			$appendRow .= "<div class='entry-header'>";
			$appendRow .= "<div class='entry-thumbnail'>";
			$appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . "'>";

			if (isFileExist($post->image, $result = @$post->image->medium_image)):

				$appendRow .= "<img  src=' " . basePath($post->image) . '/' . $result . " ' data-original=' " . basePath($post->image) . '/' . $result . " ' class='img-fluid'   alt='" . $post->title . "  '>";
			else:
				$appendRow .= "<img src='" . static_asset('default-image/default-358x215.png') . " '  class='img-fluid'   alt='" . $post->title . "' >";
			endif;

			$appendRow .= " </a>";
			$appendRow .= "</div>";
			$appendRow .= "<div class='category'>";
			$appendRow .= "<ul class='global-list'>";
			if ($post->category != "") :
				$appendRow .= "<li><a href='" . url('category', $post->category->slug) . "'> " . $post->category->category_name . "</a></li>";
			endif;
			$appendRow .= " </ul>";
			$appendRow .= "</div>";
			if ($post->post_type == "video"):
				$appendRow .= "<div class='video-icon large-block'>";
				$appendRow .= "<img src='" . static_asset('default-image/video-icon.svg') . " ' alt='video-icon' >";
				$appendRow .= "</div>";
			elseif ($post->post_type == "audio"):
				$appendRow .= "<div class='video-icon large-block'>";
				$appendRow .= "<img src='" . static_asset('default-image/audio-icon.svg') . " ' alt='audio-icon' >";
				$appendRow .= "</div>";
			endif;
			$appendRow .= "</div>";

			$appendRow .= "<div class='entry-content'>";
			$appendRow .= "<h3 class='entry-title'>";
			$appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . " '> " . \Illuminate\Support\Str::limit($post->title, 50) . " ";
			$appendRow .= "</a>";
			$appendRow .= "</h3>";

			$appendRow .= "<div class='entry-meta mb-2'>";
			$appendRow .= "<ul class='global-list'>";
			$appendRow .= "<li> " . __('post_by') . " <a href='" . route('site.author', ['id' => $post->user->id]) . "'> " . data_get($post, 'user.first_name') . " </a></li>";
			$appendRow .= "<li><a href='" . route('article.date', date('Y-m-d', strtotime($post->updated_at))) . "'> " . $post->updated_at->format('F j, Y') . "</a></li>";
			$appendRow .= "</ul>";
			$appendRow .= "</div> ";
			$appendRow .= "<p>" . strip_tags(\Illuminate\Support\Str::limit($post->content, 130)) . "</p>";
			$appendRow .= "</div>";
			$appendRow .= "</div>";
			$appendRow .= "</div>";
			$allPosts[] = $appendRow;
		}

		return response()->json([$allPosts, $hideReadMore]);
	}

    public function getReadMorePostSearch(Request $request)
    {

        $skip = $request->last_id * 6;
        $postCount = Post::where('title', 'like', '%' . $request->search . '%')->where('visibility', 1)
            ->where('status', 1)
            ->when(Sentinel::check() == false, function ($query) {
                $query->where('auth_required', 0);
            })
            ->orderBy('id', 'desc')
            ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->count();

        $hideReadMore = 0;
        if ($skip >= $postCount) {
            $hideReadMore = 1;
        }
        $posts = Post::with(['image', 'user'])->where('title', 'like', '%' . $request->search . '%')->where('visibility', 1)
            ->where('status', 1)
            ->when(Sentinel::check() == false, function ($query) {
                $query->where('auth_required', 0);
            })
            ->orderBy('id', 'desc')
            ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->limit(6)->skip($skip)->get();


        $allPosts = [];
        foreach ($posts as $post) {
            $appendRow = '';
            $appendRow .= "<div class='sg-post medium-post-style-1'>";
            $appendRow .= "<div class='entry-header'>";
            $appendRow .= "<div class='entry-thumbnail'>";
            $appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . "'>";

            if (isFileExist($post->image, $result = @$post->image->medium_image)) {
                $appendRow .= "<img  src=' " . basePath($post->image) . '/' . $result . " ' class='img-fluid'   alt='" . $post->title . "  '>";
            } else {
                $appendRow .= "<img src='" . static_asset('default-image/default-240x160.png') . " '  class='img-fluid'   alt='" . $post->title . "' >";
            }
            $appendRow .= "</a>";
            $appendRow .= "</div>";
            if ($post->post_type == "video"):
                $appendRow .= "<div class='video-icon large-block'>";
                $appendRow .= "<img src='" . static_asset('default-image/video-icon.svg') . " ' alt='video-icon' >";
                $appendRow .= "</div>";
            elseif ($post->post_type == "audio"):
                $appendRow .= "<div class='video-icon large-block'>";
                $appendRow .= "<img src='" . static_asset('default-image/audio-icon.svg') . " ' alt='audio-icon' >";
                $appendRow .= "</div>";
            endif;
            $appendRow .= "<div class='category'>";
            $appendRow .= "<ul class='global-list'>";
            if ($post->category != "") :
                $appendRow .= "<li><a href='" . url('category', $post->category->slug) . "'> " . $post->category->category_name . "</a></li>";
            endif;
            $appendRow .= "</ul>";
            $appendRow .= "</div>";
            $appendRow .= "</div>";
            $appendRow .= "<div class='entry-content align-self-center'>";
            $appendRow .= "<h3 class='entry-title'>";
            $appendRow .= "<a href=' " . route('article.detail', ['id' => $post->slug]) . " '> " . \Illuminate\Support\Str::limit($post->title, 60) . " ";
            $appendRow .= "</a>";
            $appendRow .= "</h3>";

            $appendRow .= "<div class='entry-meta mb-2'>";
            $appendRow .= "<ul class='global-list'>";
            $appendRow .= "<li> " . __('post_by') . " <a href='" . route('site.author', ['id' => $post->user->id]) . "'> " . data_get($post, 'user.first_name') . " </a></li>";
            $appendRow .= "<li><a href='" . route('article.date', date('Y-m-d', strtotime($post->updated_at))) . "'> " . $post->updated_at->format('F j, Y') . "</a></li>";
            $appendRow .= "</ul>";
            $appendRow .= "</div> ";
            $appendRow .= "<p>" . strip_tags(\Illuminate\Support\Str::limit($post->content, 150)) . "</p>";
            $appendRow .= "</div>";
            $appendRow .= "</div>";

            $allPosts[] = $appendRow;
        }
        return response()->json([$allPosts, $hideReadMore]);

    }

	public function contactPost(Request $request)
    {
       
        if( settingHelper('captcha_visibility') == 1)
		{
			Validator::make($request->all(), [
				'g-recaptcha-response'  => ['required', 'string'],
				'name'                  => 'required',
				'email'                 => 'required|email',
				'contact'               => 'required',
				'message'               => 'required',
			])->validate();
		}
		else{
			Validator::make($request->all(), [
				'name'                  => 'required',
				'email'                 => 'required|email',
				'contact'               => 'required',
				'message'               => 'required',
			])->validate();
		}
	

        $contact = new ContactUsForm;

        $contact->storeContact($request->input());

        // Mail::to("samankhalid@inp.net")->send(new ContactMail($request->all()));
       
		Mail::send(new ContactMail($request->all()), [],
					function ($message) use ($request) {
						$message->from($request->email);
						$message->to('admin@example.com');
					});
			
        return back()->with('success', 'Thanks for contacting us, We will get back to you soon!');

    }

	// public function getImagesCategories($category_id)
	// {
	// 	// dd($category_id);
    //     $galleryImage = GalleryImage::leftJoin('albums', 'albums.id' ,'gallery_images.album_id')
    //     ->where('gallery_images.id', $category_id)->first();
    //     // dd($galleryImage->album_id);

    //     $galleryImages = GalleryImage::orderBy('id', 'desc')->where('id','!=', $category_id)->where('album_id',$galleryImage->album_id)->get();
    //     // dd($galleryImage,$galleryImages);
    //     return view('site.pages.photos_category',compact('galleryImages','galleryImage'));
	// }

}