<?php

namespace App\Http\Traits;

use App\Category,
    DB;

trait CategoryTrait {

    public static function getCategory() {

        return Category::select(DB::raw('tbl_category.c_id as id,tbl_category.c_name as text'))
                        ->leftJoin('tbl_category_country', 'tbl_category.c_id', '=', 'tbl_category_country.cat_id')
                        ->orderBy('tbl_category.c_name')
                        ->where('tbl_category.c_status', '1')
                        ->orderBy('tbl_category.c_id', 'desc')
                        ->groupBy('tbl_category.c_id')
                        ->with('subCategory')
                        ->get()->toArray();
    }

}
