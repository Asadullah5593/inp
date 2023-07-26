<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use Modules\Post\Entities\Category;
use App\RssSubscription;
use App\RssSubscribedCategories;
use Modules\Post\Entities\Post;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'emails:send';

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

        foreach($subscription as $rows)
        {
            $subscribedCategories = $rows->subscribedCategories;
             
            foreach($subscribedCategories as $sub_rows)
            {
                // \Log::info(Carbon::today());

                $posts = Post::where(['category_id' => $sub_rows->category_id])->orderby('id','DESC')->get();

                $subscriber_email = $rows->email;

                // Mail::queue('send', function($m) use ($subscriber_email)
                // {
                //     $m->to($user->email)->subject('Email Confirmation');

                // });
            }
   
        }
        

    }
}
