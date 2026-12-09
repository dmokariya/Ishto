<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model {

    protected $table = "tbl_item";
    const CREATED_AT = 'i_crdate';
    protected $fillable = array('i_catid', 'i_subct', 'i_name', 'i_desc', 'i_userid', 'img1', 'img2', 'img3', 'img4', 'img5', 'img6', 'img7', 'img8', 'i_create', 'i_status');
    protected $guarded = array('i_id');

}
