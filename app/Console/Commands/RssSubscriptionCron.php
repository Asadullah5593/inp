<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Post\Entities\Category;
use App\RssSubscription;
use App\RssSubscribedCategories;
use Modules\Post\Entities\Post;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Jobs\SendEmailJob;

class RssSubscriptionCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rss-subscribe:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $subscription = RssSubscription::orderby('id','ASC')->with(['subscribedCategories'])->get();

        $subscriber_email['email'] = [];

        foreach($subscription as $rows)
        {
            // \Log::info(Carbon::today()->toDateString());
            // return 0;

            $subscribedCategories = $rows->subscribedCategories->pluck('category_id')->toArray();
            
            $posts = Post::whereIn('category_id',$subscribedCategories)->whereDate('created_at',Carbon::today()->toDateString())->orderby('id','DESC')->get();

            $email = $rows->email;
            $subject = "INP NEWSLETTER";

            // \Log::info($posts);
            Mail::send('setting::email.news_feed_template', [
                'posts' => $posts
            ], function ($message) use ($email, $subject) {
                $message->to($email);
                $message->subject($subject);
            });
            
        }
        
       
    }
}
