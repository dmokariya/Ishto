<?php

/*
  |--------------------------------------------------------------------------
  | Application Routes
  |--------------------------------------------------------------------------
  |
  | Here is where you can register all of the routes for an application.
  | It's a breeze. Simply tell Laravel the URIs it should respond to
  | and give it the controller to call when that URI is requested.
  |
 */

Route::auth();

Route::get('/', array('as' => 'home', 'uses' => 'HomeController@home'));
Route::get('/test', function(){return 'ddd';});
Route::get('/products/{catOrSubcatId?}/{cat_name?}/{subcat_name?}', array('as' => 'products', 'uses' => 'HomeController@products'));
Route::post('/productDetail/{id?}', array('as' => 'productDetail', 'uses' => 'HomeController@productDetail'));
Route::get('/product/{id?}/{cat_name?}/{subcat_name?}/{name?}', array('as' => 'productDetailView', 'uses' => 'HomeController@productDetailView'));
Route::get('/user/{u_name?}', array('as' => 'userDetail', 'uses' => 'HomeController@userDetail'));
Route::get('/user/{u_name?}/products', array('as' => 'userProducts', 'uses' => 'HomeController@userProducts'));
Route::get('/user/{u_name?}/reviews', array('as' => 'userReviews', 'uses' => 'HomeController@userReviews'));
Route::get('/user/{u_name?}/followers', array('as' => 'userFollowers', 'uses' => 'HomeController@userFollowers'));
Route::get('/user/{u_name?}/following', array('as' => 'userFollowing', 'uses' => 'HomeController@userFollowing'));
Route::post('/getAppModal', array('as' => 'getAppModal', 'uses' => 'HomeController@getAppModal'));
Route::post('/videoModal', array('as' => 'videoModal', 'uses' => 'HomeController@videoModal'));

//show chat page
Route::get('/user/chat/{u_id?}', array('as' => 'showChat', 'uses' => 'HomeController@showChat'));

//terms,privacy,community,blog page routes
Route::get('/community', array('as' => 'community', 'uses' => 'HomeController@community'));
Route::get('/terms', array('as' => 'terms', 'uses' => 'HomeController@terms'));
Route::get('/faq', array('as' => 'faq', 'uses' => 'HomeController@faq'));
Route::get('/privacy', array('as' => 'privacy', 'uses' => 'HomeController@privacy'));

//contact us mail send
Route::post('/contactMail', array('as' => 'contactMail', 'uses' => 'HomeController@contactMail'));

// Forum route
Route::get('discuss',['as' => 'discuss', 'uses' => 'ForumController@index']);
Route::post('discuss',['as' => 'discuss.search', 'uses' => 'ForumController@discussSearch']);

Route::get('discuss/tag/{slug}',['as' => 'discuss.tag', 'uses' => 'ForumController@viewByTag']);
Route::get('discuss/category/{slug}',['as' => 'discuss.category', 'uses' => 'ForumController@viewByCategory']);

Route::get('discuss/{id}',['as' => 'discuss.details', 'uses' => 'ForumController@discussDetails']);

//after login routes
Route::group(['middleware' => 'auth'], function () {

    // Forum route
    Route::get('startdiscussion',['as' => 'startdiscussion', 'uses' => 'ForumController@startDiscussion']);
    Route::post('discussion',['as' => 'discussion.store', 'uses' => 'ForumController@storeDiscussion']);
    Route::get('discuss/edit/{id}',['as' => 'discuss.edit', 'uses' => 'ForumController@discussEdit']);
    Route::post('discuss/update/',['as' => 'discuss.update', 'uses' => 'ForumController@discussUpdate']);
    Route::get('discuss/delete/{id}',['as' => 'discuss.delete', 'uses' => 'ForumController@discussDelete']);

    Route::post('discuss/answer',['as' => 'discuss.answer', 'uses' => 'ForumController@storeAnswer']);
    Route::post('answer/edit',['as' => 'discuss.answer.edit', 'uses' => 'ForumController@AnswerEdit']);
    Route::get('answer/delete/{id}',['as' => 'answer.delete', 'uses' => 'ForumController@AnswerDelete']);

    Route::get('discuss/your/post',['as' => 'discuss.your.post', 'uses' => 'ForumController@yourPost']);
    Route::get('discuss/your/answer',['as' => 'discuss.your.answer', 'uses' => 'ForumController@yourAnswer']);

    Route::post('discuss/comment',['as' => 'discuss.comment', 'uses' => 'ForumController@storeComment']);

    //edit profile
    Route::post('/editProfile/{id?}', array('as' => 'editProfile', 'uses' => 'HomeController@editProfile'));
    Route::post('/editPassword/{id?}', array('as' => 'editPassword', 'uses' => 'HomeController@editPassword'));
    Route::post('/editBusiness/{id?}', array('as' => 'editBusiness', 'uses' => 'HomeController@editBusiness'));
    Route::post('/updateProfile/{id?}', array('as' => 'updateProfile', 'uses' => 'HomeController@updateProfile'));
    Route::post('/updatePassword/{id?}', array('as' => 'updatePassword', 'uses' => 'HomeController@updatePassword'));
    Route::post('/updateBusiness/{id?}', array('as' => 'updateBusiness', 'uses' => 'HomeController@updateBusiness'));

    //add product view
    Route::get('/addProduct', array('as' => 'addProduct', 'uses' => 'HomeController@addProduct'));
    Route::post('/insertProduct', array('as' => 'insertProduct', 'uses' => 'HomeController@insertProduct'));

    //timeline
    Route::get('/timeline', array('as' => 'timeline', 'uses' => 'HomeController@timeline'));

    //add review view
    Route::post('/addReview/{id?}', array('as' => 'addReview', 'uses' => 'HomeController@addReview'));

    //insert review
    Route::post('/insertReview/{id?}', array('as' => 'insertReview', 'uses' => 'HomeController@insertReview'));

    // user profile visit notification
    Route::post('/visitedProfile', array('as' => 'visitedProfile', 'uses' => 'HomeController@visitedProfile'));

    // user product visit notification
    Route::post('/visitedProduct', array('as' => 'visitedProduct', 'uses' => 'HomeController@visitedProduct'));

});

//social login
Route::get('/fbAuth/{auth?}', array('as' => 'fbAuth', 'uses' => 'Auth\AuthController@getLoginFacebook'));
Route::get('/tAuth/{auth?}', array('as' => 'tAuth', 'uses' => 'Auth\AuthController@getLoginTwitter'));
Route::get('/lAuth/{auth?}', array('as' => 'lAuth', 'uses' => 'Auth\AuthController@getLoginLinkedIn'));
Route::get('/gAuth/{auth?}', array('as' => 'gAuth', 'uses' => 'Auth\AuthController@getLoginGoogle'));

//logout
Route::get('/logout', array('as' => 'logout', 'uses' => 'Auth\AuthController@logout'));

Route::group(['middleware' => 'guest'], function () {
    //seprate login,signup page routes
    Route::get('/login', array('as' => 'login', 'uses' => 'HomeController@login'));
    Route::get('/signup', array('as' => 'signup', 'uses' => 'HomeController@signup'));
});


//register user
Route::post('/registerUser', array('as' => 'registerUser', 'uses' => 'Auth\AuthController@registerUser'));
Route::post('/loginUser', array('as' => 'loginUser', 'uses' => 'Auth\AuthController@loginUser'));
Route::post('/forgotUser', array('as' => 'forgotUser', 'uses' => 'Auth\AuthController@forgotUser'));
Route::get('/reset/password/{id?}/{code?}', array('as' => 'resetPasswordView', 'uses' => 'Auth\AuthController@resetPasswordView'));
Route::post('/reset/{id?}/{code?}', array('as' => 'resetPassword', 'uses' => 'Auth\AuthController@resetPassword'));

//verification emai and phone
Route::post('/verfiyEmail', array('as' => 'verifyEmail', 'uses' => 'CommonController@verifyEmail'));
Route::post('/verfiyPhone', array('as' => 'verifyPhone', 'uses' => 'CommonController@verifyPhone'));

//get Application download link
Route::post('/getApp', array('as' => 'getApp', 'uses' => 'HomeController@getApp'));

//select2 routes
Route::post('getCountry', array('as' => 'getCountry', 'uses' => 'DropDownController@getCountry'));
Route::post('getCategory', array('as' => 'getCategory', 'uses' => 'DropDownController@getCategory'));
Route::post('getSubCategory', array('as' => 'getSubCategory', 'uses' => 'DropDownController@getSubCategory'));

//file uploading/deleting routes
Route::post('/uploadFile', array('as' => 'upload', 'uses' => 'CommonController@upload'));
Route::post('/deleteUpload', array('as' => 'deleteUpload', 'uses' => 'CommonController@deleteUpload'));

//follow,unfollow people
Route::post('/followUnfollowPeople/{type?}/{toId?}/{fromId?}', array('as' => 'followUnfollowPeople', 'uses' => 'HomeController@followUnfollowPeople'));

//search
Route::get('/getSearchProducts/{search?}', array('as' => 'getSearchProducts', 'uses' => 'HomeController@getSearchProducts'));
Route::get('/getSearchPeople/{search?}', array('as' => 'getSearchPeople', 'uses' => 'HomeController@getSearchPeople'));
Route::get('/search/{searchType?}/{searchKey?}', array('as' => 'search', 'uses' => 'HomeController@search'));

// generate thumb image of product
Route::get('/productThumb', array('as' => 'productThumb', 'uses' => 'HomeController@productThumb'));
Route::get('/userThumb', array('as' => 'userThumb', 'uses' => 'HomeController@userThumb'));


//how It Works
Route::get('/how-it-works', array('as' => 'howItWorks', 'uses' => 'HomeController@howItWorks'));

//invite via email
Route::post('/inviteViaEmail', array('as' => 'inviteEmail', 'uses' => 'HomeController@inviteEmail'));


//-------------------------
// cronjob routes
//-------------------------

// intro email after 3 days
Route::get('/introEmail', array('as' => 'introEmail', 'uses' => 'HomeController@introEmail'));
// auto increment in popularity
Route::get('/increasePopularity', array('as' => 'increasePopularity', 'uses' => 'HomeController@increasePopularity'));

// AdiInviter Pro Routes.
Route::match(['get', 'post'], 'find-friends', 'AdiInviterController@inpage_model');
Route::match(['get', 'post'], 'find-friends/invite-history', 'AdiInviterController@invite_history');
Route::match(['get', 'post'], 'find-friends/verify', 'AdiInviterController@verify_invitation');