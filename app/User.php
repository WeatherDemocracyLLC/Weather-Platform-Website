<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use Notifiable,HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name','email', 'password','city','phone','profile_image','is_verify','location','lat','long','about','device_token','device_type','zipcode','city_lat','city_long','state','country', 'select_butterfly' ,'profile_status', 'verify_otp_timestamp','last_seen'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_seen'         => 'datetime',
    ];

    public function AauthAcessToken()
    {
        return $this->hasMany('\App\OauthAccessToken');
    }

    public function mayor()
    {
         return $this->belongsTo('App\Month_mayor','id','user_id');
    }

    public function lastMessage()
    {
        return $this->hasOne('App\Message','to')->latest();
    }
}
