<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Push_notifications extends Model
{
    protected $fillable = ['user_id','message','notification_data','notification_type','status','sender_id'];
}
