<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model {

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tbl_subcat';
    // Product counts are not appended by default: the category menu loads
    // every category on every page and each append ran its own COUNT query.

    public function products() {
        return $this->hasMany('App\Product', 'i_subct', 'i_id');
    }

    public function getCountProductsAttribute() {
        return $this->hasMany('App\Product', 'i_subct', 'i_id')->count();
    }

}
