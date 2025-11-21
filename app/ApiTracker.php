<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ApiTracker extends Model
{
    protected $table = 'api_tracker';
    protected $fillable = ['last_hits', 'hit_count'];
    protected $casts = [
        'last_hits' => 'array', // Automatically decode JSON to array
    ];
}