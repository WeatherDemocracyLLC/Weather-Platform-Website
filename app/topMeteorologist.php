<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class topMeteorologist extends Model
{
    protected $table = 'top_meteorologist';
    protected $fillable = ['user_id', 'number_of_votes', 'number_of_accurate_votes', 'vote_accuracy', 'month_year'];

    public function metrologist()
    {
         return $this->belongsTo('App\User','user_id','id');
    }
}
