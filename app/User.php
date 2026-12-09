<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable {

    protected $primaryKey = 'u_id'; // or null

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'u_uniqid', 'fb_id', 't_id', 'l_id', 'g_id', 'u_name', 'u_firstnm', 'u_lastnm', 'u_email', 'u_pass', 'u_phone', 'u_country', 'u_status',
    ];
    protected $guarded = [
        'u_id',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'u_pass', 'remember_token',
    ];
    protected $appends = array(
        'count_followers', 'count_following'
    );

    /**
     * The password lives in the legacy u_pass column.
     *
     * @return string
     */
    public function getAuthPassword() {
        return $this->u_pass;
    }

    public function country() {
        return $this->belongsTo('App\Country', 'u_country', 'ctr_id');
    }

    public function followers() {
        return $this->belongsToMany('App\User', 'tbl_follower', 'to_uid', 'frm_uid');
    }

    public function following() {
        return $this->belongsToMany('App\User', 'tbl_follower', 'frm_uid', 'to_uid');
    }

    public function getCountFollowersAttribute() {
        return $this->hasMany('App\Follower', 'to_uid')->whereToUid($this->u_id)->count();
    }

    public function getCountFollowingAttribute() {
        return $this->hasMany('App\Follower', 'frm_uid')->whereFrmUid($this->u_id)->count();
    }

}
