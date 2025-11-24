<?php

namespace App\Services;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Modules\Post\Entities\Category;
use Modules\Post\Entities\Post;
use Modules\Setting\Entities\Setting;
use Modules\Tag\Entities\Tag;
use Modules\Widget\Entities\Widget;
use Modules\Widget\Enums\WidgetContentType;
use LaravelLocalization;
use Sentinel;

class SocialShareService extends Service
{
    public function ShareWidget()
    {
       
        // return view('share-social', compact('shareComponent'));

        // return view('site.partials.components.share_links', compact('shareComponent'));
    }
}
