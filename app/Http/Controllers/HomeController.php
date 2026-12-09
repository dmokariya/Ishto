<?php

namespace App\Http\Controllers;

use App\Http\Requests,
    Session,
    URL,
    Request,
    App\ContactUs,
    Mail,
    Auth,
    Validator,
    App\Product,
    App\Category,
    App\Review,
    Image,
    DB,
    App\User,
    App\UserCompany,
    App\Follower,
    Config,
    App\EmailTemplate,
    App\Http\Traits\CategoryTrait,
    Twilio;

class HomeController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        //$this->middleware('auth');
        view()->share('title', 'ishtoapp');
    }

    /**
     * Show the application home page.
     *
     * @return \Illuminate\Http\Response
     */
    public function home() {
        $products = Product::select(DB::raw('tbl_item.*,tbl_category.c_name as category,tbl_subcat.i_subctname as subcategory,CONCAT_WS(" ",users.u_firstnm,u_lastnm) as user,users.u_name,countries.ctr_name as countryName,users.u_image'))
                        ->join('users', 'users.u_id', '=', 'tbl_item.i_userid')
                        ->join('countries', 'users.u_country', '=', 'countries.ctr_id')
                        ->join('tbl_category', 'tbl_item.i_catid', '=', 'tbl_category.c_id')
                        ->join('tbl_subcat', 'tbl_item.i_subct', '=', 'tbl_subcat.i_id')
                        ->where('tbl_item.i_status', '1')
                        ->orderByRaw("RAND()")
                        ->take(8)->get()->toArray();

        $users = User::select(DB::raw('CONCAT_WS(" ",users.u_firstnm,u_lastnm) as user,users.u_name,countries.ctr_name as countryName,users.u_image,users.u_id'))
                        ->join('countries', 'users.u_country', '=', 'countries.ctr_id')
                        ->where('users.u_status', '1')
                        ->orderByRaw("RAND()")
                        ->take(8)->get()->toArray();

        if ($products) {
            updatePopularity("list_view", array_column($products, 'i_id'));
        }

        if (Auth::check()) {
            return view('afterLoginIndex', compact('products', 'users'));
        } else {
            return view('index', compact('products', 'users'));
        }
    }

    /*
     * ---------------------
     * timeline
     * ---------------------
     * load timeline view
     */

    public function timeline() {

        $user = User::select('users.*', 'user_company.*', 'users.u_id as user_id', 'users.u_id as u_id', 'company_country.ctr_name as companyCountry', 'countries.ctr_name as userCountry', 'countries.ctr_pid as userPhoneCode')
                ->leftJoin('countries', 'countries.ctr_id', '=', 'users.u_country')
                ->leftJoin('tbl_companydet as user_company', 'user_company.u_id', '=', 'users.u_id')
                ->leftJoin('countries as company_country', 'user_company.c_country', '=', 'company_country.ctr_id')
                ->where('users.u_id', Auth::user()->u_id)
                ->first();

        if ($user) {
            $user = $user->toArray();
        }

        if (Request::ajax()) {

            $input = Request::all();

            $following = Follower::select('to_uid')->where('frm_uid', Auth::user()->u_id)->lists('to_uid')->toArray();
            $following[] = Auth::user()->u_id;

            $pageLimit = 10;
            $page = isset($input["page"]) ? $input["page"] : 1;
            $start = ($page - 1) * $pageLimit;

            $products = DB::table('tbl_item')
                    ->select(DB::raw('"product" as type, tbl_item.i_crdate as created, users.u_name as product_by_u_name, tbl_item.i_id as product_id, tbl_item.i_name, tbl_item.i_desc, tbl_item.img1, tbl_item.img2, tbl_item.img3, tbl_item.img4, tbl_item.img5, tbl_item.img6, tbl_item.img7, tbl_item.img8, CONCAT_WS(" ",users.u_firstnm,users.u_lastnm) as product_by, users.u_id as product_by_id, users.u_image as product_by_image, NULL as product_quality, NULL as product_quantity, NULL as responsiveness, NULL as re_text, NULL as review_from, NULL as review_from_id, NULL as review_from_u_name, NULL as review_to, NULL as review_to_id, NULL as review_to_u_name, NULL as review_from_image, NULL as follow_from,NULL as follow_from_id, NULL as follow_from_u_name, NULL as follow_to, NULL as follow_to_id, NULL as follow_to_u_name, NULL as follow_from_image'))
                    ->join('users', 'users.u_id', '=', 'tbl_item.i_userid')
                    ->whereIn('tbl_item.i_userid', $following)
                    ->orderBy('tbl_item.i_crdate', 'desc');

            $reviews = DB::table('tbl_review')
                    ->select(DB::raw('"review" as type, tbl_review.re_date as created, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, tbl_review.re_quality as product_quality, tbl_review.re_quanity as product_quantity, tbl_review.re_resp as responsiveness, tbl_review.re_text, CONCAT_WS(" ",r_from.u_firstnm,r_from.u_lastnm) as review_from, r_from.u_id as review_from_id, r_from.u_name as review_from_u_name, CONCAT_WS(" ",r_to.u_firstnm,r_to.u_lastnm) as review_to, r_to.u_id as review_to_id, r_to.u_name as review_to_u_name, r_from.u_image as review_from_image, NULL, NULL, NULL, NULL, NULL, NULL, NULL'))
                    ->join('users as r_from', 'r_from.u_id', '=', 'tbl_review.re_from')
                    ->join('users as r_to', 'r_to.u_id', '=', 'tbl_review.re_to')
                    ->whereIn('tbl_review.re_from', $following)
                    ->orWhereIn('tbl_review.re_to', $following)
                    ->orderBy('tbl_review.re_date', 'desc');

            $following = DB::table('tbl_follower')
                    ->select(DB::raw('"follow" as type, tbl_follower.cdate as created, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, CONCAT_WS(" ",f_from.u_firstnm,f_from.u_lastnm) as follow_from, f_from.u_id as follow_from_id, f_from.u_name as follow_from_u_name, CONCAT_WS(" ",f_to.u_firstnm,f_to.u_lastnm) as follow_to, f_to.u_id as follow_to_id, f_to.u_name as follow_to_u_name, f_from.u_image as follow_from_image'))
                    ->join('users as f_from', 'f_from.u_id', '=', 'tbl_follower.frm_uid')
                    ->join('users as f_to', 'f_to.u_id', '=', 'tbl_follower.to_uid')
                    ->whereIn('tbl_follower.frm_uid', $following)
                    ->orWhereIn('tbl_follower.to_uid', $following)
                    ->orderBy('tbl_follower.cdate', 'desc');

            $timelineFinal = $products->union($reviews)->union($following);

            $querySql = $timelineFinal->toSql();

            $all_content_query = DB::table(DB::raw("($querySql) as a"))->mergeBindings($timelineFinal)->orderBy('created', 'desc')->skip($start)->take($pageLimit)->get();


            if (count($all_content_query)) {

                // update popularity
                $productIds = array();
                foreach ($all_content_query as $p) {
                    if ($p->type == "product" && $p->product_by_id != Auth::user()->u_id) {
                        $productIds[] = $p->product_id;
                    }
                }
                if ($productIds) {
                    updatePopularity("list_view", $productIds);
                }

                $data = view('timelineScroll', compact('all_content_query'))->render();
            } else {
                $data = "0";
            }

            // send ajaax response
            return array('result' => 'success', 'message' => '', 'data' => $data);
        }

        return view('timeline', compact('user'));
    }

    /*
     * ---------------------
     * getApp
     * ---------------------
     * get application download link through mobile no and country id
     */

    public function getApp() {
        $input = Request::all();

        $rules = array(
            'app_country' => 'required',
            'mobile_no' => 'required|numeric',
        );

        $messages = array(
            'app_country.required' => 'Country field is required',
            'mobile_no.required' => 'Mobile Number field is required',
            'mobile_no.numeric' => 'Mobile Number must contain numeric value',
        );

        $validator = Validator::make($input, $rules, $messages);

        if ($validator->passes()) {
            $message = 'Hi, Click on the link below to download Ishto mobile app. New approach to finding wholesale buyers and sellers. http://onelink.to/ishto -Team Ishto';
            try {
                Twilio::message($input['app_country'] . $input['mobile_no'], $message);
                $return = array('result' => 'success', 'message' => 'Message Sent Successfully', 'data' => '');
            } catch (\Exception $e) {
                $return = array('result' => 'invalid_no', 'message' => 'Invalid Mobile Number', 'data' => '');
            }
        } else {
            $return = array('result' => 'validation_error', 'message' => '', 'data' => $validator->messages());
        }

        return $return;
    }

    /*
     * ---------------------
     * products
     * ---------------------
     * load product view
     */

    public function products($catOrSubcatId = '', $cat_name = '', $subcat_name = '') {

        $input = Request::all();

        // These reach the view through compact(); without a country or category
        // filter they would never be defined and the page would fail.
        $country_name = '';
        $category_id = '';
        $subcategory_id = '';

        if (Auth::check()) {
            $user = User::select('users.*', 'user_company.*', 'users.u_id as user_id', 'users.u_id as u_id', 'company_country.ctr_name as companyCountry', 'countries.ctr_name as userCountry', 'countries.ctr_pid as userPhoneCode')
                    ->leftJoin('countries', 'countries.ctr_id', '=', 'users.u_country')
                    ->leftJoin('tbl_companydet as user_company', 'user_company.u_id', '=', 'users.u_id')
                    ->leftJoin('countries as company_country', 'user_company.c_country', '=', 'company_country.ctr_id')
                    ->where('users.u_id', Auth::user()->u_id)
                    ->first();

            if ($user) {
                $user = $user->toArray();
            }
        }

        if (isset($input['country']) && !empty($input['country'])) {
            $country_id = $input['country'];
            $country_name = \App\Country::select('ctr_name')->where('ctr_id', $country_id)->first()->ctr_name;
        }

        $categories = Category::select(DB::raw('tbl_category.c_id as id,tbl_category.c_name as text'))
                ->leftJoin('tbl_category_country', 'tbl_category.c_id', '=', 'tbl_category_country.cat_id')
                ->orderBy('tbl_category.c_name')
                ->where('tbl_category.c_status', '1');

        if (isset($country_id) && $country_id != '') {
            $categories = $categories->where('tbl_category_country.ctr_id', '=', $country_id);
            $countryCategory = Category::select('c_id')->join('tbl_category_country', 'tbl_category.c_id', '=', 'tbl_category_country.cat_id')->where('tbl_category.c_status', '1')->where('tbl_category_country.ctr_id', $country_id)->lists('c_id')->toArray();
        }

        $categories = $categories->orderBy('tbl_category.c_id', 'desc')->groupBy('tbl_category.c_id')->with('subCategory')->get()->toArray();

        // get Products with paginaation
        $products = Product::select(DB::raw('tbl_item.*,tbl_category.c_name as category,tbl_subcat.i_subctname as subcategory,concat_ws(" ",users.u_firstnm,users.u_lastnm) as user,users.u_name,users.u_image,countries.ctr_name'))
                ->join('users', 'users.u_id', '=', 'tbl_item.i_userid')
                ->join('tbl_category', 'tbl_item.i_catid', '=', 'tbl_category.c_id')
                ->join('tbl_subcat', 'tbl_item.i_subct', '=', 'tbl_subcat.i_id')
                ->join('countries', 'users.u_country', '=', 'countries.ctr_id');

        if (isset($countryCategory)) {
            if (!empty($countryCategory)) {
                $products = $products->whereIn('tbl_item.i_catid', $countryCategory);
                $products = $products->where('users.u_country', $country_id);
            } else {
                $products = $products->where('tbl_item.i_catid', 'IS NULL');
            }
        }

        $productCount = $products->count();

        if (isset($cat_name) && $cat_name != '' && $subcat_name == '') {
            $category_id = $catOrSubcatId;
            $products = $products->where('tbl_item.i_catid', $catOrSubcatId);
        } else if (isset($cat_name) && $cat_name != '' && $subcat_name != '') {
            $category_id = \App\SubCategory::select('i_catid')->where('i_id', $catOrSubcatId)->first()->i_catid;
            $subcategory_id = $catOrSubcatId;
            $products = $products->where('tbl_item.i_catid', $category_id)
                    ->where('tbl_item.i_subct', $catOrSubcatId);
        }

        $products = $products->orderBy('tbl_item.i_id', 'desc')->paginate(24);

        if (!empty($products->data)) {
            updatePopularity("list_view", array_column($products->data, "i_id"));
        }

        return view('products', compact('products', 'user', 'categories', 'productCount', 'category_id', 'subcategory_id', 'cat_name', 'subcat_name', 'country_name'));
    }

    /*
     * ---------------------
     * productDetail
     * ---------------------
     * load product detail view
     */

    public function productDetail($id = '') {
        if ($id) {

            $productDetail = Product::select(DB::raw('tbl_item.*,tbl_category.c_name as category,tbl_subcat.i_subctname as subcategory,CONCAT_WS(" ",users.u_firstnm,users.u_lastnm) as productBy,countries.ctr_name as userCountry,users.u_image as userImage,users.u_name'))
                            ->join('users', 'users.u_id', '=', 'tbl_item.i_userid')
                            ->join('countries', 'users.u_country', '=', 'countries.ctr_id')
                            ->join('tbl_category', 'tbl_item.i_catid', '=', 'tbl_category.c_id')
                            ->join('tbl_subcat', 'tbl_item.i_subct', '=', 'tbl_subcat.i_id')
                            ->where('tbl_item.i_id', $id)->first();

            if ($productDetail) {
                $productDetail['userDetail'] = User::with('followers', 'following')->where('u_id', $productDetail['i_userid'])->first()->toArray();
            }

            updatePopularity("modal_view", array($id));

            return view('productDetail', compact('productDetail'));
        }
    }

    /*
     * ---------------------
     * productDetail
     * ---------------------
     * load product detail view in seprate page
     */

    public function productDetailView($id = '', $name = '') {
        if ($id) {

            $products = Product::select(DB::raw('tbl_item.*,CONCAT_WS(" ",users.u_firstnm,u_lastnm) as user,users.u_name,countries.ctr_name as countryName,users.u_image'))
                            ->join('users', 'users.u_id', '=', 'tbl_item.i_userid')
                            ->join('countries', 'users.u_country', '=', 'countries.ctr_id')
                            ->where('tbl_item.i_status', '1')
                            ->where('tbl_item.i_id', '!=', $id)
                            ->orderByRaw("RAND()")
                            ->take(8)->get()->toArray();

            $productDetail = Product::select(DB::raw('tbl_item.*,tbl_category.c_name as category,tbl_subcat.i_subctname as subcategory,CONCAT_WS(" ",users.u_firstnm,users.u_lastnm) as productBy,countries.ctr_name as userCountry,users.u_image as userImage,users.u_name'))
                            ->join('users', 'users.u_id', '=', 'tbl_item.i_userid')
                            ->join('countries', 'users.u_country', '=', 'countries.ctr_id')
                            ->join('tbl_category', 'tbl_item.i_catid', '=', 'tbl_category.c_id')
                            ->join('tbl_subcat', 'tbl_item.i_subct', '=', 'tbl_subcat.i_id')
                            ->where('tbl_item.i_id', $id)->first();

            if ($productDetail) {
                $productDetail['userDetail'] = User::with('followers', 'following')->where('u_id', $productDetail['i_userid'])->first()->toArray();
            }

            if ($products) {
                updatePopularity("list_view", array_column($products, 'i_id'));
            }
            updatePopularity("detail_view", array($id));

            return view('productDetailView', compact('productDetail', 'name', 'products'));
        }
    }

    /*
     * ---------------------
     * userDetail
     * ---------------------
     * show user profile page
     */

    public function userDetail($u_name = '') {
        $user = User::select('users.*', 'user_company.*', 'users.u_id as user_id', 'users.u_id as u_id', 'company_country.ctr_name as companyCountry', 'countries.ctr_name as userCountry', 'countries.ctr_pid as userPhoneCode')
                        ->leftJoin('countries', 'countries.ctr_id', '=', 'users.u_country')
                        ->leftJoin('tbl_companydet as user_company', 'user_company.u_id', '=', 'users.u_id')
                        ->leftJoin('countries as company_country', 'user_company.c_country', '=', 'company_country.ctr_id')
                        ->where('users.u_name', $u_name)
                        ->with(
                                array('followers' => function ($q) {
                                        $q->with('country')->take(4);
                                    }, 'following' => function ($q2) {
                                        $q2->with('country')->take(4);
                                    }
                                )
                        )->first();
        if ($user) {

            $user = $user->toArray();

            $user['follow'] = Follower::where('to_uid', $user['u_id'])->where('frm_uid', (Auth::check() ? Auth::user()->u_id : 'is null'))->exists();

            $user['products'] = Product::select(DB::raw('tbl_item.*,tbl_category.c_name as category,tbl_subcat.i_subctname as subcategory,countries.ctr_name as countryName'))
                            ->join('users', 'users.u_id', '=', 'tbl_item.i_userid')
                            ->join('countries', 'users.u_country', '=', 'countries.ctr_id')
                            ->join('tbl_category', 'tbl_item.i_catid', '=', 'tbl_category.c_id')
                            ->join('tbl_subcat', 'tbl_item.i_subct', '=', 'tbl_subcat.i_id')
                            ->where('tbl_item.i_status', '1')
                            ->where('i_userid', $user['u_id'])
                            ->orderBy('i_id', 'desc')
                            ->take(3)->get()->toArray();

            if ((!Auth::check() && $user['products']) || (Auth::check() && $user['products'] && Auth::user()->u_id != $user['u_id'])) {
                updatePopularity("list_view", array_column($user['products'], 'i_id'));
            }

            $user['reviews'] = Review::select(DB::raw('tbl_review.*,CONCAT_WS(" ",users.u_firstnm,users.u_lastnm) as review_from,users.u_image,users.u_name as re_from_u_name'))
                            ->join('users', 'users.u_id', '=', 'tbl_review.re_from')
                            ->where('re_to', $user['u_id'])->where('re_status', '1')
                            ->take(4)->get()->toArray();

            return view('userDetail', compact('user'));
        } else {
            return view('error404');
        }
    }

    /*
     * ---------------------
     * userProducts
     * ---------------------
     * show user product page
     */

    public function userProducts($u_name = '') {

        $user = User::select('users.*', 'user_company.*', 'users.u_id as user_id', 'users.u_id as u_id', 'company_country.ctr_name as companyCountry', 'countries.ctr_name as userCountry', 'countries.ctr_pid as userPhoneCode')
                ->leftJoin('countries', 'countries.ctr_id', '=', 'users.u_country')
                ->leftJoin('tbl_companydet as user_company', 'user_company.u_id', '=', 'users.u_id')
                ->leftJoin('countries as company_country', 'user_company.c_country', '=', 'company_country.ctr_id')
                ->where('users.u_name', $u_name)
                ->first();
        if ($user) {

            $user = $user->toArray();

            $user['follow'] = Follower::where('to_uid', $user['u_id'])->where('frm_uid', (Auth::check() ? Auth::user()->u_id : 'is null'))->exists();

            $products = Product::select(DB::raw('tbl_item.*,tbl_category.c_name as category,tbl_subcat.i_subctname as subcategory,countries.ctr_name as countryName,users.*'))
                    ->join('users', 'users.u_id', '=', 'tbl_item.i_userid')
                    ->join('countries', 'users.u_country', '=', 'countries.ctr_id')
                    ->join('tbl_category', 'tbl_item.i_catid', '=', 'tbl_category.c_id')
                    ->join('tbl_subcat', 'tbl_item.i_subct', '=', 'tbl_subcat.i_id')
                    ->leftJoin('tbl_companydet as user_company', 'user_company.u_id', '=', 'users.u_id')
                    ->leftJoin('countries as company_country', 'user_company.c_country', '=', 'company_country.ctr_id')
                    ->where('tbl_item.i_status', '1')
                    ->where('i_userid', $user['u_id'])
                    ->orderBy('i_id', 'desc')
                    ->paginate(42);

            if ((!Auth::check() && $products['data']) || (Auth::check() && $products['data'] && Auth::user()->u_id != $user['u_id'])) {
                updatePopularity("list_view", array_column($$products['data'], 'i_id'));
            }

            return view('userProducts', compact('user', 'products'));
        } else {
            return view('error404');
        }
    }

    /*
     * ---------------------
     * userReviews
     * ---------------------
     * show user reviews page
     */

    public function userReviews($u_name = '') {
        $user = User::select('users.*', 'user_company.*', 'users.u_id as user_id', 'users.u_id as u_id', 'company_country.ctr_name as companyCountry', 'countries.ctr_name as userCountry', 'countries.ctr_pid as userPhoneCode')
                ->leftJoin('countries', 'countries.ctr_id', '=', 'users.u_country')
                ->leftJoin('tbl_companydet as user_company', 'user_company.u_id', '=', 'users.u_id')
                ->leftJoin('countries as company_country', 'user_company.c_country', '=', 'company_country.ctr_id')
                ->where('users.u_name', $u_name)
                ->first();
        if ($user) {

            $user = $user->toArray();

            $user['follow'] = Follower::where('to_uid', $user['u_id'])->where('frm_uid', (Auth::check() ? Auth::user()->u_id : 'is null'))->exists();

            $reviews = Review::select(DB::raw('tbl_review.*,CONCAT_WS(" ",users.u_firstnm,users.u_lastnm) as review_from,users.u_image,users.u_name as re_from_u_name'))
                    ->join('users', 'users.u_id', '=', 'tbl_review.re_from')
                    ->where('re_to', $user['u_id'])->where('re_status', '1')
                    ->orderBy('re_id', 'desc')
                    ->paginate(40);

            return view('userReviews', compact('user', 'reviews'));
        } else {
            return view('error404');
        }
    }

    /*
     * ---------------------
     * userFollowers
     * ---------------------
     * show user followers page
     */

    public function userFollowers($u_name = '') {
        $user = User::select('users.*', 'user_company.*', 'users.u_id as user_id', 'users.u_id as u_id', 'company_country.ctr_name as companyCountry', 'countries.ctr_name as userCountry', 'countries.ctr_pid as userPhoneCode')
                ->leftJoin('countries', 'countries.ctr_id', '=', 'users.u_country')
                ->leftJoin('tbl_companydet as user_company', 'user_company.u_id', '=', 'users.u_id')
                ->leftJoin('countries as company_country', 'user_company.c_country', '=', 'company_country.ctr_id')
                ->where('users.u_name', $u_name)
                ->first();
        if ($user) {

            $followers = $user->followers()->with('country')->paginate(40);

            $user = $user->toArray();

            $user['follow'] = Follower::where('to_uid', $user['u_id'])->where('frm_uid', (Auth::check() ? Auth::user()->u_id : 'is null'))->exists();

            return view('userFollowers', compact('user', 'followers'));
        } else {
            return view('error404');
        }
    }

    /*
     * ---------------------
     * userFollowing
     * ---------------------
     * show user following page
     */

    public function userFollowing($u_name = '') {
        $user = User::select('users.*', 'user_company.*', 'users.u_id as user_id', 'users.u_id as u_id', 'company_country.ctr_name as companyCountry', 'countries.ctr_name as userCountry', 'countries.ctr_pid as userPhoneCode')
                ->leftJoin('countries', 'countries.ctr_id', '=', 'users.u_country')
                ->leftJoin('tbl_companydet as user_company', 'user_company.u_id', '=', 'users.u_id')
                ->leftJoin('countries as company_country', 'user_company.c_country', '=', 'company_country.ctr_id')
                ->where('users.u_name', $u_name)
                ->first();
        if ($user) {

            $following = $user->following()->with('country')->paginate(40);

            $user = $user->toArray();

            $user['follow'] = Follower::where('to_uid', $user['u_id'])->where('frm_uid', (Auth::check() ? Auth::user()->u_id : 'is null'))->exists();

            return view('userFollowing', compact('user', 'following'));
        } else {
            return view('error404');
        }
    }

    /*
     * ---------------------
     * chat page
     * ---------------------
     * show chat page
     */

    public function showChat($u_id = '') {
        return view('chat.index');
    }

    /*
     * ---------------------
     * getAppModal
     * ---------------------
     * load get app view modal
     */

    public function getAppModal() {
        return view('getAppModal');
    }

    /*
     * ---------------------
     * videoModal
     * ---------------------
     * load video in modal
     */

    public function videoModal() {
        return view('videoModal');
    }

    /*
     * ---------------------
     * addProduct
     * ---------------------
     * load add product view
     */

    public function addProduct() {
        return view('addProduct');
    }

    /*
     * ---------------------
     * insertProduct
     * ---------------------
     * insert new product
     */

    public function insertProduct() {
        $input = Request::all();

        $rules = array(
            'name' => 'required',
            'category' => 'required',
            'subCategory' => 'required',
            'description' => 'required'
        );

        if (Auth::check() && Auth::user()->u_country == '') {
            $rules['country'] = 'required';
        }

        // validation messages
        $message = array(
            "name.required" => "The Name field is required",
            "category.required" => "The Category field is required",
            "subCategory.required" => "The Subcategory field is required",
            "description.required" => "The Description field is required.",
            "country.required" => "The Country field is required.",
        );

        $validator = Validator::make($input, $rules, $message);

        if ($validator->passes()) {
            $images = array_filter($input['product_image']['image']);
            if (empty($images)) {
                $customValidation[] = array('result' => 'image_error', 'message' => "Atleast one photo is required", "data" => '');
            }
            if (isset($customValidation) && !empty($customValidation)) {
                return array('result' => 'custom_validation_error', 'message' => "", "data" => $customValidation);
            }

            $insertData = array(
                'i_catid' => $input['category'],
                'i_subct' => $input['subCategory'],
                'i_name' => $input['name'],
                'i_desc' => $input['description'],
                'i_userid' => Auth::check() ? Auth::user()->u_id : NULL,
                'i_status' => '1'
            );

            if (Auth::check() && isset($input['country']) && $input['country']) {
                User::where('u_id', Auth::user()->u_id)->update(array('u_country' => $input['country']));
            }

            if (isset($input['product_image']) && !empty($input['product_image'])) {
                $productImage = $input['product_image'];
                $images = $productImage['image'];
                $paths = $productImage['path'];
                // A product has room for eight photos; the form posts them in order.
                $imagesCount = min(count($images), 8);
                for ($i = 0; $i < $imagesCount; $i++) {
                    $filename = $images[$i];
                    $path = isset($paths[$i]) ? $paths[$i] : 'uploads/';
                    $insertData['img' . ($i + 1)] = $filename;
                    if (file_exists($path . $filename)) {
                        $file = $path . $filename;
                        if (isset($file)) {
                            $attachmentDir = 'upload/';
                            $orginalDir = 'upload/itm_image/';
                            $thumbDir = 'upload/itm_thumb/';
                            if (!is_dir($attachmentDir)) {
                                mkdir($attachmentDir, 0777, true);
                            }
                            if (!is_dir($orginalDir)) {
                                mkdir($orginalDir, 0777, true);
                            }
                            if (!is_dir($thumbDir)) {
                                mkdir($thumbDir, 0777, true);
                            }
                            // open an image file
                            $img = Image::make($file);

                            // backup status
                            $img->backup();

                            // perform some modifications
                            $img->resize(250, 188, function ($constraint) {
                                $constraint->aspectRatio();
                            });
                            // finally we save the image as a new file
                            $img->save($thumbDir . 'thumb_list_' . $filename);

                            // reset image (return to backup state)
                            $img->reset();

                            // perform other modifications  
                            $img->resize(300, 300, function ($constraint) {
                                $constraint->aspectRatio();
                            });
                            $img->save($thumbDir . 'thumb_detail_' . $filename);

                            // reset image (return to backup state)
                            $img->reset();

                            // perform other modifications  
                            $img->resize(100, 100, function ($constraint) {
                                $constraint->aspectRatio();
                            });
                            $img->save($thumbDir . 'thumb_detail_carousel_' . $filename);

                            rename($file, $orginalDir . $filename);
                        }
                    }
                }
            }

            Product::create($insertData);

            $return = array('result' => "success", 'message' => '');
        } else {
            $return = array('result' => 'validation_error', 'message' => "", "data" => $validator->messages());
        }

        return $return;
    }

    /*
     * ---------------------
     * editProfile
     * ---------------------
     * load edit personal info form
     */

    public function editProfile($id) {
        if (!Auth::check() || (int) Auth::user()->u_id !== (int) $id) {
            abort(403);
        }
        $user = User::select('users.*', 'user_company.*', 'users.u_id as user_id', 'company_country.ctr_name as companyCountry', 'countries.ctr_name as userCountry', 'countries.ctr_pid as userPhoneCode')
                        ->leftJoin('countries', 'countries.ctr_id', '=', 'users.u_country')
                        ->leftJoin('tbl_companydet as user_company', 'user_company.u_id', '=', 'users.u_id')
                        ->leftJoin('countries as company_country', 'user_company.c_country', '=', 'company_country.ctr_id')
                        ->where('users.u_id', $id)->first();
        if ($user) {
            $user = $user->toArray();
            return view('editProfile', compact('user'));
        }
    }

    /*
     * ---------------------
     * editPassword
     * ---------------------
     * load edit password info form
     */

    public function editPassword($id) {
        if (!Auth::check() || (int) Auth::user()->u_id !== (int) $id) {
            abort(403);
        }
        $user = User::select('users.*', 'user_company.*', 'users.u_id as user_id', 'company_country.ctr_name as companyCountry', 'countries.ctr_name as userCountry', 'countries.ctr_pid as userPhoneCode')
                        ->leftJoin('countries', 'countries.ctr_id', '=', 'users.u_country')
                        ->leftJoin('tbl_companydet as user_company', 'user_company.u_id', '=', 'users.u_id')
                        ->leftJoin('countries as company_country', 'user_company.c_country', '=', 'company_country.ctr_id')
                        ->where('users.u_id', $id)->first();
        if ($user) {
            $user = $user->toArray();
            return view('editProfilePassword', compact('user'));
        }
    }

    /*
     * ---------------------
     * editBusiness
     * ---------------------
     * load edit business info form
     */

    public function editBusiness($id) {
        if (!Auth::check() || (int) Auth::user()->u_id !== (int) $id) {
            abort(403);
        }
        $user = User::select('users.*', 'user_company.*', 'users.u_id as user_id', 'company_country.ctr_name as companyCountry', 'countries.ctr_name as userCountry', 'countries.ctr_pid as userPhoneCode')
                        ->leftJoin('countries', 'countries.ctr_id', '=', 'users.u_country')
                        ->leftJoin('tbl_companydet as user_company', 'user_company.u_id', '=', 'users.u_id')
                        ->leftJoin('countries as company_country', 'user_company.c_country', '=', 'company_country.ctr_id')
                        ->where('users.u_id', $id)->first();
        if ($user) {
            $user = $user->toArray();
            return view('editProfileBusiness', compact('user'));
        }
    }

    /*
     * ---------------------
     * updateProfile
     * ---------------------
     * update profile information
     */

    public function updateProfile($id) {

        // A user may only edit their own profile.
        if (!$id || !Auth::check() || (int) Auth::user()->u_id !== (int) $id) {
            return array('result' => 'error', 'message' => 'You are not allowed to edit this profile..!!');
        }

        if ($id) {
            $input = Request::all();

            $profileImageValidate = FALSE;
            $coverImageValidate = FALSE;

            $profileImageFileName = $input['profile_image'];
            $profileImageFilePath = $input['profile_image_path'];
            $coverImageFileName = isset($input['cover_image']) ? $input['cover_image'] : '';
            $coverImageFilePath = isset($input['cover_image_path']) ? $input['cover_image_path'] : '';

            $rules = array(
                'first_name' => 'required',
                'last_name' => 'required',
                'user_profile_country_hidden' => 'required',
                'email' => 'required|email|unique:users,u_email,' . $id . ',u_id',
                'phone' => 'required|numeric',
            );

            $messages = array(
                'firstName.required' => 'First Name field is required',
                'lastName.required' => 'Last Name field is required',
                'user_profile_country_hidden.required' => 'Country field is required',
                'email.required' => 'Email field is required',
                'email.email' => 'Email field must contain valid email address',
                'phone.required' => 'Mobile Number field is required',
                'phone.numeric' => 'Mobile Number must contain numeric value',
                'phone_verified.required_with' => 'Please verify your Mobile Number.',
                'email_verified.required_with' => 'Please verify your E-mail address.',
            );

            $validator = Validator::make($input, $rules, $messages);

            if ($validator->passes()) {

                if (isset($profileImageFileName) && $profileImageFileName != '') {
                    if (file_exists($profileImageFilePath . '/' . $profileImageFileName)) {
                        $file = $profileImageFilePath . '/' . $profileImageFileName;
                        $width = Image::make($file)->width();
                        $height = Image::make($file)->height();
                        if ($width < 150 || $height < 115) {
                            $c = new CommonController();
                            $c->deleteUpload($profileImageFileName, $profileImageFilePath);
                            $profileImageValidate = TRUE;
                        } else {
                            $profileImageValidate = FALSE;
                        }
                    }
                }

                if (isset($coverImageFileName) && $coverImageFileName != '') {
                    if (file_exists($coverImageFilePath . '/' . $coverImageFileName)) {
                        $file = $coverImageFilePath . '/' . $coverImageFileName;
                        $width = Image::make($file)->width();
                        $height = Image::make($file)->height();
                        if ($width < 400 || $height < 150) {
                            $c = new CommonController();
                            $c->deleteUpload($coverImageFileName, $coverImageFilePath);
                            $coverImageValidate = TRUE;
                        } else {
                            $coverImageValidate = FALSE;
                        }
                    }
                }

                if ($profileImageValidate) {
                    $customValidation[] = array('result' => 'profile_image_error', 'message' => 'The Minimum Profile Image Size 150x115');
                }

                if ($coverImageValidate) {
                    $customValidation[] = array('result' => 'cover_image_error', 'message' => 'The Minimum Cover Image Size 400x150');
                }

                if (isset($customValidation) && !empty($customValidation)) {
                    return array('result' => 'custom_validation_error', 'message' => "", "data" => $customValidation);
                }

                $data = array(
                    'u_firstnm' => $input['first_name'],
                    'u_lastnm' => $input['last_name'],
                    'u_email' => $input['email'],
                    'u_phone' => $input['phone'],
                    'u_country' => $input['user_profile_country_hidden'],
                    'u_wrkemail' => isset($input['work_email']) && $input['work_email'] ? $input['work_email'] : NULL,
                    'u_addr' => isset($input['address']) && $input['address'] ? $input['address'] : NULL,
                    'u_zip' => isset($input['zip']) && $input['zip'] ? $input['zip'] : NULL,
                    'u_city' => isset($input['city']) && $input['city'] ? $input['city'] : NULL,
                    'u_state' => isset($input['state']) && $input['state'] ? $input['state'] : NULL,
                );

                if (isset($profileImageFileName) && $profileImageFileName != '') {
                    if (file_exists($profileImageFilePath . '/' . $profileImageFileName)) {
                        $file = $profileImageFilePath . '/' . $profileImageFileName;
                        $newProfileImageFileName = time() . '_' . str_replace(' ', '_', $profileImageFileName);
                        if (isset($file)) {
                            $attachmentDir = 'upload/';
                            $originalDir = 'upload/user_img/';
                            $thumbDir = 'upload/user_thumb/';
                            if (!is_dir($attachmentDir)) {
                                mkdir($attachmentDir, 0777, true);
                            }
                            if (!is_dir($thumbDir)) {
                                mkdir($thumbDir, 0777, true);
                            }
                            if (!is_dir($originalDir)) {
                                mkdir($originalDir, 0777, true);
                            }
                            rename($file, $originalDir . $newProfileImageFileName);
                            Image::make($originalDir . $newProfileImageFileName)->resize(270, null, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($thumbDir . 'thumb_' . $newProfileImageFileName);
                        }
                    }
                    $data["u_image"] = isset($newProfileImageFileName) ? $newProfileImageFileName : NULL;
                }

                if (isset($coverImageFileName) && $coverImageFileName != '') {
                    if (file_exists($coverImageFilePath . '/' . $coverImageFileName)) {
                        $file = $coverImageFilePath . '/' . $coverImageFileName;
                        $newCoverImageFileName = time() . '_' . str_replace(' ', '_', $coverImageFileName);
                        if (isset($file)) {
                            $attachmentDir = 'upload/';
                            $originalDir = 'upload/cover_img/';
                            if (!is_dir($attachmentDir)) {
                                mkdir($attachmentDir, 0777, true);
                            }
                            if (!is_dir($originalDir)) {
                                mkdir($originalDir, 0777, true);
                            }
                            Image::make($file)->resize(870, null, function ($constraint) {
                                $constraint->aspectRatio();
                            })->save($originalDir . $newCoverImageFileName);
                            unlink($file);
                        }
                    }
                    $data["cover_img"] = isset($newCoverImageFileName) ? $newCoverImageFileName : NULL;
                }


                User::where('u_id', $id)->update($data);

                $return = array('result' => 'success', 'message' => 'Profile Detail Updated Successfully..!!', 'data' => '');
            } else {
                $return = array('result' => 'validation_error', 'message' => '', 'data' => $validator->messages());
            }
        } else {
            $return = array('result' => 'error', 'message' => 'Something went wrong..!!Please try after refreshing the page.', 'data' => '');
        }

        return $return;
    }

    /*
     * ---------------------
     * updatePassword
     * ---------------------
     * update password information
     */

    public function updatePassword($id) {

        // A user may only change their own password.
        if (!$id || !Auth::check() || (int) Auth::user()->u_id !== (int) $id) {
            return array('result' => 'error', 'message' => 'You are not allowed to change this password..!!');
        }

        if ($id) {
            $input = Request::all();

            $rules = array(
                'password' => 'confirmed',
            );

            $messages = array(
                'password.required' => 'Password field is required',
            );

            $validator = Validator::make($input, $rules, $messages);

            if ($validator->passes()) {

                $data = array();

                if ($input['password']) {
                    $data['u_pass'] = Hash::make($input['password']);
                }

                User::where('u_id', $id)->update($data);

                $return = array('result' => 'success', 'message' => 'Password Detail Updated Successfully..!!', 'data' => '');
            } else {
                $return = array('result' => 'validation_error', 'message' => '', 'data' => $validator->messages());
            }
        } else {
            $return = array('result' => 'error', 'message' => 'Something went wrong..!!Please try after refreshing the page.', 'data' => '');
        }

        return $return;
    }

    /*
     * ---------------------
     * updateBusiness
     * ---------------------
     * update business information
     */

    public function updateBusiness($id) {

        // A user may only edit their own company details.
        if (!$id || !Auth::check() || (int) Auth::user()->u_id !== (int) $id) {
            return array('result' => 'error', 'message' => 'You are not allowed to edit this business..!!');
        }

        if ($id) {
            $input = Request::all();

            $rules = array(
                'c_mail' => 'email',
                'c_phone' => 'numeric',
            );

            $messages = array(
                'c_mail.email' => 'Email field must contain valid email address',
                'c_phone.numeric' => 'Phone Number must contain numeric value',
            );

            $validator = Validator::make($input, $rules, $messages);

            if ($validator->passes()) {

                $companyData = array(
                    'c_name' => isset($input['c_name']) && $input['c_name'] ? $input['c_name'] : NULL,
                    'c_address' => isset($input['c_address']) && $input['c_address'] ? $input['c_address'] : NULL,
                    'c_city' => isset($input['c_city']) && $input['c_city'] ? $input['c_city'] : NULL,
                    'c_zip' => isset($input['c_zip']) && $input['c_zip'] ? $input['c_zip'] : NULL,
                    'c_state' => isset($input['c_state']) && $input['c_state'] ? $input['c_state'] : NULL,
                    'c_country' => isset($input['c_country']) && $input['c_country'] ? $input['c_country'] : NULL,
                    'c_phone' => isset($input['c_phone']) && $input['c_phone'] ? $input['c_phone'] : NULL,
                    'c_fax' => isset($input['c_fax']) && $input['c_fax'] ? $input['c_fax'] : NULL,
                    'mail' => isset($input['c_mail']) && $input['c_mail'] ? $input['c_mail'] : NULL,
                    'web' => isset($input['c_web']) && $input['c_web'] ? $input['c_web'] : NULL,
                    'about' => isset($input['c_about']) && $input['c_about'] ? $input['c_about'] : NULL,
                );

                if (UserCompany::where('u_id', $id)->exists()) {
                    UserCompany::where('u_id', $id)->update($companyData);
                } else {
                    $companyData['u_id'] = $id;
                    UserCompany::create($companyData);
                }
                $return = array('result' => 'success', 'message' => 'Business Detail Updated Successfully..!!', 'data' => '');
            } else {
                $return = array('result' => 'validation_error', 'message' => '', 'data' => $validator->messages());
            }
        } else {
            $return = array('result' => 'error', 'message' => 'Something went wrong..!!Please try after refreshing the page.', 'data' => '');
        }

        return $return;
    }

    /*
     * ---------------------
     * contactMail
     * ---------------------
     * send contact us mail
     */

    public function contactMail() {

        $input = Request::all();

        $rules = array(
            'name' => 'required',
            'phone' => 'numeric',
            'email' => 'required|email',
            'comment' => 'required'
        );

        // validation messages
        $message = array(
            "email.email" => "The Email field must contain valid email address.",
            "name.required" => "The Name field is required",
            "phone.required" => "The Phone field must contain numeric value",
            "email.required" => "The Email field is required",
            "comment.required" => "The Message field is required.",
        );

        $validator = Validator::make($input, $rules, $message);

        if ($validator->passes()) {

            $insertData = array(
                'name' => $input['name'],
                'phone' => $input['phone'],
                'subject' => $input['subject'],
                'email' => $input['email'],
                'message' => $input['comment']
            );

            ContactUs::create($insertData);

            Mail::send('ContactMail', $input, function ($message) use ($input) {

                $message->to(array(env('CONTACT_US_MAIL1'), env('CONTACT_US_MAIL2')));
                $message->replyTo($input['email'], $input['name']);
                $message->subject('Contact Us - Ishto');
            });

            return array('result' => "success", 'message' => '<strong>Well done!</strong>&nbsp;Your message has been sent successfully.');
        } else {
            return array('result' => 'validation_error', 'message' => "", "data" => $validator->messages());
        }
    }

    /*
     * ---------------------
     * followUnfollowPeople
     * ---------------------
     * follow unfollow people on button click
     */

    public function followUnfollowPeople($type = '', $toId = '', $fromId = '') {
        if ($type && $toId && $fromId) {
            $data = array(
                'frm_uid' => $fromId,
                'to_uid' => $toId,
            );

            $follow = Follower::where('frm_uid', $fromId)->where('to_uid', $toId)->exists();

            if ($follow) {
                if ($type == 'unfollow') {
                    Follower::where('frm_uid', $fromId)->where('to_uid', $toId)->delete();
                }
            } else {
                if ($type == 'follow') {
                    $data = array(
                        'frm_uid' => $fromId,
                        'to_uid' => $toId,
                        'cdate' => date('Y-m-d H:i:s'),
                    );
                    Follower::insert($data);
                }
            }
            $return = array('result' => 'success', 'data' => '', 'message' => '');
        } else {
            $return = array('result' => 'error', 'data' => '', 'message' => '');
        }
        return $return;
    }

    /*
     * ---------------------
     * addReview
     * ---------------------
     * load add review view
     */

    public function addReview($reviewToId = '') {
        return view('addReview', compact('reviewToId'));
    }

    /*
     * ---------------------
     * insertreview
     * ---------------------
     * insert user review
     */

    public function insertReview($id) {

        $review = Review::where('re_from', Auth::user()->u_id)->where('re_to', $id)->exists();

        if ($review) {
            return array('result' => 'already_exist_error', 'message' => "You have already rated this user.", "data" => '');
        }

        $input = Request::all();

        $rules = array(
            'response' => 'required',
            'quality' => 'required',
            'quantity' => 'required',
            'review' => 'required'
        );

        // validation messages
        $message = array(
            "response.required" => "Responsiveness rating is required",
            "quality.required" => "Product Quality rating is required",
            "quantity.required" => "Product Quantity rating is required",
            "review.required" => "The Review field is required.",
        );

        $validator = Validator::make($input, $rules, $message);

        if ($validator->passes()) {

            $values = array($input['response'], $input['quality'], $input['quantity']);

            $avg = array_sum($values) / count($values);

            $insertData = array(
                're_from' => Auth::check() ? Auth::user()->u_id : NULL,
                're_to' => $id,
                're_text' => $input['review'],
                're_quality' => $input['quality'],
                're_quanity' => $input['quantity'],
                're_resp' => $input['response'],
                're_avg' => $avg,
                're_date' => date('Y-m-d H:i:s'),
                're_status' => '1',
            );

            Review::create($insertData);

            return array('result' => "success", 'message' => 'Your review has been posted successfully.');
        } else {
            return array('result' => 'validation_error', 'message' => "", "data" => $validator->messages());
        }
    }

    /*
     * ---------------------
     * getSearchPeople
     * ---------------------
     * get people from search query
     */

    public function getSearchPeople($search = '') {
        $search = strtolower(trim($search));

        $return = array();
        $like = '%' . strtolower($search) . '%';
        $users = User::whereRaw('LOWER(users.u_firstnm) like ?', array($like))->orWhereRaw('LOWER(users.u_lastnm) like ?', array($like))->orWhereRaw('LOWER(CONCAT_WS(" ",users.u_firstnm,users.u_lastnm)) like ?', array($like))->orderBy('u_id', 'desc')->take(4)->get()->toArray();

        if (count($users)) {
            foreach ($users as $key => $u) {

                // main image url
                if ($u['u_image'] && file_exists('upload/user_thumb/thumb_' . $u['u_image'])) {
                    $main_thumb_url = 'upload/user_thumb/thumb_' . $u['u_image'];
                    $main_original_url = 'upload/user_img/' . $u['u_image'];
                } else {
                    $main_thumb_url = 'assets/img/main_thumb_default.jpg';
                }

                $return[$key]['user_detail_url'] = route('userDetail', array($u['u_name']));
                $return[$key]['user_image_url'] = asset($main_thumb_url);
                $return[$key]['user_name'] = str_limit(ucwords($u['u_firstnm'] . ' ' . $u['u_lastnm']), 18, '...');
                $return[$key]['type'] = 'people';
            }
        }
        $main_thumb_url = 'assets/img/search_icon.png';
        $return[4]['user_detail_url'] = route('search', array('people', $search));
        $return[4]['user_image_url'] = asset($main_thumb_url);
        $return[4]['user_name'] = str_limit('See all results for "' . $search . '"', 30, '...');
        $return[4]['type'] = 'search';
        return $return;
    }

    /*
     * ---------------------
     * getSearchProducts
     * ---------------------
     * get products from search query
     */

    public function getSearchProducts($search = '') {
        $search = strtolower(trim($search));

        $return = array();
        $like = '%' . strtolower($search) . '%';
        $products = Product::whereRaw('LOWER(tbl_item.i_name) like ?', array($like))->orderBy('i_id', 'desc')->take(4)->get()->toArray();

        if (count($products)) {
            foreach ($products as $key => $p) {

                // main image url
                if ($p['img1'] && file_exists('upload/itm_thumb/thumb_list_' . $p['img1'])) {
                    $product_thumb_url = 'upload/itm_thumb/thumb_list_' . $p['img1'];
                } else {
                    $product_thumb_url = 'assets/img/product_thumb_list_default.jpg';
                }

                $return[$key]['product_detail_url'] = route('productDetail', array($p['i_id']));
                $return[$key]['product_image_url'] = asset($product_thumb_url);
                $return[$key]['product_name'] = str_limit(ucwords($p['i_name']), 18, '...');
                $return[$key]['type'] = 'product';
            }
        }
        $product_thumb_url = 'assets/img/search_icon.png';
        $return[4]['product_detail_url'] = route('search', array('products', $search));
        $return[4]['product_image_url'] = asset($product_thumb_url);
        $return[4]['product_name'] = str_limit('See all results for "' . $search . '"', 30, '...');
        $return[4]['type'] = 'search';
        return $return;
    }

    /*
     * ---------------------
     * search
     * ---------------------
     * load search page depending search type
     */

    public function search($searchType = '', $searchKey = '') {
        if ($searchType && $searchKey) {
            if (Request::ajax()) {

                $input = Request::all();

                $search = strtolower(trim($searchKey));
                $pageLimit = 12;
                $page = isset($input["page"]) ? $input["page"] : 1;
                $start = ($page - 1) * $pageLimit;
                $like = '%' . strtolower($search) . '%';

                if ($searchType == 'products') {

                    $data = Product::select(DB::raw('tbl_item.*,CONCAT_WS(" ",users.u_firstnm,u_lastnm) as user,users.u_name,countries.ctr_name as countryName,users.u_image'))
                                    ->join('users', 'users.u_id', '=', 'tbl_item.i_userid')
                                    ->join('countries', 'users.u_country', '=', 'countries.ctr_id')
                                    ->where('tbl_item.i_status', '1')
                                    ->whereRaw('LOWER(tbl_item.i_name) like ?', array($like))
                                    ->orderBy('i_id', 'desc')
                                    ->skip($start)->take($pageLimit)->get()->toArray();
                } else if ($searchType == 'people') {

                    $data = User::select(DB::raw('CONCAT_WS(" ",users.u_firstnm,u_lastnm) as user,users.u_name,countries.ctr_name as countryName,users.u_image,users.u_id'))
                                    ->join('countries', 'users.u_country', '=', 'countries.ctr_id')
                                    ->where('users.u_status', '1')
                                    ->where(function ($query) use ($like) {
                                        $query->whereRaw('LOWER(users.u_firstnm) like ?', array($like))
                                              ->orWhereRaw('LOWER(users.u_lastnm) like ?', array($like))
                                              ->orWhereRaw('LOWER(CONCAT_WS(" ",users.u_firstnm,users.u_lastnm)) like ?', array($like));
                                    })
                                    ->orderBy('u_id', 'desc')
                                    ->skip($start)->take($pageLimit)->get()->toArray();
                }

                if (count($data)) {
                    $return = view('searchScroll', compact('data', 'searchType'))->render();
                } else {
                    $return = "0";
                }
                // send ajaax response
                return array('result' => 'success', 'message' => '', 'data' => $return);
            }
            return view('search', compact('searchType', 'searchKey'));
        } else {
            return view('error404');
        }
    }

    /*
     * --------------------------
     * productThumb
     * --------------------------
     * generate thumb images for the main images
     * 
     */

    function productThumb() {
        set_time_limit(0);
        $path = 'upload/itm_image/';
        $thumbPath = 'upload/itm_thumb/';
        $files = scandir($path);
        foreach ($files as $file) {
            if ($file != "." && $file != "..") {

                //thumb_detail
                if (!file_exists($thumbPath . "thumb_detail_" . $file)) {

                    // open an image file
                    $img = Image::make($path . $file);

                    // backup status
                    $img->backup();

                    // perform some modifications
                    $img->resize(250, 188, function ($constraint) {
                        $constraint->aspectRatio();
                    });
                    // finally we save the image as a new file
                    $img->save($thumbPath . 'thumb_list_' . $file);

                    // reset image (return to backup state)
                    $img->reset();

                    // perform other modifications  
                    $img->resize(300, 300, function ($constraint) {
                        $constraint->aspectRatio();
                    });
                    $img->save($thumbPath . 'thumb_detail_' . $file);

                    // reset image (return to backup state)
                    $img->reset();

                    // perform other modifications  
                    $img->resize(100, 100, function ($constraint) {
                        $constraint->aspectRatio();
                    });
                    $img->save($thumbPath . 'thumb_detail_carousel_' . $file);

                    echo $file . "<br />";
                }
            }
        }
        return "done";
    }

    /*
     * --------------------------
     * userThumb
     * --------------------------
     * generate thumb images for the main images
     * 
     */

    function userThumb() {
        set_time_limit(0);
        $path = 'upload/user_img/';
        $thumbPath = 'upload/user_thumb/';
        $files = scandir($path);
        foreach ($files as $file) {
            if ($file != "." && $file != "..") {

                //thumb_detail
                if (!file_exists($thumbPath . "thumb_" . $file)) {

                    // open an image file
                    $img = Image::make($path . $file);

                    // backup status
                    $img->backup();

                    // perform some modifications
                    $img->resize(270, null, function ($constraint) {
                        $constraint->aspectRatio();
                    });
                    // finally we save the image as a new file
                    $img->save($thumbPath . 'thumb_' . $file);

                    // reset image (return to backup state)
                    $img->reset();

                    echo $file . "<br />";
                }
            }
        }
        return "done";
    }

    /*
     * ---------------------
     * community
     * ---------------------
     * load get community page view
     */

    public function community() {
        return view('community');
    }

    /*
     * ---------------------
     * terms
     * ---------------------
     * load get terms page view
     */

    public function terms() {
        return view('terms');
    }

    /*
     * ---------------------
     * privacy
     * ---------------------
     * load get privacy page view
     */

    public function privacy() {
        return view('privacy');
    }

    /*
     * ---------------------
     * faq
     * ---------------------
     * load get faq view
     */

    public function faq() {
        return view('faq');
    }

    /*
     * ---------------------
     * introEmail
     * ---------------------
     * intro email after 3 days through cronjob
     */

    public function introEmail() {

        // get users registered three days ago
        $users = User::select('u_email', 'u_firstnm', 'u_lastnm')
                ->whereRaw('DATE(created_at) = ?', array(date('Y-m-d', strtotime('-3 days'))))
                ->get();


        if (count($users)) {
            $subject = EmailTemplate::where('type', 'intro_email_subject')->first();
            $body = EmailTemplate::where('type', 'intro_email')->first();

            if (!$subject || !$body) {
                return;
            }

            foreach ($users as $u) {

                $data["subject"] = $subject->value;
                $data["email"] = $u['u_email'];
                $messageContent = str_replace("{name}", $u['u_firstnm'] . " " . $u['u_lastnm'], $body->value);

                Mail::send('auth.emails.contentEmail', array('messageContent' => $messageContent), function($message) use ($data) {
                    $message->to($data['email'])
                            ->replyTo(env('MAIL_REPLY_TO'), env('MAIL_REPLY_TO_NAME'))
                            ->subject($data['subject']);
                });
            }
        }
    }

    /*
     * ------------------------------------
     * increasePopularity
     * ------------------------------------
     * 
     * daily cronjob
     * 
     */

    function increasePopularity() {

        $increment = rand(4, 12);
        DB::table('tbl_item')
                ->update([
                    'popularity' => DB::raw('popularity + ' . $increment)
        ]);
    }

    /*
     * ---------------------------------
     * visitedProfile
     * ---------------------------------
     * 
     * notiy user when someone visits profile
     * 
     */

    function visitedProfile() {
        $input = Request::all();
        $loggedInUser = Auth::user();
        $visitedUser = User::where('u_id', $input['user_id'])->first();

        // keep this user id in session
        $viewedUserIds = session("viewedUserIds") ? session("viewedUserIds") : array();

        if (!in_array($input['user_id'], $viewedUserIds)) { // new visited profile
            $viewedUserIds[] = $visitedUser["u_id"];
            session(array("viewedUserIds" => $viewedUserIds));

            if ($visitedUser['u_email']) {
                Mail::send('emails.profileVisit', array('loggedInUser' => $loggedInUser, 'visitedUser' => $visitedUser), function($message) use($visitedUser, $loggedInUser) {
                    $message->to(env("APP_ENV") == "local" ? "varlani.akash85@gmail.com" : $visitedUser['u_email'])
                            ->subject($loggedInUser['u_firstnm'] . " " . $loggedInUser['u_lastnm'] . " visited your profile!");
                });
            }
            return "success";
        } else {
            return "already visited";
        }
    }

    /*
     * ---------------------------------
     * visitedProduct
     * ---------------------------------
     * 
     * notiy user when someone visits product
     * 
     */

    function visitedProduct() {

        $input = Request::all();
        $loggedInUser = Auth::user();
        $visitedUser = User::where('u_id', $input['user_id'])->first();

        // keep this user id in session
        $viewedProductUserIds = session("viewedProductUserIds") ? session("viewedProductUserIds") : array();

        if (!in_array($input['user_id'], $viewedProductUserIds)) { // new visited profile
            $viewedProductUserIds[] = $visitedUser["u_id"];
            session(array("viewedProductUserIds" => $viewedProductUserIds));

            if ($visitedUser['u_email']) {
                Mail::send('emails.productViewed', array('loggedInUser' => $loggedInUser, 'visitedUser' => $visitedUser), function($message) use($visitedUser, $loggedInUser) {
                    $message->to(env("APP_ENV") == "local" ? "varlani.akash85@gmail.com" : $visitedUser['u_email'])
                            ->subject($loggedInUser['u_firstnm'] . " " . $loggedInUser['u_lastnm'] . "  viewed your products!");
                });
            }
            return "success";
        } else {
            return "already visited";
        }
    }

    /*
     * ---------------------
     * login
     * ---------------------
     * load login page view
     */

    public function login() {
        return view('login');
    }

    /*
     * ---------------------
     * signup
     * ---------------------
     * load signup page view
     */

    public function signup() {
        return view('signup');
    }

    /*
     * ---------------------
     * howItWorks
     * ---------------------
     * load how ti works page view
     */

    public function howItWorks() {
        return view('howItWorks');
    }

    /*
     * ---------------------
     * inviteEmail
     * ---------------------
     * send invitation via mail
     */

    public function inviteEmail() {

        $input = Request::all();

        $rules = array(
            'invite_email' => 'required|email',
        );

        // validation messages
        $message = array(
            "invite_email.email" => "The Email field must contain valid email address.",
            "invite_email.required" => "The Email field is required",
        );

        $validator = Validator::make($input, $rules, $message);

        if ($validator->passes()) {

//            $insertData = array(                
//                'email' => $input['email'],                
//            );
//
//            ContactUs::create($insertData);

            Mail::send('InviteMail', $input, function ($message) use ($input) {
                $message->to($input['invite_email']);
                $message->subject("We have you registered - here's what to do next");
            });

            return array('result' => "success", 'message' => '<strong>Well done!</strong>&nbsp;Your message has been sent successfully.');
        } else {
            return array('result' => 'validation_error', 'message' => "", "data" => $validator->messages());
        }
    }

}
