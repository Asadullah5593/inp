<?php

namespace Modules\Gallery\Entities;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [];
	public function videoThumbnail()
    {
        return $this->belongsTo('Modules\Gallery\Entities\Image', 'thumbnail_id','id');
    }
}
