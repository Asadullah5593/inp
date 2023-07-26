<?php

namespace App\Http\View\Composers;

use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Modules\Social\Entities\SocialMedia;
use App\Services\SocialShareService;

class SocialShareComposer
{
    protected $socialShareService;

    public function __construct(SocialShareService $socialShareService)
    {
        $this->socialShareService = $socialShareService;
    }

    public function compose(View $view)
    {
        $currentUrl = currentUrl();
        $shareComponent = \Share::page(
            $currentUrl
        )
        ->facebook()
        ->twitter()       
        ->whatsapp()       
        // ->telegram()       
        ->linkedin()       
        ->reddit()       
        ->pinterest();

        
        // $shareComponent = $this->socialShareService->ShareWidget();
        $view->with('shareComponent', $shareComponent);
    }
}
