<?php

namespace Modules\Gallery\Entities;

use Illuminate\Database\Eloquent\Model;

class GalleryVideo extends Model
{
    protected $fillable = [];

    public function getYoutubeVideoDetail()
    {
        $galleryVideos = GalleryVideo::where('video_url_type','youtube_url')->get();

        foreach($galleryVideos as $key => $val){
            
            $client = new \GuzzleHttp\Client();

            $video_id = explode('/',$val->video_url);

            if(isset($video_id[4]))
            {
                // $request = $client->get('https://www.googleapis.com/youtube/v3/videos?id='.end($video_id).'&key=AIzaSyBAWX1lZt7X8_wgra_4xkkPYBD61UGZ624&part=snippet,statistics&fields=items(id,snippet,statistics)');

                $request = $client->get('https://www.googleapis.com/youtube/v3/videos?id='.end($video_id).'&key=AIzaSyBvlDayt8DMa1kp4KqW09qN6gaWDd_hHro&part=snippet,statistics&fields=items(id,snippet,statistics)');

                // dd(json_decode($request->getBody()->getContents()));
                $response = json_decode($request->getBody()->getContents());
                // dd($response);
                if(isset($response->items[0]))
                {
                    $galleryVideos[$key]->ytapi= $response->items[0];
                    return $galleryVideos;
               
                }
            }
            
        }
    }

    public function album()
    {
        return $this->belongsTo('Modules\Gallery\Entities\Album');
    }

    public function videoThumbnail()
    {
        return $this->belongsTo('Modules\Gallery\Entities\Image', 'video_thumbnail_id','id');
    }
    
    public function video()
    {
        return $this->belongsTo('Modules\Gallery\Entities\Video', 'video_id','id');
    }

    
//    public function imageCategory()
//    {
//        return $this->belongsTo('Modules\Gallery\Entities\ImageCategory');
//    }

}
