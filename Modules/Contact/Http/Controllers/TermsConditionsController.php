<?php

namespace Modules\Contact\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Contact\Entities\TermsConditions;
use Validator;
use Modules\Language\Entities\Language;
use DB;


class TermsConditionsController extends Controller
{
    public function termsConditions()
    {
        $terms_conditions         = TermsConditions::get();
        $activeLang               = Language::where('status', 'active')->orderBy('name', 'ASC')->get();

        return view('contact::terms_conditions.index',compact('terms_conditions','activeLang'));
    }

    public function create()
    {
        $activeLang             = Language::where('status', 'active')->orderBy('name', 'ASC')->get();
        $terms_conditions        = TermsConditions::get();
        
        return view('contact::terms_conditions.create', compact('activeLang','terms_conditions'));
    }

    public function store(Request $request)
    {
        try{
            Validator::make($request->all(), [
                'title'     => 'required|min:2',
                'content'   => 'required|min:2',
                'language'  => 'required',

            ])->validate();
            

            $form_collect = $request->input();

            $termscondition             = new TermsConditions;
            $termscondition->title      = $form_collect['title'];

            $termscondition->content    = $form_collect['content'];
            $termscondition->language   = $form_collect['language'];
            
            $termscondition->save();
            
            return redirect()->route('terms_conditions')->with('success', __('successfully_added'));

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
        $terms_conditions = TermsConditions::find($id);
        $activeLang             = Language::where('status', 'active')->orderBy('name', 'ASC')->get();

        return view('contact::terms_conditions.edit',compact('activeLang','terms_conditions'));
    }

    public function update(Request $request)
    {
        // dd($request->input());
        try{
            Validator::make($request->all(), [
                'terms_conditions'      => 'required',
                'title'                 => 'required|min:2',
                'content'               => 'required|min:2',
                'language'              => 'required',

            ])->validate();
            
            $form_collect = $request->input();

            $form_collect['terms_conditions'] = decrypt($form_collect['terms_conditions']);

            $termscondition  = TermsConditions::find($form_collect['terms_conditions']);
            
            $termscondition->title          = $form_collect['title'];
            $termscondition->content        = $form_collect['content'];
            $termscondition->language   = $form_collect['language'];
           
            $termscondition->update();
            
            return redirect()->route('terms_conditions')->with('success', __('successfully_updated'));

        }
        catch(\Exception $e)
        {
            dd($e->getMessage());
            DB::rollBack();
        }
    }
}
