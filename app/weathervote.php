<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class weathervote extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'weatherdate', 'is_temp', 'temp_value','precipitation_id','user_id','min_weather','max_weather','vote_accurate'
    ];

    public function precipitation()
    {
        return $this->belongsTo('App\precipitation','precipitation_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
