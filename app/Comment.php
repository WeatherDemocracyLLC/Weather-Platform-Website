<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $table = 'post_comment';

    protected $fillable = ['post_id','user_id','comment','parent_comment_id'];

    public function user()
    {
         return $this->belongsTo('App\User','user_id','id');
    }
}
