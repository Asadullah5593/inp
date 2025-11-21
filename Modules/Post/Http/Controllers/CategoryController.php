<?php

namespace Modules\Post\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Modules\Language\Entities\Language;
use Modules\Post\Entities\Category;
use Modules\Post\Entities\SubCategory;
use Modules\Post\Entities\SubClass;
use Validator;
use DB;
use Image;
use LaravelLocalization;

class CategoryController extends Controller
{
    public function categories()
    {
        $categories     = Category::orderBy('id', 'ASC')->paginate(10);
        $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();

        return view('post::categories', compact('activeLang', 'categories'));
    }

    public function saveNewCategory(Request $request)
    {
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', -1);

        if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
            return redirect()->back()->with('error', __('You are not allowed to add/modify in demo mode.'));
        endif;
        Validator::make($request->all(), [
            'category_name' => 'required|unique:categories|min:2|max:40',
            // 'slug'          => 'nullable|min:2|max:30|regex:/^\S*$/u',
            'slug'          => 'nullable|min:2|unique:categories|max:30|regex:/^\S*$/u',
            'language'      => 'required',
            'banner_image'  => 'nullable',

        ])->validate();

        $originalImageUrl     = "";
        $thumbnailImageUrl   = "";
        if ($request->hasFile('banner_image')):

            $requestImage = $request->file('banner_image');

            $fileType = $requestImage->getClientOriginalExtension();
            $originalImageName = date('YmdHis') . "_galleryImage_big" . rand(1, 50) . '.' . $fileType;
            $thumbnailImageName = date('YmdHis') . "_galleryImage_thumb" . rand(1, 50) . '.' . $fileType;

            if (strpos(php_sapi_name(), 'cli') !== false || settingHelper('default_storage') == 's3' || defined('LARAVEL_START_FROM_PUBLIC')) :
                $directory = 'images/';
            else:
                $directory = 'public/images/';
            endif;

            $originalImageUrl       = $directory . $originalImageName;
            $thumbnailImageUrl      = $directory . $thumbnailImageName;

            if (settingHelper('default_storage') == 's3'):

                //ogImage
                $imgOriginal    = Image::make($requestImage)->stream();
                $imgThumbnail   = Image::make($requestImage)->fit(100, 100)->stream();

                try {
                    Storage::disk('s3')->put($originalImageUrl, $imgOriginal);
                    Storage::disk('s3')->put($thumbnailImageUrl, $imgThumbnail);

                } catch (S3 $e) {
                    return redirect()->back()->with('error', __('something_went_wrong'));
                }
            elseif (settingHelper('default_storage') == 'local'):

        //  dd($requestImage);
                Image::make($requestImage)->save($originalImageUrl);
                Image::make($requestImage)->fit(100, 100)->save($thumbnailImageUrl);
            endif;

        endif;

        $category                   = new Category();

        $category->category_name    = $request->category_name;
        $category->language         = $request->language;
        $category->is_featured      = $request->is_featured;
        $category->is_video         = $request->is_video;

        if ($request->slug != null) :
            $category->slug = $request->slug;
        else :
            $category->slug = $this->make_slug($request->category_name);
        endif;

        $category->original_image       = str_replace("public/", "", $originalImageUrl);
        $category->thumbnail            = str_replace("public/", "", $thumbnailImageUrl);
        $category->disk                 = settingHelper('default_storage');

        $category->meta_description     = $request->meta_description;
        $category->meta_keywords        = $request->meta_keywords;
        $category->order                = $request->order;

        if(isset($request->banner_video))
        {
            $category->video_id        = $request->banner_video;
        }
       // $category->show_on_menu         = $request->show_on_menu;
//        $category->block_style          = $request->block_style;

        $category->save();

        Cache::Flush();

        return redirect()->back()->with('success', __('successfully_added'));
    }

    public function editCategory($id)
    {
        $category       = Category::find($id);
        $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        return view('post::edit_category', compact('category', 'activeLang'));
    }

    public function updateCategory(Request $request)
    {
        if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
            return redirect()->back()->with('error', __('You are not allowed to add/modify in demo mode.'));
        endif;
        Validator::make($request->all(), [
            'category_name'     => 'required|min:2|max:40|unique:categories,category_name,' . $request->category_id,
            'slug'              => 'nullable|min:2|max:30|regex:/^\S*$/u',
            'language'          => 'required',
            'banner_image'      => 'nullable',

        ])->validate();

        // dd($request->hasFile('banner_image'));
        if ($request->hasFile('banner_image')):


            Validator::make($request->all(), [
                'banner_image' => "dimensions:width=1920,height=500",
            ],
            [
                'banner_image.dimensions' => 'Dimension should be 1920x500px'
            ])->validate();
            $requestImage = $request->file('banner_image');

            $fileType = $requestImage->getClientOriginalExtension();
            $originalImageName = date('YmdHis') . "_galleryImage_big" . rand(1, 50) . '.' . $fileType;
            $thumbnailImageName = date('YmdHis') . "_galleryImage_thumb" . rand(1, 50) . '.' . $fileType;

            if (strpos(php_sapi_name(), 'cli') !== false || settingHelper('default_storage') == 's3' || defined('LARAVEL_START_FROM_PUBLIC')) :
                $directory = 'images/';
            else:
                $directory = 'public/images/';
            endif;

            $originalImageUrl       = $directory . $originalImageName;
            $thumbnailImageUrl      = $directory . $thumbnailImageName;

            if (settingHelper('default_storage') == 's3'):

                //ogImage
                $imgOriginal    = Image::make($requestImage)->stream();
                $imgThumbnail   = Image::make($requestImage)->fit(100, 100)->stream();

                try {
                    Storage::disk('s3')->put($originalImageUrl, $imgOriginal);
                    Storage::disk('s3')->put($thumbnailImageUrl, $imgThumbnail);

                } catch (S3 $e) {
                    return redirect()->back()->with('error', __('something_went_wrong'));
                }
            elseif (settingHelper('default_storage') == 'local'):

        //                dd($requestImage);
                Image::make($requestImage)->save($originalImageUrl);
                Image::make($requestImage)->fit(100, 100)->save($thumbnailImageUrl);
            endif;

        endif;

        $category                   = Category::find($request->category_id);

        $category->category_name    = $request->category_name;
        $category->language         = $request->language;
        $category->is_featured      = $request->is_featured;
        $category->is_video         = $request->is_video;

        if ($request->slug != null) :
            $category->slug     = $request->slug;
        else :
            $category->slug     = $this->make_slug($request->category_name);
        endif;

        if ($request->hasFile('banner_image')):
            $category->original_image   = str_replace("public/", "", $originalImageUrl);
            $category->thumbnail        = str_replace("public/", "", $thumbnailImageUrl);
            $category->disk = settingHelper('default_storage');
        endif;

        if(isset($request->banner_video))
        {
            $category->video_id        = $request->banner_video;
        }
        $category->meta_description = $request->meta_description;
        $category->meta_keywords    = $request->meta_keywords;
        $category->order            = $request->order;
 //       $category->show_on_menu     = $request->show_on_menu;
//        $category->block_style      = $request->block_style;

        $category->save();

        Cache::Flush();

        return redirect()->route('categories')->with('success', __('successfully_updated'));
    }

    public function subCategories()
    {
        $subCategories          = SubCategory::with('category')->orderBy('id', 'ASC')->paginate(10);
        $categories             = Category::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        $activeLang             = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        return view('post::sub_categories', compact('subCategories', 'activeLang', 'categories'));
    }

    public function subCategoriesAdd(Request $request)
    {
        // dd($request);
        if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
            return redirect()->back()->with('error', __('You are not allowed to add/modify in demo mode.'));
        endif;
        Validator::make($request->all(), [
            'sub_category_name' => 'required|min:2|max:40',
            'language'          => 'required',
            'slug'              => 'nullable|min:2|max:30|regex:/^\S*$/u',
            'category_id'       => 'required'
        ])->validate();
		
		$originalImageUrl     = "";
        $thumbnailImageUrl   = "";
        if ($request->hasFile('banner_image')):

            $requestImage = $request->file('banner_image');

            $fileType = $requestImage->getClientOriginalExtension();
            $originalImageName = date('YmdHis') . "_galleryImage_big" . rand(1, 50) . '.' . $fileType;
            $thumbnailImageName = date('YmdHis') . "_galleryImage_thumb" . rand(1, 50) . '.' . $fileType;

            if (strpos(php_sapi_name(), 'cli') !== false || settingHelper('default_storage') == 's3' || defined('LARAVEL_START_FROM_PUBLIC')) :
                $directory = 'images/';
            else:
                $directory = 'public/images/';
            endif;

            $originalImageUrl       = $directory . $originalImageName;
            $thumbnailImageUrl      = $directory . $thumbnailImageName;

            if (settingHelper('default_storage') == 's3'):

                //ogImage
                $imgOriginal    = Image::make($requestImage)->stream();
                $imgThumbnail   = Image::make($requestImage)->fit(100, 100)->stream();

                try {
                    Storage::disk('s3')->put($originalImageUrl, $imgOriginal);
                    Storage::disk('s3')->put($thumbnailImageUrl, $imgThumbnail);

                } catch (S3 $e) {
                    return redirect()->back()->with('error', __('something_went_wrong'));
                }
            elseif (settingHelper('default_storage') == 'local'):

        //  dd($requestImage);
                Image::make($requestImage)->save($originalImageUrl);
                Image::make($requestImage)->fit(100, 100)->save($thumbnailImageUrl);
            endif;

        endif;
        $subCategory                    = new SubCategory();
		$subCategory->original_image       = str_replace("public/", "", $originalImageUrl);
        $subCategory->thumbnail            = str_replace("public/", "", $thumbnailImageUrl);
        $subCategory->disk                 = settingHelper('default_storage');
        $subCategory->sub_category_name = $request->sub_category_name;
        $subCategory->language          = $request->language;

        if ($request->slug != null) :
            $subCategory->slug  = $request->slug;
        else :
            $subCategory->slug  = $this->make_slug($request->sub_category_name);
        endif;

        $subCategory->meta_description  = $request->meta_description;
        $subCategory->meta_keywords     = $request->meta_keywords;
       // $subCategory->show_on_menu      = $request->show_on_menu;
        $subCategory->category_id       = $request->category_id;

        $subCategory->save();

        Cache::Flush();

        return redirect()->back()->with('success', __('successfully_added'));
    }

    public function editSubCategory($id)
    {
        $subCategory    = SubCategory::find($id);
        $categories     = Category::all()->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
        $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();

        return view('post::edit_sub_category', compact('subCategory', 'activeLang', 'categories'));
    }

    public function updateSubCategory(Request $request)
    {
        if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
            return redirect()->back()->with('error', __('You are not allowed to add/modify in demo mode.'));
        endif;
        Validator::make($request->all(), [
            // 'sub_category_name'     => 'required|min:2|max:40|unique:sub_categories,sub_category_name,' . $request->sub_category_id,
            'sub_category_name'     => 'required|min:2|max:40',
            'language'              => 'required',
            'slug'                  => 'nullable|min:2|max:30|regex:/^\S*$/u',
            // 'slug'                  => 'nullable|min:2|max:30|regex:/^\S*$/u|unique:sub_categories,slug,' . $request->sub_category_id,
            'category_id'           => 'required'
        ])->validate();

		if ($request->hasFile('banner_image')):
            $requestImage = $request->file('banner_image');

            $fileType = $requestImage->getClientOriginalExtension();
            $originalImageName = date('YmdHis') . "_galleryImage_big" . rand(1, 50) . '.' . $fileType;
            $thumbnailImageName = date('YmdHis') . "_galleryImage_thumb" . rand(1, 50) . '.' . $fileType;

            if (strpos(php_sapi_name(), 'cli') !== false || settingHelper('default_storage') == 's3' || defined('LARAVEL_START_FROM_PUBLIC')) :
                $directory = 'images/';
            else:
                $directory = 'public/images/';
            endif;

            $originalImageUrl       = $directory . $originalImageName;
            $thumbnailImageUrl      = $directory . $thumbnailImageName;

            if (settingHelper('default_storage') == 's3'):

                //ogImage
                $imgOriginal    = Image::make($requestImage)->stream();
                $imgThumbnail   = Image::make($requestImage)->fit(100, 100)->stream();

                try {
                    Storage::disk('s3')->put($originalImageUrl, $imgOriginal);
                    Storage::disk('s3')->put($thumbnailImageUrl, $imgThumbnail);

                } catch (S3 $e) {
                    return redirect()->back()->with('error', __('something_went_wrong'));
                }
            elseif (settingHelper('default_storage') == 'local'):

        //                dd($requestImage);
                Image::make($requestImage)->save($originalImageUrl);
                Image::make($requestImage)->fit(100, 100)->save($thumbnailImageUrl);
            endif;

        endif;
		
        $subCategory                    = SubCategory::find($request->sub_category_id);
        $subCategory->sub_category_name = $request->sub_category_name;
        $subCategory->language          = $request->language;
		if ($request->hasFile('banner_image')):
            $subCategory->original_image   = str_replace("public/", "", $originalImageUrl);
            $subCategory->thumbnail        = str_replace("public/", "", $thumbnailImageUrl);
            $subCategory->disk = settingHelper('default_storage');
        endif;
        if ($request->slug != null) :
            $subCategory->slug  = $request->slug;
        else :
            $subCategory->slug  = $this->make_slug($request->sub_category_name);
        endif;

        $subCategory->meta_description  = $request->meta_description;
        $subCategory->meta_keywords     = $request->meta_keywords;
     //   $subCategory->show_on_menu      = $request->show_on_menu;
        $subCategory->category_id       = $request->category_id;

        $subCategory->save();

        Cache::Flush();

        return redirect()->route('sub-categories')->with('success', __('successfully_added'));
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


    public function subClass()
    {
        $subClasses          = SubClass::with('category','subCategory')->orderBy('id', 'ASC')->paginate(10);
        $categories             = Category::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        $activeLang             = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        return view('post::sub_class', compact('subClasses', 'activeLang', 'categories'));
    }

    public function subClassesAdd(Request $request)
    {
        // dd($request);
        if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
            return redirect()->back()->with('error', __('You are not allowed to add/modify in demo mode.'));
        endif;
        Validator::make($request->all(), [
            'sub_class_name' => 'required|min:2|max:40',
            'language'          => 'required',
            'slug'              => 'nullable|min:2|max:30|regex:/^\S*$/u',
            'category_id'       => 'required',
            'sub_category_id'   => 'required'

        ])->validate();
		
		$originalImageUrl     = "";
        $thumbnailImageUrl   = "";
        if ($request->hasFile('banner_image')):

            $requestImage = $request->file('banner_image');

            $fileType = $requestImage->getClientOriginalExtension();
            $originalImageName = date('YmdHis') . "_galleryImage_big" . rand(1, 50) . '.' . $fileType;
            $thumbnailImageName = date('YmdHis') . "_galleryImage_thumb" . rand(1, 50) . '.' . $fileType;

            if (strpos(php_sapi_name(), 'cli') !== false || settingHelper('default_storage') == 's3' || defined('LARAVEL_START_FROM_PUBLIC')) :
                $directory = 'images/';
            else:
                $directory = 'public/images/';
            endif;

            $originalImageUrl       = $directory . $originalImageName;
            $thumbnailImageUrl      = $directory . $thumbnailImageName;

            if (settingHelper('default_storage') == 's3'):

                //ogImage
                $imgOriginal    = Image::make($requestImage)->stream();
                $imgThumbnail   = Image::make($requestImage)->fit(100, 100)->stream();

                try {
                    Storage::disk('s3')->put($originalImageUrl, $imgOriginal);
                    Storage::disk('s3')->put($thumbnailImageUrl, $imgThumbnail);

                } catch (S3 $e) {
                    return redirect()->back()->with('error', __('something_went_wrong'));
                }
            elseif (settingHelper('default_storage') == 'local'):

        //  dd($requestImage);
                Image::make($requestImage)->save($originalImageUrl);
                Image::make($requestImage)->fit(100, 100)->save($thumbnailImageUrl);
            endif;

        endif;
        $subClass                    = new subClass();
		$subClass->original_image       = str_replace("public/", "", $originalImageUrl);
        $subClass->thumbnail            = str_replace("public/", "", $thumbnailImageUrl);
        $subClass->disk                 = settingHelper('default_storage');
        $subClass->sub_class_name = $request->sub_class_name;
        $subClass->language          = $request->language;
        
        if ($request->slug != null) :
            $subClass->slug  = $request->slug;
            else :
                $subClass->slug  = $this->make_slug($request->sub_class_name);
            endif;
            
            $subClass->meta_description  = $request->meta_description;
            $subClass->meta_keywords     = $request->meta_keywords;
            // $subClass->show_on_menu      = $request->show_on_menu;
            $subClass->category_id       = $request->category_id;
            $subClass->sub_category_id       = $request->sub_category_id;
            
            $subClass->save();
            
            Cache::Flush();
            // dd("aboiut to insert");

        return redirect()->back()->with('success', __('successfully_added'));
    }

    // public function editSubCategory($id)
    // {
    //     $subCategory    = SubCategory::find($id);
    //     $categories     = Category::all()->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'));
    //     $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();

    //     return view('post::edit_sub_category', compact('subCategory', 'activeLang', 'categories'));
    // }

    // public function updateSubCategory(Request $request)
    // {
    //     if (strtolower(\Config::get('app.demo_mode')) == 'yes'):
    //         return redirect()->back()->with('error', __('You are not allowed to add/modify in demo mode.'));
    //     endif;
    //     Validator::make($request->all(), [
    //         // 'sub_category_name'     => 'required|min:2|max:40|unique:sub_categories,sub_category_name,' . $request->sub_category_id,
    //         'sub_category_name'     => 'required|min:2|max:40',
    //         'language'              => 'required',
    //         'slug'                  => 'nullable|min:2|max:30|regex:/^\S*$/u',
    //         // 'slug'                  => 'nullable|min:2|max:30|regex:/^\S*$/u|unique:sub_categories,slug,' . $request->sub_category_id,
    //         'category_id'           => 'required'
    //     ])->validate();

	// 	if ($request->hasFile('banner_image')):
    //         $requestImage = $request->file('banner_image');

    //         $fileType = $requestImage->getClientOriginalExtension();
    //         $originalImageName = date('YmdHis') . "_galleryImage_big" . rand(1, 50) . '.' . $fileType;
    //         $thumbnailImageName = date('YmdHis') . "_galleryImage_thumb" . rand(1, 50) . '.' . $fileType;

    //         if (strpos(php_sapi_name(), 'cli') !== false || settingHelper('default_storage') == 's3' || defined('LARAVEL_START_FROM_PUBLIC')) :
    //             $directory = 'images/';
    //         else:
    //             $directory = 'public/images/';
    //         endif;

    //         $originalImageUrl       = $directory . $originalImageName;
    //         $thumbnailImageUrl      = $directory . $thumbnailImageName;

    //         if (settingHelper('default_storage') == 's3'):

    //             //ogImage
    //             $imgOriginal    = Image::make($requestImage)->stream();
    //             $imgThumbnail   = Image::make($requestImage)->fit(100, 100)->stream();

    //             try {
    //                 Storage::disk('s3')->put($originalImageUrl, $imgOriginal);
    //                 Storage::disk('s3')->put($thumbnailImageUrl, $imgThumbnail);

    //             } catch (S3 $e) {
    //                 return redirect()->back()->with('error', __('something_went_wrong'));
    //             }
    //         elseif (settingHelper('default_storage') == 'local'):

    //     //                dd($requestImage);
    //             Image::make($requestImage)->save($originalImageUrl);
    //             Image::make($requestImage)->fit(100, 100)->save($thumbnailImageUrl);
    //         endif;

    //     endif;
		
    //     $subCategory                    = SubCategory::find($request->sub_category_id);
    //     $subCategory->sub_category_name = $request->sub_category_name;
    //     $subCategory->language          = $request->language;
	// 	if ($request->hasFile('banner_image')):
    //         $subCategory->original_image   = str_replace("public/", "", $originalImageUrl);
    //         $subCategory->thumbnail        = str_replace("public/", "", $thumbnailImageUrl);
    //         $subCategory->disk = settingHelper('default_storage');
    //     endif;
    //     if ($request->slug != null) :
    //         $subCategory->slug  = $request->slug;
    //     else :
    //         $subCategory->slug  = $this->make_slug($request->sub_category_name);
    //     endif;

    //     $subCategory->meta_description  = $request->meta_description;
    //     $subCategory->meta_keywords     = $request->meta_keywords;
    //  //   $subCategory->show_on_menu      = $request->show_on_menu;
    //     $subCategory->category_id       = $request->category_id;

    //     $subCategory->save();

    //     Cache::Flush();

    //     return redirect()->route('sub-categories')->with('success', __('successfully_added'));
    // }
	// public function categoryDetailByName(Request $request)
    // {
    //     dd("hello");
    // }
}
