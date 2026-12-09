<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model {

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'email_templates';
    protected $fillable = array('type', 'value');
    protected $guarded = array('id');    
    public $timestamps = false;
    
}
