<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Alerts extends Model
{
    protected $fillable = ['title','message','user_id','notification_type'];

    public function user(){

        return $this->belongsTo('App\User','user_id');
    }
}
