@extends('layouts.default')
@section('head')
<title>Ishto - Social Network & Community for Wholesalers.</title>
<meta name="description" content="Ishto is a social network for importers/exporters and wholesalers of food and fashion products. Ishto is a place for wholesalers to ask questions, offer help, build connections and find best business opportunities.">
<meta name="author" content="Ishto Technologies, Fze." />
<meta name="robots" content="index, follow">
<meta name="google-site-verification" content="8qGH_VhOoTejH6ExaTAdgCSQGnxBuB_dn2Df-FhZibs" />
<meta name="p:domain_verify" content="698099e3936b4564843bccc8a5b7cfdf"/>
<meta name="twitter:card" content="Ishto is a social network for wholesalers. Create, share and maintain your free showcase and personal profile - build connections with others in your industry." />
<meta name="twitter:site" content="@ishtoapp" />
<meta name="twitter:creator" content="@ishtoapp" />

<meta property="og:title" content="Ishto - Social network and community of wholesalers." />
<meta property="og:image" content="https://media.arabnet.me/startupdb/uploads/logos/2016/09/04/New_Ishto_Logo_-_Social_And_Marketing.jpg">
<meta property="og:url" content="https://www.ishtoapp.com/" />
<meta property="og:description" content="Ishto is a social network for importers/exporters and wholesalers of food and fashion products. Ishto is a place for wholesalers to ask questions, offer help, build connections and find best business opportunities." />
<meta property="og:site_name" content="Ishto" />
<meta property="og:type" content="website" />
<meta property="fb:app_id" content="169563306797382"/>
<link rel="publisher" href="https://plus.google.com/+Ishtoapp"/>



<!-- start social profiles (https://developers.google.com/structured-data/customize/social-profiles) -->
<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "Organization",
  "name": "Ishto",
  "url": "https://www.ishtoapp.com/",
  "sameAs": [
    "https://www.facebook.com/ishtoapp",
    "https://www.twitter.com/ishtoapp",
    "https://plus.google.com/+Ishtoapp",
    "https://www.instagram.com/ishtoapp/",
    "https://www.linkedin.com/company/ishto",
    "https://www.youtube.com/ishtoapp"
  ]
}
</script>
<!-- end social profiles -->
@stop
@section('content')
<!-- MAIN CONTENT -->
<div id="content-block" class="home_content_block">
    <div class="head-bg">
        <div class="head-bg-content">
            <div class="callbacks_container">
                <ul class="rslides" id="slider3">
                    <li>
                        <img class="img-responsive hidden-xs" alt="hidden background" src="{{asset('assets/img/orangelight.jpg')}}">
                        <img class="img-responsive visible-xs" alt="hidden background"  src="{{asset('assets/img/orangelight.jpg')}}">
                        <div class="banner-info">                            
                            <div class="col-sm-8 col-sm-offset-2 search_form_div">                                
                                <div class="col-xs-12 col-sm-8 col-sm-offset-2 padding0">
                                    <form id="search_form">                            
                                        <div class="input-group">
                                            <input type="text" name="search" id="search" class="form-control search_input" placeholder="Search wholesale products and wholesalers...">
                                            <span class="input-group-btn">
                                                <button class="btn color-3 size-2 hover-6" type="button"><i class="fa fa-search"></i></button>
                                            </span>
                                        </div><!-- /input-group -->
                                    </form>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="row sign-up" id='signup_div'>          
							<h3 class="text-center">Social Network &amp; Community of Wholesalers & Importers/Exporters.</h3>
							</br>
                               	<div class="col-sm-5 join">
                                    <h4>Fill out the details to join Ishto.</h4>
                                    <div class="ul_div">                                        
                                        <span>Create, maintain and share your product showcase and profile.</span>
                                        <span>Chat with people, ask and answer questions related to the industry.</span>
                                    </div>
                                    <h3 class="enjoy_free">It's FREE!</h3>
                                </div>
                                <div class="col-sm-7 text-left">                                    
                                    <div class="large-popup-content">
                                        @if(Session::has("socialSignupUserData"))
                                        <div class="alert alert-info text-center success_social" role="alert">
                                            <i class="fa fa-check-circle fa-2x text-success"></i>
                                            <span><strong>Success..!</strong> Please enter the remaining fields to complete Signup process.</span>
                                        </div>
                                        @endif
                                        <div class="row">                                
                                            <form id="registerForm" autocomplete="off" onsubmit="return false;">
                                                {{ csrf_field() }}
                                                <?php
                                                if (Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->type == 'twitter') {
                                                    $name = explode(' ', Session::get('socialSignupUserData')->firstName);
                                                    $first_name = isset($name[0]) && $name[0] ? $name[0] : '';
                                                    $last_name = isset($name[1]) && $name[1] ? $name[1] : '';
                                                }
                                                ?>
                                                <input type="hidden" name="fb_id" value="{{Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->type == 'facebook' ? Session::get('socialSignupUserData')->identifier : ''}}">
                                                <input type="hidden" name="t_id" value="{{Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->type == 'twitter' ? Session::get('socialSignupUserData')->identifier : ''}}">
                                                <input type="hidden" name="l_id" value="{{Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->type == 'linkedin' ? Session::get('socialSignupUserData')->identifier : ''}}">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>First Name</label>
                                                        <input class="form-control" autocomplete="off" type="text" name="firstName" placeholder="First Name" value="{{Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->type == 'twitter' ? $first_name : (Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->firstName ? Session::get('socialSignupUserData')->firstName : '') }}">
                                                        <span class="error" id="firstName_error"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Last Name</label>
                                                        <input class="form-control" autocomplete="off" type="text" name="lastName" placeholder="Last Name" value="{{Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->type == 'twitter' ? $last_name : (Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->lastName ? Session::get('socialSignupUserData')->lastName : '') }}">
                                                        <span class="error" id="lastName_error"></span>
                                                    </div>
                                                </div>
                                                <div class="clearfix"></div>
                                                <div class="col-md-6">
                                                    <div class="form-group">                                            
                                                        <label>Country</label>
                                                        <select class="form-control" autocomplete="off" id="country" name="country">
                                                            <option value="" disabled selected>Country</option>
                                                            @if(isset($countries) && !empty($countries))
                                                            @foreach($countries as $c)
                                                            <option value="{{$c['ctr_id']}}" data-pc="{{$c['ctr_pid']}}">{{$c['ctr_name']}}</option>
                                                            @endforeach
                                                            @endif                                            
                                                        </select>
                                                        <input type="hidden" name="country_hidden" id="country_hidden">
                                                        <span class="error" id="country_hidden_error"></span>
                                                    </div>
                                                </div>                                                
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Phone</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon country_pc" id="basic-addon1"></span>
                                                            <input class="form-control" autocomplete="off" type="text" id="phone" name="phone" placeholder="Mobile Number" aria-describedby="basic-addon1">    
                                                        </div>
                                                        <input type="hidden" name="phone_verified" id="phone_verified">
                                                        <span class="error" id="phone_error"></span>    
                                                    </div>
                                                </div>         
                                                <div class="clearfix"></div>
                                                <div class="col-md-6">
                                                    <div class="form-group">                                            
                                                        <label>Email</label>
                                                        <input class="form-control" autocomplete="off" type="text" name="email" id="email" placeholder="Email" value="{{Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->email ? Session::get('socialSignupUserData')->email : ''}}">
                                                        <span class="error" id="email_error"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Password</label>
                                                        <input class="form-control" autocomplete="off" type="password" name="password" placeholder="Password">
                                                        <span class="error" id="password_error"></span>
                                                    </div>
                                                </div>
                                                
                                                <div class="clearfix"></div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="g-recaptcha" data-sitekey="6Lc0gHAUAAAAACOgSqpvBnDCpZEhPdVMD-2ROICW"></div>
                                                    </div>
                                                </div>
                                                
                                                
                                                <div class="clearfix"></div>                                    
                                                <div class="col-md-12 for-signin">
                                                    <button type="button" class="be-popup-sign-button" id="signUp" data-url="{{route('registerUser')}}">SIGN UP</button>
                                                    <span style="color: #fff;">&nbsp; OR &nbsp;</span>
                                                    <span class="social-signup">                                        
                                                        <button type="button" class="btn color-2 size-1 hover-6 margin0 btn-fb" href="{{route('fbAuth')}}"><i class="fa fa-facebook"></i>sign up via facebook</button>
                                                        <button type="button" class="btn color-2 size-1 hover-6 margin0 btn-google" href="{{route('gAuth')}}"><i class="fa fa-google"></i>sign up via google</button>
                                                    </span>
                                                </div>
                                                <div class="clearfix"></div>
                                            </form>
                                        </div>
                                    </div>                    
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </li>                                           
                </ul>
            </div>
            <div class="clearfix"></div>            
        </div>
    </div>
    <div class='aboutUsVideo'>
        <div class='container'>
            <h2 class='theme_color'>2 Min Demo - Finding products and chatting!</h2>
            <div class='col-sm-6 col-sm-offset-3 embed-div'>
                <a href="javascript:void(0);" class="play_video">
                    <img class="img-responsive" alt="responsive background"  src="{{asset('assets/img/video_thumbnail.png')}}">
                </a>                
            </div>
            <div class='clearfix'></div>
        </div>
    </div>
    <div class="head-bg discover_people">
        <div class="head-bg-img-remove"></div>
        <div class='container'>
            <div class="head-bg-content">
                <div class="container">
                    <h1 class='theme_color'>Invite your Friends or Yourself</h1>
                    <div class="invite_forms">
                        <div class="col-sm-6 xs-padding0">
                            <div class="col-sm-12 via_main_div">
                                <form id="invite_email_form" onsubmit="return false;">
                                    <div class="form-group">                                        
                                        <h3 class="text-center">Via E-mail</h3>
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="text" name="invite_email" id="invite_email" class="form-control" placeholder="Invite Via E-mail...">
                                        <span class="error" id="invite_email_error"></span>
                                    </div><!-- /input-group -->
                                    <div class="form-group">
                                        <button id="inviteEmailBtn" class="btn color-11 size-2 hover-11" type="button" data-url="{{route('inviteEmail')}}">Send</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-sm-6 xs-padding0">
                            <div class="col-sm-12 via_main_div">
                                <form id="getAppForm" onsubmit="return false;">            
                                    <div class="form-group">
                                        <h3 class="text-center">Via SMS</h3>
                                    </div>                                    
                                    <div class="form-group">
                                        <label>Country</label>
                                        <select class="form-control" id="app_country" autocomplete="off" name="app_country">
                                            <option value="" disabled selected>Country</option>
                                            @if(isset($countries) && !empty($countries))
                                            @foreach($countries as $c)
                                            <option value="{{$c['ctr_pid']}}" data-pc="{{$c['ctr_pid']}}">{{$c['ctr_name']}}</option>
                                            @endforeach
                                            @endif                                            
                                        </select>
                                        <input type="hidden" name="app_country_hidden" id="app_country_hidden">
                                        <span class="error" id="app_country_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <label>Mobile No.</label>
                                        <div class="input-group">
                                            <span class="input-group-addon app_country_pc" id="basic-addon1"></span>
                                            <input type="text" class="form-control" id="exampleInputPassword3" name="mobile_no" placeholder="Mobile no." aria-describedby="basic-addon1">
                                        </div>
                                        <span class="error" id="mobile_no_error"></span>
                                    </div>            
                                    <div class="form-group">
                                        <button type="button" class="btn color-11 size-2 hover-11" id="getAppSubmit" data-url="{{route('getApp')}}">SEND</button>                                        
                                    </div>
                                </form>                                
                            </div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	
	<div class="clearfix"></div>
        <div class="col-xs-12">                
            <div class="card_section">
                <div class="col-xs-12">
                    <script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
                    <!-- Profile Page -->
                    <ins class="adsbygoogle"
                         style="display:block"
                         data-ad-client="ca-pub-4191856576518578"
                         data-ad-slot="9510969923"
                         data-ad-format="auto"></ins>
                    <script>
					(adsbygoogle = window.adsbygoogle || []).push({});
                    </script>
                </div>    
                <div class="clearfix"></div>
            </div>
        </div>
        <div class="clearfix"></div>
	</div>


    <div class="head-bg how-it-works discover_people" id='how-it-works'>
        <div class="head-bg-img-remove"></div>
        <div class="head-bg-content">
            <div class="container">
                <h1 class='theme_color'>How It Works?</h1>
                <div class="timeline">
                    <br>
                    <div class="row timeline-movement">
                        <div class="timeline-badge">
                            <span class="timeline-balloon-date-day">1</span>
                        </div>
                        <div class="col-sm-12  timeline-item">
                            <div class="row">
                                <div class="col-sm-offset-2 col-sm-10 col-xs-offset-2 col-xs-10">
                                    <ul class="timeline-panel-ul">
                                      <h3><i class="fa fa-thumbs-o-up"></i> Signup or register yourself on Ishto</h3>
                                        <span class="causale">Signing up is a very easy process. Fill in the data by clicking signup button and onto the next step.</span>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div><br>
                    <div class="row timeline-movement"><div class="timeline-badge"><span class="timeline-balloon-date-day">2</span></div><div class="col-sm-12  timeline-item"><div class="row"><div class="col-sm-offset-2 col-sm-10 col-xs-offset-2 col-xs-10"><ul class="timeline-panel-ul"><h3><i class="fa fa-book"></i> Create online presence for your products and yourself </h3><span class="causale"> Having an online presence is very important. We offer a way for you to create your profile and online brochure of your products. You get unique link to share these products with your customers. This allows you to become visible on search engines and you might come on top when someone searches for keywords of your products.</span><span class="causale"> Once your profile is created we advise you to maintain and update your details and products from time to time so you get maximum visibility.</span></ul></div></div></div></div><br>
                    <div class="row timeline-movement"><div class="timeline-badge"><span class="timeline-balloon-date-day">3</span></div><div class="col-sm-12  timeline-item"><div class="row"><div class="col-sm-offset-2 col-sm-10 col-xs-offset-2 col-xs-10"><ul class="timeline-panel-ul"><h3><i class="fa fa-search"></i> Search products and people of your interest</h3><span class="causale"> We strognly believe that building a relationship with others is very important. We have made searching for people and products very easy so that you can connect with them and share thoughts about market and industry. Search for any of the products of your interest and find out who added them and what other products they deal with. This gives you more ideas on what kind of products you also be dealing with. </span></ul></div></div></div></div><br>
                    <div class="row timeline-movement"><div class="timeline-badge"><span class="timeline-balloon-date-day">4</span></div><div class="col-sm-12 timeline-item"><div class="row"><div class="col-sm-offset-2 col-sm-10 col-xs-offset-2 col-xs-10"><ul class="timeline-panel-ul"><h3><i class="fa fa-link"></i> Follow and Engage with community</h3><span class="causale"> Once you find right people, feel free to follow them, chat with them, ask them open questions. They will be happy to answer any question you may have. By following them you will be able to see what kind of products they are coming up with and who are they associating with.</span></ul></div></div></div></div><br>
                    <div class="row timeline-movement"><div class="timeline-badge"><span class="timeline-balloon-date-day">5</span></div><div class="col-sm-12 timeline-item"><div class="row"><div class="col-sm-offset-2 col-sm-10 col-xs-offset-2 col-xs-10"><ul class="timeline-panel-ul"><h3><i class="fa fa-bullhorn"></i> Share your products with your customers</h3><span class="causale"> For sellers, once you have posted your products, you will be able to see a link in URL that can be shared with your social media contacts or other means to connect with your existing customers in a beautiful and eye-catching manner. This brings more exposure to your products and you do not have to send images everytime someone asks for a product - instead you can share the link with them. </span><span class="causale">!</span></ul></div></div></div></div><br>
                    <div class="row timeline-movement"><div class="timeline-badge"><span class="timeline-balloon-date-day">6</span></div><div class="col-sm-12  timeline-item"><div class="row"><div class="col-sm-offset-2 col-sm-10 col-xs-offset-2 col-xs-10"><ul class="timeline-panel-ul"><h3><i class="fa fa-envelope"></i> Chat with online users</h3><span class="causale"> We at Ishto value this feature very much. Being able to instantly chat with someone is important to wholesalers and we understand it. Chat with people who are online or chat with someone who has products of your interest right on the platform. You do not need to leave the platform or switch to anything. You can make Ishto a one place destination for all your import/export and business related needs.</span></ul></div></div></div></div></div>
            </div>
        </div>
    </div>  

    <div class="head-bg discover_people">
        <div class="head-bg-img-remove"></div>
        <div class='container'>            
            <div class="head-bg-content">
                <h1 class='theme_color'>Wholesalers on Ishto</h1>
                @if(isset($users) && count($users))
                <div id="discover_people" class="owl-carousel">
                    @foreach($users as $u)                    
                    <div class="item">
                        <div class="col-sm-12">
                            <div class="card">
                                <canvas class="header-bg" width="250" height="70" id="header-blur"></canvas>
                                <div class="avatar">
                                    <?php
                                    // main image url
                                    if ($u['u_image'] && file_exists('upload/user_thumb/thumb_' . $u['u_image'])) {
                                        $main_thumb_url = 'upload/user_thumb/thumb_' . $u['u_image'];
                                        $main_original_url = 'upload/user_img/' . $u['u_image'];
                                    } else {
                                        $main_thumb_url = 'assets/img/main_thumb_default.jpg';
                                        $main_original_url = 'assets/img/main_thumb_default.jpg';
                                    }
                                    ?>                                    
                                    <img src="{{asset($main_thumb_url)}}" alt="profile" />
                                    <img class="src-image" alt="hidden background"  src="{{ asset('assets/img/buyer_seller.jpg') }}"/>
                                </div>
                                <div class="content">
                                    <h3><a href="{{route("userDetail",array($u['u_name']))}}">{{str_limit(ucwords($u['user']),15,'...')}}</a></h3>
                                    <h6><i class="fa fa-globe"></i> {{$u['countryName']}}</h6>
                                    @if(Auth::check() && Auth::user()->u_id && $u['u_id'] != Auth::user()->u_id)
                                    <?php
                                    $from_id = \App\Follower::where('frm_uid', Auth::user()->u_id)->where('to_uid', $u['u_id'])->exists();
                                    ?>
                                    @if($from_id)
                                    <a class="btn color-12 size-2 hover-12 follow_btn" data-type='unfollow' data-url="{{route('followUnfollowPeople')}}" data-from-id='{{Auth::user()->u_id}}' data-to-id='{{$u['u_id']}}'><i class="fa fa-user"></i>Unfollow</a>
                                    @else
                                    <a class="btn color-11 size-2 hover-11 follow_btn" data-type='follow' data-url="{{route('followUnfollowPeople')}}" data-from-id='{{Auth::user()->u_id}}' data-to-id='{{$u['u_id']}}'><i class="fa fa-user"></i>Follow</a>
                                    @endif
                                    @elseif(!Auth::check())
                                    <a class="btn color-11 size-2 hover-11 follow_btn"><i class="fa fa-user"></i>Follow</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>                
                    @endforeach                    
                </div>
                @else
                <div class="col-sm-12 theme_color text-center">No People found.</div>
                @endif                
            </div>
        </div>
    </div>    
 <div class="products_showcase">
        <div class="container">
            <div class="title text-center">
                <h1 class='theme_color'>Wholesale Products on Ishto</h1>
            </div>
            @if(isset($products) && count($products))
            <div id="products_showcase" class="owl-carousel">
                @foreach($products as $p)
                <?php
                if ($p['img1'] && file_exists('upload/itm_thumb/thumb_list_' . $p['img1'])) {
                    $product_thumb_url = 'upload/itm_thumb/thumb_list_' . $p['img1'];
                } else {
                    $product_thumb_url = 'assets/img/product_thumb_list_default.jpg';
                }
                ?>
                <div class="item">
                    <div class="custom-column-5">
                        <div class="be-post">
                            <a href="{{route('productDetailView',array($p['i_id'],slugify($p['category']),slugify($p['subcategory']),slugify($p['i_name'])))}}" class="product_detail"
                               data-product-id="{{$p['i_id']}}">
                                <div class="product-image">
                                    <div class="dummy"></div>
                                    <div class="img-container">
                                        <div class="centerer"></div>
                                        <img src="{{asset($product_thumb_url)}}" alt="product_image">
                                    </div>
                                </div>
                            </a>
                            <a href="{{route('productDetailView',array($p['i_id'],slugify($p['category']),slugify($p['subcategory']),slugify($p['i_name'])))}}" class="be-post-title product_detail" data-product-id="{{$p['i_id']}}">{{ ucwords($p['i_name']) }}</a>
                            <span class="pull-right">
                                Popularity:<br />
                                <a href="javascript:void(0)" class="be-post-tag"><i class="fa fa-line-chart"></i> {{ $p['popularity'] }}</a>
                            </span>
                            <span>
                                Country:<br />
                                <a href="javascript:void(0)" class="be-post-tag"><i class="fa fa-globe"></i> {{ucwords($p['countryName'])}}</a>
                            </span>
                            <div class="author-post">
                                <?php
                                // main image url
                                if ($p['u_image'] && file_exists('upload/user_thumb/thumb_' . $p['u_image'])) {
                                    $main_thumb_url = 'upload/user_thumb/thumb_' . $p['u_image'];
                                    $main_original_url = 'upload/user_img/' . $p['u_image'];
                                } else {
                                    $main_thumb_url = 'assets/img/main_thumb_default.jpg';
                                    $main_original_url = 'assets/img/main_thumb_default.jpg';
                                }
                                ?>
                                <img src="{{asset($main_thumb_url)}}" alt="user profile" class="ava-author img-thumbnail">
                                <span>by <a href="{{route("userDetail",array($p['u_name']))}}">{{ucwords($p['user'])}}</a></span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="col-sm-12 text-center theme_color">No Products Found</div>
            <div class="clearfix"></div>
            @endif
            <div class="col-sm-12 text-center">
                <a class="btn-view-product btn color-1 size-2 hover-2 afterLogin" href="{{route('products')}}"><i class="fa fa-cubes"></i>View All Products</a>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="inAssociationDiv">
        <div class="container">
            <h2> Friends with </h2>
            <div id="inAssociationSlider" class="owl-carousel">
                <div class="item">
                    <div class="col-sm-12">                    
                        <div class="inAssociation-image">
                            <div class="dummy"></div>
                            <div class="img-container">
                                <div class="centerer"></div>                                
                                <img src="{{asset('assets/img/wamda-logo.png')}}" alt="In association with">
                            </div>
                        </div>
                    </div>
                </div>                
                <div class="item">
                    <div class="col-sm-12">                        
                        <div class="inAssociation-image">
                            <div class="dummy"></div>
                            <div class="img-container">
                                <div class="centerer"></div>                                
                                <img src="{{asset('assets/img/qut-logo.png')}}" alt="In association with">
                            </div>
                        </div>
                    </div>
                </div>                
                <div class="item">
                    <div class="col-sm-12">              
                        <div class="inAssociation-image">
                            <div class="dummy"></div>
                            <div class="img-container">
                                <div class="centerer"></div>
                                <img src="{{asset('assets/img/bEQhTVyx.jpeg')}}" alt="In association with">
                            </div>
                        </div>
                    </div>
                </div>                
                <div class="item">
                    <div class="col-sm-12">
                        <div class="inAssociation-image">
                            <div class="dummy"></div>
                            <div class="img-container">
                                <div class="centerer"></div>                                
                                <img src="{{asset('assets/img/dsoa-logo.png')}}" alt="In association with">
                            </div>
                        </div>
                    </div>
                </div>                
                <div class="item">
                    <div class="col-sm-12">       
                        <div class="inAssociation-image">
                            <div class="dummy"></div>
                            <div class="img-container">
                                <div class="centerer"></div>                                
                                <img src="{{asset('assets/img/edx.png')}}" alt="In association with">
                            </div>
                        </div>
                    </div>
                </div>                
                <div class="item">
                    <div class="col-sm-12">    
                        <div class="inAssociation-image">
                            <div class="dummy"></div>
                            <div class="img-container">
                                <div class="centerer"></div>                                
                                <img src="{{asset('assets/img/logo_uni-mannheim.png')}}" alt="In association with">
                            </div>
                        </div>
                    </div>
                </div>                
                <div class="item">
                    <div class="col-sm-12">    
                        <div class="inAssociation-image">
                            <div class="dummy"></div>
                            <div class="img-container">
                                <div class="centerer"></div>                                
                                <img src="{{asset('assets/img/MIT-seal-wallpaper-2.png')}}" alt="In association with">
                            </div>
                        </div>
                    </div>
                </div>                
                <div class="item">
                    <div class="col-sm-12">    
                        <div class="inAssociation-image">
                            <div class="dummy"></div>
                            <div class="img-container">
                                <div class="centerer"></div>                                
                                <img src="{{asset('assets/img/S93gruGZkcFS1ApsYgemsg-LOGO_OPEN_FILE-01.png')}}" alt="In association with">
                            </div>
                        </div>
                    </div>
                </div>                
                <div class="item">
                    <div class="col-sm-12">    
                        <div class="inAssociation-image">
                            <div class="dummy"></div>
                            <div class="img-container">
                                <div class="centerer"></div>                                
                                <img src="{{asset('assets/img/unnamed.jpg')}}" alt="In association with">
                            </div>
                        </div>
                    </div>
                </div>                
                <div class="item">
                    <div class="col-sm-12">    
                        <div class="inAssociation-image">
                            <div class="dummy"></div>
                            <div class="img-container">
                                <div class="centerer"></div>                                
                                <img src="{{asset('assets/img/zawya-logo-en-social.png')}}" alt="In association with">
                            </div>
                        </div>
                    </div>
                </div>                
            </div>
        </div>
    </div>
</div>
<script>
    isSocialRegister = '{{ Session::has("socialSignupUserData") ? true : false }}';
    $(document).ready(function () {
        if (isSocialRegister) {
            $(".large-popup.register").slideDown();
        }
        $("#slider3").responsiveSlides({
            auto: true,
            nav: ($(window).width() < 400) ? false : true,
            speed: 2000,
            pause: true,
            namespace: "callbacks",
            pager: false
        });
        $("#inAssociationSlider").owlCarousel({
            navigation: false, // Show next and prev buttons
            slideSpeed: 300,
            autoPlay: true,
            pagination: true,
            navigationText: ["<i class='fa fa-angle-left fa-2x'></i>", "<i class='fa fa-angle-right fa-2x'></i>"],
            paginationSpeed: 400,
            itemsCustom: [
                [0, 1],
                [450, 2],
                [600, 2],
                [700, 2],
                [1000, 4],
                [1200, 4],
                [1400, 4],
                [1600, 4]
            ],
        });
        $("#products_showcase,#discover_people").owlCarousel({
            navigation: true, // Show next and prev buttons
            slideSpeed: 300,
            pagination: false,
            navigationText: ["<i class='fa fa-angle-left fa-2x'></i>", "<i class='fa fa-angle-right fa-2x'></i>"],
            paginationSpeed: 400,
            itemsCustom: [
                [0, 1],
                [450, 2],
                [600, 2],
                [700, 2],
                [1000, 4],
                [1200, 4],
                [1400, 4],
                [1600, 4]
            ],
        });
        $(document).off('click', '.play_video').on('click', '.play_video', function () {
            var ele = $(this);
            generate_modal({
                element: ele,
                role: 'form',
                index: 1,
                header: 'Demo and Questions from Users!',
                view_path: '{{ route("videoModal") }}',
            });
        });

    });
</script>


<script src='https://www.google.com/recaptcha/api.js?hl=en'></script>

@endsection