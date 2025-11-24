<?php

use Illuminate\Support\Facades\Cache;
use Modules\Appearance\Enums\ThemeVisivilityStatus;
use Modules\Appearance\Entities\Theme;
use Modules\Setting\Entities\Setting;


function activeTheme()
{
    $activeTheme = Cache::rememberForever('activeTheme' , function (){
                        return Theme::where('status', ThemeVisivilityStatus::ACTIVE)->first();
                    });
    return $activeTheme;
}

function topHeader()
{
        $color1 = Setting::where('title', 'color1')->first();
        $color2 = Setting::where('title', 'color2')->first();
        $color3 = Setting::where('title', 'color3')->first();
        $array['color1']=$color1->value ?? '';
        $array['color2']=$color2->value ?? '';
        $array['color3']=$color3->value ?? '';

        return $array;
}

function logo()
{
    $logo = Setting::where('title', 'logo')->first(); 

        return $logo;
}
function currentUrl()
{
   return url()->current();
}

function menuUrl($menu)
{
    if ($menu->source       == 'custom'):
        return $menu->url ?? '#';
    elseif ($menu->source   == 'category') :
        return route('site.category', ['slug' => $menu['category']->slug]);

    elseif ($menu->source   == 'sub-category') :
            return route('site.sub-category', ['category'=> $menu->subCategory->category->slug,'slug' => $menu['subCategory']->slug]);

    elseif ($menu->source   == 'page') :
        if($menu->page_id == ""):
            return route('image.albums');
        else:
            return route('site.page', ['slug' => $menu['page']->slug]);
        endif;


    elseif ($menu->source   == 'post'):

        return route('article.detail', ['id' => $menu['post']->slug]);

    endif;
}



if (!function_exists('basePath')) {

    /**
     * description
     *
     * @param
     * @return
     */
    function basePath($image)
    {

        if (!blank($image)):
            if ($image->disk    == 'local') :

                //return public_path();

                if (strpos(php_sapi_name(), 'cli') !== false || defined('LARAVEL_START_FROM_PUBLIC')) {
                    return url('/');
                }else{
                    return url('/public');
                }
            else :
                return "https://s3." . config('filesystems.disks.s3.region') . ".amazonaws.com/" . config('filesystems.disks.s3.bucket');
            endif;
        endif;

    }
}

if (!function_exists('defaultModeCheck')) {

    /**
     * description
     *
     * @param
     * @return
     */
    function defaultModeCheck()
    {
        $mode       = Session::get('mode');
        if ($mode   == "") :
            Session::put('mode', data_get(activeTheme(), 'options.mode'));
        endif;
        return Session::get('mode');

    }
}

if (!function_exists('embedUrl')) {
    /**
     * description
     *
     * @param
     * @return
     */
    function embedUrl($url)
    {
        $url        = str_replace('watch?v=', 'embed/', $url);
        return $url;
    }
}

if (!function_exists('isFileExist')) {

    /**
     * description
     *
     * @param
     * @return
     */
    function isFileExist($item  = '', $file = '')
    {
        if (!blank($item) and !blank($file)) :
            if ($item->disk     == 'local') :
                if (strpos(php_sapi_name(), 'cli') !== false || defined('LARAVEL_START_FROM_PUBLIC')) {
                    $file = $file;
                }else{
                    $file = 'public/'.$file;
                }
                if (File::exists($file)) :
                    return true;
                endif;
             else :
                if (Storage::disk('s3')->exists($file)) :
                    return true;
                endif;
            endif;
        endif;

        return false;
    }
}

if (!function_exists('static_asset')) {

    function static_asset($path = ''){
        if (strpos(php_sapi_name(), 'cli') !== false || defined('LARAVEL_START_FROM_PUBLIC')) {
            return app('url')->asset($path);
        }else{
            return app('url')->asset('public/'.$path);
        }
    }
}

if (!function_exists('safari_check')) {

    function safari_check(){
        if (UserAgentBrowser(\Request()->header('User-Agent')) == 'Apple Safari' || UserAgentBrowser(\Request()->header('User-Agent')) == 'Safari' ||
            UserAgentBrowser(\Request()->header('User-Agent')) == 'Internet Explorer'):
            return true;
        endif;
        return false;
    }

}
if (!function_exists('profile_exist')) {

    function profile_exist($image = ''){
        if (strpos(php_sapi_name(), 'cli') !== false || defined('LARAVEL_START_FROM_PUBLIC')) {
            $file = $image;
        }else{
            $file = 'public/'.$image;
        }
        if (File::exists($file)) :
            return true;
        endif;
    }

}

    function trimContent($content,$length)
    {
        $trimmedContent = \Illuminate\Support\Str::limit($content, $length);
        
        if(str_contains($trimmedContent,'<br'))
        {
            $trimmedContentArray = explode("<br",$trimmedContent);
        }

        if(isset($trimmedContentArray[0]))
        {
            if(str_contains($trimmedContentArray[0],'style'))
            {
                $first_element  = explode("style",$trimmedContentArray[0]);
            }
            else{
                $first_element = explode(">",$trimmedContentArray[0]);
            }
            $trimmedContent = $trimmedContentArray[0];
        }
        else{
            if(str_contains($trimmedContent,'style'))
            {
                $first_element = explode("style",$trimmedContent);
            }
            else{
                $first_element = explode(">",$trimmedContent);
            }
        }

        $first_element = explode("<",$first_element[0]);
        
        if(isset($first_element[1]))
        {
            $element = "</".$first_element[1].">";
        }
        else{
            $element = "</".$first_element[0].">";

        }

        return $trimmedContentUpdated = $trimmedContent.str_replace(' ', '', $element);

    }
    
    function unicode_urldecode($url)
    {
    preg_match_all('/%u([[:alnum:]]{4})/', $url, $a);
   
    foreach ($a[1] as $uniord)
    {
        $dec = hexdec($uniord);
        $utf = '';
       
        if ($dec < 128)
        {
            $utf = chr($dec);
        }
        else if ($dec < 2048)
        {
            $utf = chr(192 + (($dec - ($dec % 64)) / 64));
            $utf .= chr(128 + ($dec % 64));
        }
        else
        {
            $utf = chr(224 + (($dec - ($dec % 4096)) / 4096));
            $utf .= chr(128 + ((($dec % 4096) - ($dec % 64)) / 64));
            $utf .= chr(128 + ($dec % 64));
        }
       
        $url = str_replace('%u'.$uniord, $utf, $url);
    }
   
    return urldecode($url);
}

function processContentUrls($content)
{
    // Process image URLs in content
    $content = preg_replace_callback('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', function($matches) {
        $imgTag = $matches[0];
        $src = $matches[1];
        
        // Convert any URL to relative path and then to absolute using asset()
        $relativePath = $src;
        
        // Remove any domain and protocol to get relative path
        $relativePath = preg_replace('/^https?:\/\/[^\/]+\//', '', $relativePath);
        
        // If it's a storage path, make it absolute using asset()
        if (strpos($relativePath, 'storage/') === 0) {
            $absoluteUrl = asset($relativePath);
            $imgTag = str_replace($src, $absoluteUrl, $imgTag);
        }
        
        // Remove any existing width and height attributes
        $imgTag = preg_replace('/width=["\'][^"\']*["\']/', '', $imgTag);
        $imgTag = preg_replace('/height=["\'][^"\']*["\']/', '', $imgTag);
        
        // Add responsive CSS classes and styles
        $imgTag = preg_replace('/<img/', '<img class="img-fluid" style="max-width: 100%; height: auto; display: block; margin: 0 auto;"', $imgTag);
        
        return $imgTag;
    }, $content);
    
    return $content;
}
// function processContentUrls($content)
// {
//     // Process image URLs in content
//     $content = preg_replace_callback('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', function($matches) {
//         $imgTag = $matches[0];
//         $src = $matches[1];
        
//         // Convert any URL to relative path and then to absolute using asset()
//         $relativePath = $src;
        
//         // Remove any domain and protocol to get relative path
//         $relativePath = preg_replace('/^https?:\/\/[^\/]+\//', '', $relativePath);
        
//         // If it's a storage path, make it absolute using asset()
//         if (strpos($relativePath, 'storage/') === 0) {
//             $absoluteUrl = asset($relativePath);
//             $imgTag = str_replace($src, $absoluteUrl, $imgTag);
//         }
        
//         // Set width and height to 1000x600
//         $imgTag = preg_replace('/width=["\'][^"\']*["\']/', 'width="1000"', $imgTag);
//         $imgTag = preg_replace('/height=["\'][^"\']*["\']/', 'height="600"', $imgTag);
        
//         // Add width and height if they don't exist
//         if (!strpos($imgTag, 'width=')) {
//             $imgTag = str_replace('<img', '<img width="1000"', $imgTag);
//         }
//         if (!strpos($imgTag, 'height=')) {
//             $imgTag = str_replace('<img', '<img height="600"', $imgTag);
//         }
        
//         return $imgTag;
//     }, $content);
    
//     return $content;
// }
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
/**
 * Generate the appropriate route for a post based on its category
 * 
 * @param string $categorySlug
 * @param string $postSlug
 * @return string
 */
function getPostRoute($categorySlug, $postSlug)
{
    // If the category is 'blogs', use the blogs.detail route
    if ($categorySlug === 'blogs') {
        return route('blogs.detail', ['slug' => $postSlug]);
    }
    
    // Otherwise, use the regular news.detail route
    return route('news.detail', ['category' => $categorySlug, 'slug' => $postSlug]);
}