<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Post_likes extends Model
{
    protected $fillable = ['post_id','user_id','like','dislike'];
}
