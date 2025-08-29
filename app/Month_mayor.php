<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Month_mayor extends Model
{
    protected $table = 'month_mayor';
    protected $fillable = ['user_id', 'number_of_votes', 'number_of_accurate_votes', 'vote_accuracy', 'month_year', 'is_mayor'];

    public function mayor()
    {
         return $this->belongsTo('App\User','user_id','id');
    }

    public function user(){

        return $this->belongsTo('App\User','user_id','id');
    }
}
