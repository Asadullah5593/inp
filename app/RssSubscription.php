<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class RssSubscription extends Model
{
    public function subscribeRss($object)
    {
        return DB::transaction(function () use ($object)
        {
            $subscription = new RssSubscription;
            $subscription->first_name   = $object['first_name'];
            $subscription->last_name    = $object['last_name'];
            $subscription->email        = $object['email'];
            $subscription->company_name = $object['company_name'];

            $subscription->save();

            return with($subscription);

        });
    }

    public function subscribedCategories()
    {
        return $this->hasMany(RssSubscribedCategories::class);
    }
}
