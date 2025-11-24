<?php

namespace Modules\Contact\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Contact\Entities\ContactMessage;
use Modules\Contact\Entities\ContactUs;
use Validator;
use Illuminate\Support\Facades\Mail;
use Modules\Language\Entities\Language;
use Crypt;
use Image;
use DB;

class ContactController extends Controller
{
    public function index()
    {
        $contactMessages=ContactMessage::paginate(20);

        return view('contact::index',compact('contactMessages'));
    }

    public function show($id)
    {
        $contactMessage=ContactMessage::findOrFail($id);

        return view('contact::show',compact('contactMessage'));
    }

    public function replayMail(Request $request,$id){
        Validator::make($request->all(), [
            'message'   => 'required',
            'subject'   => 'required|min:2',
            
        ])->validate();

        try{

            $message=ContactMessage::findOrFail($id);
            sendMailTo($message->email,$request);

            return \redirect()->back()->with('success',__('successfully_send'));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('test_mail_error_message'));
        }
    }

    public function contactus()
    {
        $contactus = ContactUs::paginate(20);
        $activeLang      = Language::where('status', 'active')->orderBy('name', 'ASC')->get();

        return view('contact::contactus',compact('contactus','activeLang'));
    }
    public function create()
    {
        $activeLang     = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        // $ads            = Ad::orderBy('id', 'desc')->get();
        // $polls          = Poll::orderBy('id', 'desc')->get();

        // $tags           = Tag::orderby('id')->get();

        return view('contact::create', compact('activeLang'));
    }

    

    public function store(Request $request)
    {
        try{
            Validator::make($request->all(), [
                'title'     => 'required|min:2',
                'sub_text'  => 'nullable',
                'image'     => 'nullable|mimes:jpg,JPG,JPEG,jpeg,png|max:5120',
                'language'  => 'required'

            ])->validate();
            
            $originalImageUrl     = "";

            $form_collect = $request->input();

            $requestImage = $request->file('image');

            // $contactUsImage = ContactUs::findOrfail($form_collect['image']);

            if(isset($requestImage))
            {
                $fileType = $requestImage->getClientOriginalExtension();
                $originalImageName = date('YmdHis') . "_contactus" . rand(1, 50) . '.' . $fileType;

                if (strpos(php_sapi_name(), 'cli') !== false || settingHelper('default_storage') == 's3' || defined('LARAVEL_START_FROM_PUBLIC'))
                {
                    $directory = 'images/';
                }
                else
                {
                    $directory = 'public/images/';

                }
                $originalImageUrl       = $directory . $originalImageName;  
    
                if (settingHelper('default_storage') == 's3')
                {
                    $imgOriginal = Image::make($requestImage)->stream();
                    $imgThumbnail = Image::make($requestImage)->fit(100, 100)->stream();

                    try {
                        Storage::disk('s3')->put($originalImageUrl, $imgOriginal);

                    } catch (S3 $e) {
                        return redirect()->back()->with('error', __('something_went_wrong'));
                    }
                }
                elseif(settingHelper('default_storage') == 'local'){

                    Image::make($requestImage)->save($originalImageUrl);

                }
            }
           
            $contact_us = new ContactUs;
            $contact_us->image          = str_replace("public/", "", $originalImageUrl);
            $contact_us->title          = $form_collect['title'];
            $contact_us->address        = $form_collect['address'];
            $contact_us->sub_title      = $form_collect['sub_title'];
            $contact_us->incharge       = $form_collect['incharge_name'];
            $contact_us->contact        = $form_collect['phone_no'];
            $contact_us->whatsapp       = $form_collect['whatsapp'];
            $contact_us->language       = $form_collect['language'];

            $contact_us->save();
            
            return redirect()->route('contactus')->with('success', __('successfully_added'));

        }
        catch(\Exception $e)
        {
            // dd($e->getMessage());
            DB::rollBack();
        }
    }

    public function edit($id)
    {
        $id = decrypt($id);
        $contactUs = ContactUs::find($id);
        $activeLang      = Language::where('status', 'active')->orderBy('name', 'ASC')->get();

        return view('contact::edit',compact('contactUs','activeLang'));
    }

    public function update(Request $request)
    {
        // dd($request->input());
        try{
            Validator::make($request->all(), [
                'contactus'     => 'required',
                'title'         => 'required|min:2',
                'sub_text'      => 'nullable',
                'image'         => 'nullable|mimes:jpg,JPG,JPEG,jpeg,png|max:5120',
                'language'      => 'required'

            ])->validate();
            
            $originalImageUrl     = "";

            $form_collect = $request->input();

            $form_collect['contactus'] = decrypt($form_collect['contactus']);

            $requestImage = $request->file('image');

            // $contactUsImage = ContactUs::findOrfail($form_collect['image']);

            if(isset($requestImage))
            {
                $fileType = $requestImage->getClientOriginalExtension();
                $originalImageName = date('YmdHis') . "_contactus" . rand(1, 50) . '.' . $fileType;

                if (strpos(php_sapi_name(), 'cli') !== false || settingHelper('default_storage') == 's3' || defined('LARAVEL_START_FROM_PUBLIC'))
                {
                    $directory = 'images/';
                }
                else
                {
                    $directory = 'public/images/';

                }
                $originalImageUrl       = $directory . $originalImageName;  
    
                if (settingHelper('default_storage') == 's3')
                {
                    $imgOriginal = Image::make($requestImage)->stream();
                    $imgThumbnail = Image::make($requestImage)->fit(100, 100)->stream();

                    try {
                        Storage::disk('s3')->put($originalImageUrl, $imgOriginal);

                    } catch (S3 $e) {
                        return redirect()->back()->with('error', __('something_went_wrong'));
                    }
                }
                elseif(settingHelper('default_storage') == 'local'){

                    Image::make($requestImage)->save($originalImageUrl);

                }
            }
           
            $contact_us  = ContactUs::find($form_collect['contactus']);
            
            $contact_us->image          = str_replace("public/", "", $originalImageUrl);
            $contact_us->title          = $form_collect['title'];
            $contact_us->address        = $form_collect['address'];
            $contact_us->sub_title      = $form_collect['sub_title'];
            $contact_us->incharge       = $form_collect['incharge_name'];
            $contact_us->contact        = $form_collect['phone_no'];
            $contact_us->whatsapp       = $form_collect['whatsapp'];
            $contact_us->language       = $form_collect['language'];

            $contact_us->update();
            
            return redirect()->route('contactus')->with('success', __('successfully_updated'));

        }
        catch(\Exception $e)
        {
            // dd($e->getMessage());
            DB::rollBack();
        }
    }
}
