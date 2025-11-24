<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class RssSubscribedCategories extends Model
{
    public function subscribeRssCategories($object)
    {
        return DB::transaction(function () use ($object)
        {
            $subscription_categories = new RssSubscribedCategories;
            $data = [];
            foreach($object['category_id'] as $key => $cat_id) {
                $data[] = [
                    'rss_subscription_id' => $object['rss_subscription_id'],
                    'category_id'         => $cat_id
                ];
            }

            RssSubscribedCategories::insert($data);
            
        });
    }
}
