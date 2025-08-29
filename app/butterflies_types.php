<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class butterflies_types extends Model
{
    protected $fillable = [
        'butterflies_title','butterflies_image', 'butterflies_type','sub_butterflies_type'
    ];

    public function subbutterflies() {
		return $this->hasMany('App\butterflies_types', 'sub_butterflies_type');
	}
}
