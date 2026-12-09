<?php

namespace App\Http\Controllers;

use App\Http\Requests,
    Session,
    URL,
    Request,
    Auth,
    App\Country,
    App\Category,
    App\SubCategory,
    Validator;

class DropDownController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        //$this->middleware('auth');
        view()->share('title','ishtoapp');
    }

    /**
     * get the all countries from db
     *
     * @return \Illuminate\Http\Response
     */
    public function getCountry() {

        $input = Request::all();

        $str = isset($input["str"]) ? $input["str"] : "";
        $pageLimit = $input["pageLimit"];
        $page = isset($input["page"]) ? $input["page"] : "";
        $start = ($page - 1) * $pageLimit;

        $results = Country::select('ctr_id as id', 'ctr_name as text')->where('ctr_name', 'like', '%' . $str . '%');

        // status
        if (isset($input['status']) && $input['status'] != '') {
            $results = $results->where('ctr_status', '=', $input['status']);
        }

        $data['total'] = $results->count();
        $data['results'] = $results->take($pageLimit)->skip($start)->get()->toArray();

        return json_encode($data);
    }

    public function getCategory() {

        $input = Request::all();

        $str = isset($input["str"]) ? $input["str"] : "";
        $pageLimit = $input["pageLimit"];
        $page = isset($input["page"]) ? $input["page"] : "";
        $country_id = isset($input["country_id"]) ? $input["country_id"] : "";
        $start = ($page - 1) * $pageLimit;

        $results = Category::select('tbl_category.c_id as id', 'tbl_category.c_name as text')
                ->join('tbl_category_country', 'tbl_category.c_id', '=', 'tbl_category_country.cat_id')
                ->where('tbl_category.c_name', 'like', '%' . $str . '%');

        // status
        if (isset($input['status']) && $input['status'] != '') {
            $results = $results->where('tbl_category.c_status', '=', $input['status']);
        }

        if (isset($country_id) && $country_id != '') {
            $results = $results->where('tbl_category_country.ctr_id', '=', $country_id);
        }

        $data['total'] = $results->count();
        $data['results'] = $results->take($pageLimit)->skip($start)->get()->toArray();

        return json_encode($data);
    }

    public function getSubCategory() {

        $input = Request::all();

        $str = isset($input["str"]) ? $input["str"] : "";
        $pageLimit = $input["pageLimit"];
        $page = isset($input["page"]) ? $input["page"] : "";
        $category_id = isset($input["category_id"]) ? $input["category_id"] : "";
        $start = ($page - 1) * $pageLimit;

        $results = SubCategory::select('i_id as id', 'i_subctname as text')->where('i_subctname', 'like', '%' . $str . '%');

        // status
        if (isset($input['status']) && $input['status'] != '') {
            $results = $results->where('i_status', '=', $input['status']);
        }

        //category id
        if (isset($category_id) && $category_id != '') {
            $results = $results->where('i_catid', '=', $category_id);
        }

        $data['total'] = $results->count();
        $data['results'] = $results->take($pageLimit)->skip($start)->get()->toArray();

        return json_encode($data);
    }

}
