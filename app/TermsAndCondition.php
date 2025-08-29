<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TermsAndCondition extends Model
{
    protected $fillable =[
    'id',    
    'title',
    'content',
    'image',
    'status',

    ];
}
