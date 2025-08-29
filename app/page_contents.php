<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class page_contents extends Model
{
    protected $fillable = [
        'email',
        'phone',
        'address',
    ];
}
