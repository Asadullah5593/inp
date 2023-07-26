<?php

namespace Modules\Contact\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Contact\Entities\AboutUs;
use Validator;
use Modules\Language\Entities\Language;
use Image;
use DB;

class AboutUsController extends Controller
{
    public function aboutus()
    {
        $aboutUs         = AboutUs::get();
        $activeLang      = Language::where('status', 'active')->orderBy('name', 'ASC')->get();

        return view('contact::aboutus.index',compact('aboutUs','activeLang'));
    }
    public function create()
    {
        $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $aboutUs        = AboutUs::first();
        
        return view('contact::aboutus.create', compact('activeLang','aboutUs'));
    }

    public function store(Request $request)
    {
        try{
            Validator::make($request->all(), [
                'para1'   => 'required|min:10',
                'para2'   => 'nullable|min:10',
                'para3'   => 'nullable|min:10',
                // 'image'   => 'nullable|mimes:jpg,JPG,JPEG,jpeg,png|max:5120',
                'language'  => 'required',

            ])->validate();
            
            // $originalImageUrl     = "";

            $form_collect = $request->input();

            // $requestImage = $request->file('image');
           
            // // $contactUsImage = ContactUs::findOrfail($form_collect['image']);

            // if(isset($requestImage))
            // {
            //     $fileType = $requestImage->getClientOriginalExtension();
            //     $originalImageName = date('YmdHis') . "_aboutus" . rand(1, 50) . '.' . $fileType;

            //     if (strpos(php_sapi_name(), 'cli') !== false || settingHelper('default_storage') == 's3' || defined('LARAVEL_START_FROM_PUBLIC'))
            //     {
            //         $directory = 'images/';
            //     }
            //     else
            //     {
            //         $directory = 'public/images/';

            //     }
            //     $originalImageUrl       = $directory . $originalImageName;  
    
            //     if (settingHelper('default_storage') == 's3')
            //     {
            //         $imgOriginal = Image::make($requestImage)->stream();
            //         $imgThumbnail = Image::make($requestImage)->fit(100, 100)->stream();

            //         try {
            //             Storage::disk('s3')->put($originalImageUrl, $imgOriginal);

            //         } catch (S3 $e) {
            //             return redirect()->back()->with('error', __('something_went_wrong'));
            //         }
            //     }
            //     elseif(settingHelper('default_storage') == 'local'){

            //         Image::make($requestImage)->save($originalImageUrl);

            //     }
            // }
            // else{
            //     $originalImageUrl = "images/about_us_banner_logo.png";
            // }
            $about_us = new AboutUs;
          
            // $about_us->image            = str_replace("public/", "", $originalImageUrl);
            $about_us->para1          = $form_collect['para1'];
            $about_us->para2          = $form_collect['para2'];
            $about_us->para3          = $form_collect['para3'];
            $about_us->language        = $form_collect['language'];

            $about_us->save();

            $message    = "Successfully Added";
        
            return redirect()->route('aboutus')->with('success', $message);

        }
        catch(\Exception $e)
        {
            // dd($e->getMessage());
            DB::rollBack();
        }
    }

    public function edit($id)
    {
        $id             = decrypt($id);
        $aboutUs        = AboutUs::find($id);
        $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();

        return view('contact::aboutus.edit',compact('activeLang','aboutUs'));
    }

    public function update(Request $request)
    {
        try{
            Validator::make($request->all(), [
                'para1'   => 'required|min:10',
                'para2'   => 'nullable|min:10',
                'para3'   => 'nullable|min:10',
                // 'image'   => 'nullable|mimes:jpg,JPG,JPEG,jpeg,png|max:5120',
                'language'  => 'required',
                'about_us'  => 'required'
            ])->validate();
            
            // $originalImageUrl     = "";

            $form_collect = $request->input();
            // $requestImage = $request->file('image');
           
            // // $contactUsImage = ContactUs::findOrfail($form_collect['image']);

            // if(isset($requestImage))
            // {
            //     $fileType = $requestImage->getClientOriginalExtension();
            //     $originalImageName = date('YmdHis') . "_aboutus" . rand(1, 50) . '.' . $fileType;

            //     if (strpos(php_sapi_name(), 'cli') !== false || settingHelper('default_storage') == 's3' || defined('LARAVEL_START_FROM_PUBLIC'))
            //     {
            //         $directory = 'images/';
            //     }
            //     else
            //     {
            //         $directory = 'public/images/';

            //     }
            //     $originalImageUrl       = $directory . $originalImageName;  
    
            //     if (settingHelper('default_storage') == 's3')
            //     {
            //         $imgOriginal = Image::make($requestImage)->stream();
            //         $imgThumbnail = Image::make($requestImage)->fit(100, 100)->stream();

            //         try {
            //             Storage::disk('s3')->put($originalImageUrl, $imgOriginal);

            //         } catch (S3 $e) {
            //             return redirect()->back()->with('error', __('something_went_wrong'));
            //         }
            //     }
            //     elseif(settingHelper('default_storage') == 'local'){

            //         Image::make($requestImage)->save($originalImageUrl);

            //     }
            // }
            // else{
            //     $originalImageUrl = "images/about_us_banner_logo.png";
            // }
            $aboutUs    = AboutUs::find($form_collect['about_us']);
            
            if(isset($aboutUs->id))
            {
                // if(isset($requestImage))
                // {
                //     $aboutUs->image            = str_replace("public/", "", $originalImageUrl);
                // }else{
                //     $aboutUs->image        = $aboutUs->image;
                // }
                $aboutUs->para1          = $form_collect['para1'];
                $aboutUs->para2          = $form_collect['para2'];
                $aboutUs->para3          = $form_collect['para3'];
                $aboutUs->language       = $form_collect['language'];


                $aboutUs->update();
                $message    = "Successfully Updated";
            }
            
            return redirect()->route('aboutus')->with('success', $message);

        }
        catch(\Exception $e)
        {
            dd($e->getMessage());
            DB::rollBack();
        }
    }
}
