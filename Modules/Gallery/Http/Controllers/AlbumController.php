<?php

namespace Modules\Gallery\Http\Controllers;

use Illuminate\Support\Facades\DB;

use Aws\S3\Exception\S3Exception as S3;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\Gallery\Entities\Album;
use Modules\Gallery\Entities\GalleryImage;
use Modules\Gallery\Entities\GalleryVideo;
use Modules\Gallery\Entities\Video;
use Modules\Post\Entities\Category;
use Modules\Post\Entities\SubCategory;
use Sentinel;
use Image;
use File;
use Modules\Language\Entities\Language;
use Validator;
use LaravelLocalization;
use Modules\Post\Entities\SubClass;

class AlbumController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(Sentinel::getUser()->roles->first()->slug=='xhinua-editor')
        {
            $galleryImages  = GalleryImage::whereIn('album_id',[2,3,4,5])
            ->with('album')->orderBy('id', 'desc')->paginate(15);
            $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
            $albums         = Album::
            whereIn('slug',['xinhua-photo-bank','شنہوا-فوٹو-بینک','xinhua-video-service','شِنہواپاکستان-ویڈیوسروس'])
            ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
       
        }
        else{
            $galleryImages  = GalleryImage::with('album')->orderBy('id', 'desc')->paginate(15);
            $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
            $albums         = Album::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        }
       
        return view('gallery::gallery', compact('activeLang', 'galleryImages', 'albums'));
    }

    public function albums()
    {
        if(Sentinel::getUser()->roles->first()->slug=='xhinua-editor')
        {
            $albums = Album::
            whereIn('slug',['xinhua-photo-bank','شنہوا-فوٹو-بینک','xinhua-video-service','شِنہواپاکستان-ویڈیوسروس'])
            ->orderBy('id', 'ASC')->paginate(10);
        }
        else{
            $albums = Album::orderBy('id', 'ASC')->paginate(10);
        }
        $activeLang = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        return view('gallery::albums', compact('activeLang', 'albums'));
    }

    public function videos()
    {
        if(Sentinel::getUser()->roles->first()->slug=='xhinua-editor')
        {
        $galleryVideos  = GalleryVideo::
        whereIn('album_id',[2,3,4,5])
        ->with('album')->orderBy('id', 'desc')->paginate(15);
        $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $albums         = Album::
        whereIn('slug',['xinhua-photo-bank','شنہوا-فوٹو-بینک','xinhua-video-service','شِنہواپاکستان-ویڈیوسروس'])
        ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        }else{
            $galleryVideos  = GalleryVideo::with('album')->orderBy('id', 'desc')->paginate(15);
            $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
            $albums         = Album::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        }
        
        return view('gallery::video_gallery', compact('activeLang', 'galleryVideos', 'albums'));
    }

    public function podcast(Request $request)
    {
        $audios = DB::table('audio')->get();
        return view('gallery::podcast', compact('audios'));
    }

    public function addPodcast()
    {
        if(Sentinel::getUser()->roles->first()->slug=='xhinua-editor')
        {
            $activeLang = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
            $albums = Album::
            whereIn('slug',['xinhua-photo-bank','شنہوا-فوٹو-بینک','xinhua-video-service','شِنہواپاکستان-ویڈیوسروس'])
            ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        }else{
        $activeLang = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $albums = Album::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        }
        return view('gallery::add_podcast', compact('activeLang', 'albums'));
    }

//    public function categories()
//    {
//        $imageCategories = ImageCategory::with('album')->orderBy('id', 'ASC')->paginate(10);
//        $albums = Album::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
//        $activeLang = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
//        return view('gallery::categories', compact('activeLang', 'albums', 'imageCategories'));
//    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function addAlbum(Request $request)
    {
        Validator::make($request->all(), [
            'name' => 'required|unique:albums|min:2|max:40',
            'slug' => 'nullable|min:2|unique:albums|max:30|regex:/^\S*$/u',
            'language' => 'required',
            'cover_image' => 'required'
        ])->validate();

        $originalImageUrl     = "";
        $thumbnailImageUrl   = "";


        if ($request->hasFile('cover_image')):

            $requestImage = $request->file('cover_image');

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

        $album = new Album();

        $album->name        = $request->name;
        $album->language    = $request->language;


        $album->original_image   = str_replace("public/", "", $originalImageUrl);
        $album->thumbnail        = str_replace("public/", "", $thumbnailImageUrl);
        $album->disk             = settingHelper('default_storage');

        if ($request->slug != null) :
            $album->slug    = $request->slug;
        else :
            $album->slug    = $this->make_slug($request->name);
        endif;

        $album->meta_description = $request->meta_description;
        $album->meta_keywords    = $request->meta_keywords;
        $album->tabs             = $request->tabs;

        $album->save();

        return redirect()->back()->with('success', __('successfully_added'));
    }

    public function editAlbum($id)
    {
        $album = Album::findOrfail($id);
        $activeLang = Language::where('status', 'active')->orderBy('name', 'ASC')->get();

        return view('gallery::edit_album', compact('album', 'activeLang'));
    }

    public function updateAlbum(Request $request)
    {
        //  dd($request->all());
        Validator::make($request->all(), [
            'name' => 'required|min:2|max:40|unique:albums,name,' . $request->album_id,
            'slug' => 'nullable|min:2|max:30|regex:/^\S*$/u|unique:albums,slug,' . $request->album_id,
            'language' => 'required'
        ])->validate();

        if ($request->hasFile('cover_image')):

            $requestImage = $request->file('cover_image');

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

        $album      = Album::findOrfail($request->album_id);
        $tabs       = explode(',',$request->tabs);
        $oldTabs    = $album->tabs;

        foreach (explode(',', $oldTabs) as $tab):
            if (!in_array($tab, $tabs)):
                $albumImages = GalleryImage::where('album_id' , $request->album_id)->where('tab', $tab)->get();
                foreach ($albumImages as $albumImage):
                    $toChange = GalleryImage::where('id', $albumImage->id)->first();
                    $toChange->tab = '';
                    $toChange->save();
                endforeach;
            endif;
        endforeach;

        $album->name        = $request->name;
        $album->language    = $request->language;

        if ($request->slug != null) :
            $album->slug = $request->slug;
        else :
            $album->slug = $this->make_slug($request->name);
        endif;

        if ($request->hasFile('cover_image')):
            $album->original_image   = str_replace("public/", "", $originalImageUrl);
            $album->thumbnail        = str_replace("public/", "", $thumbnailImageUrl);
            $album->disk = settingHelper('default_storage');
        endif;

        $album->meta_description      = $request->meta_description;
        $album->meta_keywords         = $request->meta_keywords;
        $album->tabs                  = $request->tabs;
        $album->save();

        return redirect()->route('albums')->with('success', __('successfully_updated'));
    }

    public function fetchAlbum(Request $request)
    {

        if(Sentinel::getUser()->roles->first()->slug=='xhinua-editor')
        {
                $select = $request->get('select');
                $value = $request->get('value');
                $data = Album::
                whereIn('slug',['xinhua-photo-bank','شنہوا-فوٹو-بینک','xinhua-video-service','شِنہواپاکستان-ویڈیوسروس'])
                ->where('language', $value)->get();
       
        }else{
                $select = $request->get('select');
                $value = $request->get('value');
                $data = Album::where('language', $value)->get();
                
        }
                $output = '<option value="">' . __('select_album') . '</option>';
                foreach ($data as $row) :
                    $output .= '<option value="' . $row->id . '">' . $row->name . '</option>';
                endforeach;

                echo $output;
    }

    public function fetchTabs(Request $request)
    {
        $select = $request->get('select');
        $value = $request->get('value');
        $data = Album::where('id', $value)->first();
        $output = '<option class="text-capitalize" value="">' . __('select_tab') . '</option>';

        foreach (explode(',', $data->tabs) as $tab) :
            $output .= '<option class="text-capitalize" value="' . $tab . '">' . $tab . '</option>';
        endforeach;

        echo $output;
    }

//    public function addCategory(Request $request)
//    {
//        Validator::make($request->all(), [
//            'name' => 'required|unique:image_categories|min:2|max:40',
//            'slug' => 'nullable|min:2|unique:image_categories|max:30|regex:/^\S*$/u',
//            'album_id' => 'required',
//        ])->validate();
//
//        $category = new ImageCategory();
//
//        $category->name = $request->name;
//        $category->album_id = $request->album_id;
//
//        if ($request->slug != null) :
//            $category->slug = $request->slug;
//        else :
//            $category->slug = $this->make_slug($request->name);
//        endif;
//
//        $category->save();
//
//        return redirect()->back()->with('success', __('successfully_added'));
//    }
//
//    public function editCategory($id)
//    {
//        $imageCategory  = ImageCategory::findOrfail($id);
//        $albums         = Album::all();
//        $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
//
//        return view('gallery::edit_category', compact('imageCategory', 'activeLang', 'albums'));
//    }
//
//    public function updateCategory(Request $request)
//    {
//        Validator::make($request->all(), [
//            'name'      => 'required|min:2|max:40|unique:image_categories,name,' . $request->category_id,
//            'slug'      => 'nullable|min:2|max:30|regex:/^\S*$/u|unique:image_categories,slug,' . $request->category_id,
//            'album_id'  => 'required'
//        ])->validate();
//
//        $imageCategory = ImageCategory::findOrfail($request->category_id);
//
//        $imageCategory->name = $request->name;
//        $imageCategory->album_id = $request->album_id;
//
//        if ($request->slug != null) :
//            $imageCategory->slug = $request->slug;
//        else :
//            $imageCategory->slug = $this->make_slug($request->name);
//        endif;
//
//        $imageCategory->save();
//
//        return redirect()->route('album-categories')->with('success', __('successfully_updated'));
//    }
//
//    public function fetchCategory(Request $request)
//    {
//        $select = $request->get('select');
//        $value = $request->get('value');
//        $data = ImageCategory::where('album_id', $value)->get();
//        $output = '<option value="">' . __('select_category') . '</option>';
//        foreach ($data as $row) :
//            $output .= '<option value="' . $row->id . '">' . $row->name . '</option>';
//        endforeach;
//
//        echo $output;
//    }

    public function addImage()
    {
        if(Sentinel::getUser()->roles->first()->slug=='xhinua-editor')
        {
            $activeLang = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
            $albums = Album::
            whereIn('slug',['xinhua-photo-bank','شنہوا-فوٹو-بینک','xinhua-video-service','شِنہواپاکستان-ویڈیوسروس'])
            ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
            $categories = Category::
            whereIn('slug',['xinhua-pakistan-service','شِنہوا-پاکستان-سروس'])
            ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
            $sub_categories = SubCategory::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();

        }
        else{
        $activeLang = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $albums = Album::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        $categories = Category::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        $sub_categories = SubCategory::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();

        }
        return view('gallery::add_gallery_image', compact('activeLang', 'albums','categories','sub_categories'));
    }

    public function getSubCategories(Request $request)
{
    $category_id = $request->input('category_id');
    
    $subCategories = SubCategory::where('category_id', $category_id)->pluck('sub_category_name', 'id')->toArray();

    return response()->json($subCategories);
}

    public function getSubClasses(Request $request)
    {
        $sub_category_id = $request->input('sub_category_id');
        
        $subClasses = SubClass::where('sub_category_id', $sub_category_id)->pluck('sub_class_name', 'id')->toArray();

        return response()->json($subClasses);
    }

    public function saveImageGallery(Request $request)
    {
        // dd($request);

        Validator::make($request->all(), [
            'category_id' => 'required',
            'album_id' => 'sometimes',
            'sub_category_id' => 'required',
            'sub_class_id' => 'nullable',
            'files' => 'required',
        ])->validate();
            // dd("after validating");
        if ($request->hasFile('files')):
            try {
                // dd("inside if block try");

                $images = $request->file('files');

                foreach ($images as $requestImage):
            // dd("inside foreach");
                    $galleryImage = new GalleryImage();

                    $fileType = $requestImage->getClientOriginalExtension();
                    $originalImageName = date('YmdHis') . "_galleryImage_big" . rand(1, 50) . '.' . $fileType;
                    $thumbnailImageName = date('YmdHis') . "_galleryImage_thumb" . rand(1, 50) . '.' . $fileType;
                    $customSmallImageName = date('YmdHis') . "_galleryImage_smallCustom" . rand(1, 50) . '.' . $fileType;
                    $customMediumImageName = date('YmdHis') . "_galleryImage_mediumCustom" . rand(1, 50) . '.' . $fileType;
                    $customLargeImageName = date('YmdHis') . "_galleryImage_largeCustom" . rand(1, 50) . '.' . $fileType;

                    if (strpos(php_sapi_name(), 'cli') !== false || settingHelper('default_storage') == 's3' || defined('LARAVEL_START_FROM_PUBLIC')) :
                        $directory = 'images/';
                        // dd("directory if");
                    else:
                        $directory = 'public/images/';
                    endif;

                    $originalImageUrl       = $directory . $originalImageName;
                    $thumbnailImageUrl      = $directory . $thumbnailImageName;
                    $smallImageUrl      = $directory . $customSmallImageName;
                    $mediumImageUrl      = $directory . $customMediumImageName;
                    $largeImageUrl      = $directory . $customLargeImageName;

                    if (settingHelper('default_storage') == 's3'):

                        //ogImage
                        $imgOriginal    = Image::make($requestImage)->stream();
                        $imgThumbnail   = Image::make($requestImage)->fit(100, 100)->stream();
                        $imgSmallCustom   = Image::make($requestImage)->fit(600, 400)->stream();
                        $imgMediumCustom   = Image::make($requestImage)->fit(1300, 450)->stream();
                        $imgLargeCustom   = Image::make($requestImage)->fit(1920, 500)->stream();

                        try {
                            Storage::disk('s3')->put($originalImageUrl, $imgOriginal);
                            Storage::disk('s3')->put($thumbnailImageUrl, $imgThumbnail);
                            Storage::disk('s3')->put($smallImageUrl, $imgSmallCustom);
                            Storage::disk('s3')->put($mediumImageUrl, $imgMediumCustom);
                            Storage::disk('s3')->put($largeImageUrl, $imgLargeCustom);

                        } catch (S3 $e) {
                            return redirect()->back()->with('error', __('something_went_wrong'));
                        }
                    elseif (settingHelper('default_storage') == 'local'):

                        Image::make($requestImage)->save($originalImageUrl);
                        Image::make($requestImage)->fit(100, 100)->save($thumbnailImageUrl);
                        Image::make($requestImage)
                        ->resize(600, 400)
                        ->save($smallImageUrl, 80);



                        $image = Image::make($requestImage);
                        $image->resize(1300, 450, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $image->save($mediumImageUrl);


                        // Image::make($requestImage)
                        // ->resize(1300, 450)
                        // ->save($mediumImageUrl, 80);
                        
                        Image::make($requestImage)
                        ->resize(1920, 500)
                        ->save($largeImageUrl, 80);

                        

                        // Image::make($requestImage)->fit(Manipulations::FIT_FILL,1300, 450)->save($mediumImageUrl);



                        // $image = Image::make($requestImage);

                        // // Resize the image to fit within a 1920x500 canvas without stretching
                        // $image->fit(1300, 450, function ($constraint) {
                        // $constraint->upsize(); // Prevent up-sizing the image if it's smaller than the specified dimensions
                        // });

                        // // Save the resized image
                        // $image->save($mediumImageUrl, 80);


                        // Image::make($requestImage)->fit(600, 400)->save($smallImageUrl);
                        // Image::make($requestImage)->fit(1300, 450)->save($mediumImageUrl);
                        // Image::make($requestImage)->fit(1920, 500)->save($largeImageUrl);

                    endif;
                    // dd("resized");

                    $galleryImage->original_image   = str_replace("public/", "", $originalImageUrl);
                    $galleryImage->thumbnail        = str_replace("public/", "", $thumbnailImageUrl);
                    $galleryImage->custom_small     = str_replace("public/", "", $smallImageUrl);
                    $galleryImage->custom_medium    = str_replace("public/", "", $mediumImageUrl);
                    $galleryImage->custom_large     = str_replace("public/", "", $largeImageUrl);


                    $galleryImage->album_id = $request->album_id;
                    $galleryImage->category_id = $request->category_id;
                    $galleryImage->sub_category_id = $request->sub_category_id;
                    $galleryImage->sub_class_id = $request->sub_class_id;
                    $galleryImage->tab = $request->tab;
                    $galleryImage->title = $request->title;
                    $galleryImage->description = $request->description;
                    $galleryImage->language = $request->language;
                    $galleryImage->disk = settingHelper('default_storage');
                    // dd("about to save",$galleryImage);
                    $galleryImage->save();
            // dd("saved");
                endforeach;
                // dd("saved");

                return redirect()->back()->with('success', __('successfully_added'));
            } catch (\Exception $e) {
                Log::error($e->getMessage());
                return null;
            }
        else:
            // dd("not saved");
            return redirect()->back()->with('error', __('something_went_wrong'));
        endif;
    }

    public function editImage($id)
    {
        $galleryImage       = GalleryImage::findOrfail($id);
        $activeLang         = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $albums             = Album::where('language', @$galleryImage->album->language)->get();
        //   $image_categories   = ImageCategory::where('album_id', $galleryImage->album_id)->get();
        $categories = Category::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        $sub_categories = SubCategory::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();

        return view('gallery::edit_gallery_image', compact('activeLang', 'albums','galleryImage','categories','sub_categories'));
    }

    public function updateImage(Request $request){
        //  dd($request->all());
        Validator::make($request->all(), [
            'album_id'  => 'sometimes',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'image'     => 'mimes:jpg,JPG,JPEG,jpeg,png|max:5120',
        ])->validate();

        $requestImage = $request->file('image');

        $galleryImage = GalleryImage::findOrfail($request->galleryImage_id);
    
        if(isset($requestImage)):

            if($galleryImage->disk =='s3') :
                if (Storage::disk('s3')->exists($galleryImage->original_image) && !blank($galleryImage->original_image)) :
                    Storage::disk('s3')->delete($galleryImage->original_image);
                endif;
                if (Storage::disk('s3')->exists($galleryImage->thumbnail) && !blank($galleryImage->thumbnail)) :
                    Storage::disk('s3')->delete($galleryImage->thumbnail);
                endif;
            elseif($galleryImage->disk =='local'):
                if (strpos(php_sapi_name(), 'cli') !== false || defined('LARAVEL_START_FROM_PUBLIC')) {
                    $path = '';
                }else{
                    $path = 'public/';
                }

                if (File::exists($path.$galleryImage->original_image) && !blank($galleryImage->original_image)) :
                    unlink($path.$galleryImage->original_image);
                endif;
                if (File::exists($path.$galleryImage->thumbnail) && !blank($galleryImage->thumbnail)) :
                    unlink($path.$galleryImage->thumbnail);
                endif;
            endif;

            $fileType = $requestImage->getClientOriginalExtension();

            $originalImageName = date('YmdHis') . "_galleryImage_big" . rand(1, 50) . '.' . $fileType;
            $thumbnailImageName = date('YmdHis') . "_galleryImage_thumb" . rand(1, 50) . '.' . $fileType;

            if (strpos(php_sapi_name(), 'cli') !== false || settingHelper('default_storage') == 's3' || defined('LARAVEL_START_FROM_PUBLIC')) :
                $directory = 'images/';
            else:
                $directory = 'public/images/';
            endif;

            $originalImageUrl = $directory . $originalImageName;
            $thumbnailImageUrl = $directory . $thumbnailImageName;

            if (settingHelper('default_storage') == 's3'):

                $imgOriginal = Image::make($requestImage)->stream();
                $imgThumbnail = Image::make($requestImage)->fit(100, 100)->stream();

                try {
                    Storage::disk('s3')->put($originalImageUrl, $imgOriginal);
                    Storage::disk('s3')->put($thumbnailImageUrl, $imgThumbnail);

                } catch (S3 $e) {
                    return redirect()->back()->with('error', __('something_went_wrong'));
                }

            elseif(settingHelper('default_storage') == 'local'):

                Image::make($requestImage)->save($originalImageUrl);
                Image::make($requestImage)->fit(100, 100)->save($thumbnailImageUrl);

            endif;

            $galleryImage->original_image   = str_replace("public/", "", $originalImageUrl);
            $galleryImage->thumbnail        = str_replace("public/", "", $thumbnailImageUrl);

            $galleryImage->disk             = settingHelper('default_storage');
        endif;
        $galleryImage->tab                  = $request->tab;
        $galleryImage->title                = $request->title;

        if($galleryImage->album_id != $request->album_id && $galleryImage->is_cover):
            $galleryImage->is_cover = 0;
        endif;
        $galleryImage->category_id = $request->category_id;
        $galleryImage->sub_category_id = $request->sub_category_id;
        $galleryImage->album_id             = $request->album_id;
        $galleryImage->description          = $request->description;

        $galleryImage->save();

        return redirect()->back()->with('success', __('successfully_updated'));
    }

    public function addVideo()
    {

        if(Sentinel::getUser()->roles->first()->slug=='xhinua-editor')
        {
            $activeLang = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
            $albums = Album::
            whereIn('slug',['xinhua-photo-bank','شنہوا-فوٹو-بینک','xinhua-video-service','شِنہواپاکستان-ویڈیوسروس'])
            ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
            $categories = Category::
            whereIn('slug',['xinhua-pakistan-service','شِنہوا-پاکستان-سروس'])
            ->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
            $sub_categories = SubCategory::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
    
        }else{
            $activeLang = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
            $albums = Album::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
            $categories = Category::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
            $sub_categories = SubCategory::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
    
        }
      
        return view('gallery::add_gallery_video', compact('activeLang', 'albums','categories','sub_categories'));
    }

    public function saveVideoGallery(Request $request)
    {
        try{
            
            Validator::make($request->all(), [
                'category_id' => 'sometimes',
                'sub_category_id' => 'sometimes',
                'title'             => 'required|min:2|unique:posts',
                'album_id'          => 'sometimes',
                'slug'              => 'nullable|min:2|unique:posts|regex:/^\S*$/u',
            ])->validate();

            if($request->video_url_type != null){
                Validator::make($request->all(), [
                    'video_thumbnail_id' => 'required'
                ])->validate();
            }
            else{
                Validator::make($request->all(), [
                    'video_id' => 'required'
                ])->validate();
            }

            // dd("el");
            
            $galleryVideo  = new GalleryVideo;
            if($request->video_url_type == null){
                $video         = Video::where('id',$request->video_id)->first();
                $video->thumbnail_id = $request->video_thumbnail_id;
                $video->save();
				$galleryVideo->video_id             = $request->video_id;
                $galleryVideo->video_thumbnail_id   = $request->video_thumbnail_id;
                
            }
            else{
                $galleryVideo->video_url_type       = $request->video_url_type;
                $galleryVideo->video_url            = $request->video_url;
                $galleryVideo->video_thumbnail_id   = $request->video_thumbnail_id;
                
            }
            // if(isset($request->slug))
            // {
            //     $galleryVideo->slug =  $request->slug;
            // }
            $galleryVideo->album_id = $request->album_id;
            $galleryVideo->category_id = $request->category_id;
            $galleryVideo->sub_category_id = $request->sub_category_id;

            $galleryVideo->language = $request->language;
            $galleryVideo->title    =  $request->title;
            $galleryVideo->description = $request->description;
            $galleryVideo->disk     = settingHelper('default_storage');
            
            $galleryVideo->save();

            return redirect()->back()->with('success', __('successfully_added'));

        }
        catch (\Exception $e) {
            dd($e->getMessage());
            Log::error($e->getMessage());
            return null;
        }
       
    }

    public function editVideo($id)
    {
        $galleryVideo       = GalleryVideo::findOrfail($id);
        $activeLang         = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $albums             = Album::where('language', @$galleryVideo->album->language)->get();
        $categories = Category::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
        $sub_categories = SubCategory::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();

        return view('gallery::edit_gallery_video', compact('activeLang', 'albums','galleryVideo','categories','sub_categories'));
    }

    public function updateVideo(Request $request){
    
        try{
            
            Validator::make($request->all(), [
                'title'             => 'required|min:2',
                'category_id' => 'required',
                'sub_category_id' => 'sometimes',
                'album_id'          => 'sometimes',
                // 'slug'              => 'nullable|min:2|unique:posts|regex:/^\S*$/u',
                'gallery_video'     => 'required',
            ])->validate();

            if($request->video_url_type == null){
                Validator::make($request->all(), [
                    'video_id' => 'required'
                ])->validate();
            }

            // dd("el");
            $galleryVideo  = GalleryVideo::find($request->gallery_video);

            if($request->video_url_type == null){

                $galleryVideo->video_id             = $request->video_id;

            }
            else{
                $galleryVideo->video_url_type       = $request->video_url_type;
                $galleryVideo->video_url            = $request->video_url;

            }
			
			if($request->video_thumbnail_id)
            {
                $galleryVideo->video_thumbnail_id   = $request->video_thumbnail_id;
            }
			
            if(isset($request->slug))
            {
                $galleryVideo->slug =  $request->slug;
            }
            $galleryVideo->album_id = $request->album_id;
            $galleryVideo->category_id = $request->category_id;
            $galleryVideo->sub_category_id = $request->sub_category_id;

            $galleryVideo->title    =  $request->title;
            $galleryVideo->description    =  $request->description;
            $galleryVideo->disk     = settingHelper('default_storage');

            $galleryVideo->update();

            return redirect()->back()->with('success', __('successfully_updated'));

        }
        catch (\Exception $e) {
            Log::error($e->getMessage());
            return null;
        }
    }


    public function setCover(Request $request){
        $galleryImage       = GalleryImage::findOrfail($request->image_id);

        $old_cover          = GalleryImage::where('album_id',$galleryImage->album_id)->where('is_cover',1)->first();

        if(isset($old_cover)):
            $old_cover->is_cover = 0;
            $old_cover->save();
        endif;

        $galleryImage->is_cover     = 1;
        $galleryImage->save();

        $data['status']     = "success";
        $data['message']    =  __('successfully_updated');

        echo json_encode($data);
    }

    public function filterImage(Request $request){
        $activeLang         = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $search_query       = $request;

        $albums         = Album::where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
             //    dd($request->language);
        // dd($request->album_id);
        $galleryImages = GalleryImage::when($request->input('album_id'), function ($q) use ($request){
                                       $q->where('album_id',$request->album_id);
                                    })
                                    ->when($request->input('search_key'), function ($q) use ($request){
                                        if(is_numeric($request->search_key))
                                        {
                                            $q->where('id',$request->search_key);
                                        }else{
                                            $q->where('title','like','%' . $request->search_key .'%');
                                        } 
                                    })
                                    ->when($request->input('language'), function ($q) use ($request){
                                        $q->where('language',$request->language);
                                     })
                                    ->orderBy('id','desc')
                                    ->paginate('15');
        return view('gallery::image_search',compact('albums','activeLang','search_query','galleryImages'));

    }

    public function filterVideos(Request $request){
        $activeLang         = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $search_query       = $request;

        $albums         = Album::where('language', $request->language ?? settingHelper('default_language'))->get();
        // dd($request->album_id);
        $galleryVideos = GalleryVideo::when($request->input('album_id'), function ($q) use ($request){
                                        $q->where('album_id',$request->album_id);
                                    })
                                    ->when($request->input('search_key'), function ($q) use ($request){
                                        if(is_numeric($request->search_key))
                                        {
                                            $q->where('id',$request->search_key);
                                        }else{
                                            $q->where('title','like','%' . $request->search_key .'%');
                                        } 
                                    })
                                    ->when($request->input('language'), function ($q) use ($request){
                                        $q->where('language',$request->language);
                                     })
                                    ->orderBy('id','desc')
                                    ->paginate('15');
        return view('gallery::video_search',compact('albums','activeLang','search_query','galleryVideos'));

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
}