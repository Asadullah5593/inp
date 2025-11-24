<?php

namespace App\Http\Controllers\Site;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Post\Entities\Category;
use Validator;
use DB;
use App\RssSubscription;
use App\RssSubscribedCategories;
use LaravelLocalization;

class RssSubscriptionController extends Controller
{
    public function index()
    {
        $categories = Category::orderby('id','ASC')->where('language', LaravelLocalization::setLocale() ?? settingHelper('default_language'))->get();
       
        // $rssFeedCategories = RssFeed::with(['category'])->get();

        return view('site.feed.rss_feed',compact('categories'));
        
    }
    public function subscribeRss(Request $request)
    {
        // dd($request->all());
        try{
            Validator::make($request->all(), [
                'first_name'            => 'required|min:3',
                'last_name'             => 'nullable|min:2',
                'email'                 => 'required|string|email|max:255|unique:rss_subscriptions',
                'company_name'          => 'nullable',
                'category_id'           => 'required|array',
                'category_id.*'         => 'required|string|distinct',
                'g-recaptcha-response'  => 'required|string',


            ])->validate();
            
            $form_collect = $request->input();
            $subscription = new RssSubscription;

            $curr_subscription = $subscription->subscribeRss($form_collect);

            $form_collect['rss_subscription_id']   = $curr_subscription->id;

            if(isset($curr_subscription->id))
            {
                $subscribed_categories = new RssSubscribedCategories;

                $curr_subscription = $subscribed_categories->subscribeRssCategories($form_collect);
            }
            return \redirect()->back()->with('success', __('You have successfully subscribed for RSS feed'));

        }
        catch(\Exception $e)
        {
            dd($e->getMessage());
            DB::rollBack();
        }
    }
}
