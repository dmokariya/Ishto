<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Category extends Model {

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tbl_category';
    // Product counts are not appended by default: the category menu loads
    // every category on every page and each append ran its own COUNT query.

    public function subCategory() {
        return $this->hasMany('App\SubCategory', 'i_catid');
    }

    public function products() {
        return $this->hasMany('App\Product', 'i_catid');
    }

    public function getCountProductsAttribute() {
        return $this->hasMany('App\Product', 'i_catid')->count();
    }

}
