<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Follower extends Model {

    protected $table = "tbl_follower";
    protected $fillable = array('frm_uid', 'to_uid', 'create');
    protected $guarded = array('f_id');

}
