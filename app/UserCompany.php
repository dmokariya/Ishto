<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserCompany extends Model {

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tbl_companydet';
    protected $fillable = array('u_id', 'c_name', 'c_address', 'c_city', 'c_zip', 'c_state', 'c_country', 'c_phone', 'c_fax', 'int', 'mail', 'img', 'web', 'c_regyr', 'about', 'c_noemp');
    protected $guarded = array('c_id');    
    public $timestamps = false;
    
}
