<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VoteChallenges extends Model
{
    protected $table = 'vote_challenges';
    protected $fillable = ['user_id', 'competitor_id', 'is_challenge_accept', 'is_vote_accurate', 'is_temp', 'is_temp_by_competitor', 'precipitation_id', 'precipitation_id_by_competitor','max_weather','min_weather','city','city_code','vote_temp_value_by_competitor','vote_temp_value','vote_date','vote_challenge_status'];

    public function precipitation()
    {
        return $this->belongsTo('App\precipitation','precipitation_id');
    }

    public function compititor()
    {
        return $this->belongsTo('App\User','competitor_id');
    }

    public function compititor1()
    {
        return $this->belongsTo('App\User','user_id');
    }

    public function precipitation_compititor()
    {
        return $this->belongsTo('App\precipitation','precipitation_id_by_competitor');
    }
    
}
