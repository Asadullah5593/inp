<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TwiceDailyApiData extends Model
{
    protected $fillable = ['gold_data', 'currency_data', 'sports_data'];
    protected $casts = [
        'gold_data' => 'array',
        'currency_data' => 'array',
        'sports_data' => 'array',
    ];
}
