<!-- THE HEADER -->
<header class="{{Route::is('home') && !Auth::check() ? 'home_header' : '' }}">
    <div class="container-fluid custom-container">
        <div class="row no_row row-header">
            <div class="brand-be">
                <a href="{{route('home')}}"><img src="{{asset('assets/img/logo.png')}}" alt="logo" class="be_logo"></a>                
                <div class="search hidden-xs {{Route::is('home') && !Auth::check() ? 'home_search' : '' }} {{Auth::check() ? 'login_search' : '' }}">
                    <div class="input-group">
                        <input class="form-control search_input" autocomplete="off" type="text" name="search" id="search" placeholder="Search Products and People">
                        <span class="input-group-addon" id="basic-addon1"><i class="fa fa-search"></i></span>
                    </div>
                </div>
            </div>
            <div class="header-menu-block {{!Auth::check() ? 'beforeLogin' : '' }}">
                <button class="cmn-toggle-switch cmn-toggle-switch__htx"><span></span></button>
                <ul class="header-menu" id="one">                    
                    <li class='visible-xs'>
                        <div class="search">
                            <div class="input-group">
                                <input class="form-control search_input" autocomplete="off" type="text" name="search" id="search" placeholder="Products and People Search...">
                                <span class="input-group-addon" id="basic-addon1"><i class="fa fa-search"></i></span>
                            </div>
                        </div>
                    </li>                    
                    @if(Auth::check())
                    <li class="{{Route::is('timeline') ? 'active-header' : ''}}"><a href="{{route('timeline')}}">Timeline</a></li>
                    @endif
                    <li class="{{Route::is('home') ? 'active-header' : ''}}"><a href="{{route('home')}}">{{!Auth::check() ? 'Home' : 'Discover'}}</a></li>                    
                    <li class="{{ (Route::is('products') || Route::is('productDetailView')) ? 'active-header' : ''}}"><a href="{{route('products')}}">Products</a></li>
                    <!--                    @if(Auth::check())
                                        <li><a href="javascript:void(0);" class="exhibition_convo">Exhibition</a></li>
                                        <li><a href="/cometchat/cometchat_popout.php" class="" target="_blank">Chat</a></li>
                                        @endif-->
                    <li class="{{Route::is('discuss') ? 'active-header' : ''}}"><a href="{{route('discuss')}}">Q&A</a></li>
                    <li class="{{Route::is('faq') ? 'active-header' : ''}}"><a href="{{route('faq')}}">FAQ</a></li>
                    <!--                    @if(!Auth::check())
                                        <li><a href="#contact" class="scroll_to_href">Contact</a></li>
                                        @endif-->
                    @if(Auth::check())
                    <li class='visible-xs btn-add-product'><a href="{{route('addProduct')}}"><i class='fa fa-plus'></i>ADD PRODUCT</a></li>
                    @endif
                </ul>
            </div>
            <div class="login-header-block {{Auth::check() ? 'afterLogin' : ''}}">
                <div class="login_block">
                    @if(!Auth::check())
                    <a href="{{route('signup')}}" class="visible-xs btn color-1 size-2 hover-2"><i class="fa fa-user-plus"></i> Sign up</a>
                    <a class="visible-xs btn color-3 size-2 hover-6" href="{{route('login')}}"><i class="fa fa-user"></i>Log in</a>
                    <form class="form-inline inline-login-form hidden-xs" id="loginForm" autocomplete="off" onsubmit="return false;">
                        <div class="form-group">
                            <label class="sr-only" for="exampleInputEmail3">Email address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email" autocomplete="off">
                            <span class="error_span error" id="email_error"></span>
                            <span class="error_span error" id="other_error"></span>
                        </div>
                        <div class="form-group">
                            <label class="sr-only" for="exampleInputPassword3">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" autocomplete="off">
                            <span class="error error_span" id="password_error"></span>
                            <span class="forgot_span" id="forgot_span">Forgot Password?</span>
                        </div>                                                
                        <a class="btn color-3 size-2 hover-6 margin0" href="javascript:void(0);" id="signIn" data-url="{{route('loginUser')}}"><i class="fa fa-user"></i>Log in</a>
                    </form>
                    <form class="form-inline inline-forgot-form hidden-xs hidden" id="forgotForm" autocomplete="off" onsubmit="return false;">
                        <div class="form-group">
                            <label class="sr-only" for="exampleInputEmail3">Email address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email" autocomplete="off">
                            <span class="error error_span" id="email_error"></span>
                            <span class="forgot_span back_to_login" id="back_to_login">Back to Login</span>
                        </div>                        
                        <a class="btn color-3 size-2 hover-6 margin0" id="forgotSubmit" data-url="{{route('forgotUser')}}" href="javascript:void(0);"><i class="fa fa-reply"></i>Submit</a>
                    </form>
                    <a class="hidden-xs btn color-1 size-2 hover-2 margin0" href="{{ route('signup') }}">
                        <i class="fa fa-user-plus"></i> Sign Up
                    </a>
                    @else
                    <div class="be-drop-down login-user-down">
                        <?php
                        // main image url
                        if (Auth::user()->u_image && file_exists('upload/user_thumb/thumb_' . Auth::user()->u_image)) {
                            $main_thumb_url = 'upload/user_thumb/thumb_' . Auth::user()->u_image;
                            $main_original_url = 'upload/user_img/' . Auth::user()->u_image;
                        } else {
                            $main_thumb_url = 'assets/img/main_thumb_default.jpg';
                            $main_original_url = 'assets/img/main_thumb_default.jpg';
                        }
                        ?>
                        <img class="login-user img-thumbnail" width="40" height="40"
                             src="{{asset($main_thumb_url)}}" alt="">
                        <span class="be-dropdown-content visible-xs-inline"> &nbsp;<span>{{str_limit(Auth::user()->u_firstnm,4,'...')}}</span></span>
                        <span class="be-dropdown-content hidden-xs"> &nbsp;<span>{{str_limit(Auth::user()->u_firstnm.' '.Auth::user()->u_lastnm,24,'...')}}</span></span>
                        <ul class="drop-down-list">
                            <li><a href="javascript:void(0);" class="edit_password"
                                   data-url="{{ route("editPassword") }}"
                                   data-user-id="{{Auth::user()->u_id}}">Change Password</a></li>
                            <li><a href="{{route("userDetail",array(Auth::user()->u_name))}}">View Profile</a></li>
                            <li><a href="{{route('logout')}}">Logout</a></li>
                        </ul>
                    </div>
                    <a class="hidden-xs btn-add-product afterLogin btn color-1 size-2 hover-2 margin0" href="{{ route('addProduct') }}">
                        <i class="fa fa-plus"></i> Add Product
                    </a>                    
                    @endif
                </div>
            </div>
        </div>
    </div>
</header>
<script>
    $(document).ready(function () {
        /*
         TOP SEARCH BAAR
         */
        var products = new Bloodhound({
            datumTokenizer: function (d) {
                return Bloodhound.tokenizers.whitespace(d.value);
            },
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            remote: {
                url: '{{route("getSearchProducts")}}' + '/QUERY', // get_store_url is intialized in master.blade.php
                wildcard: 'QUERY'
            }
        });
        // Initialize the Bloodhound suggestion engine
        products.initialize();

        var people = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.obj.whitespace('category'),
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            remote: {
                url: '{{route("getSearchPeople")}}' + '/QUERY', // get_category_url is intialized in master.blade.php
                wildcard: 'QUERY'
            }
        });
        var peopleListDesign = '<div class="col-xs-12 padding0">' +
                '<div class="col-xs-3 padding0">' +
                '<div class="word-image-search">' +
                '<div class="dummy"></div>' +
                '<div class="img-container">' +
                '<div class="centerer"></div>' +
                '<img class="img-responsive" src="@{{user_image_url}}" alt="" />' +
                '</div>' +
                '</div>' +
                '</div>' +
                '<div class="col-xs-9" style="padding-left:0;">' +
                '@{{user_name}}' +
                '</div>' +
                '<div class="clearfix"></div>' +
                '</div>' +
                '<div class="clearfix"></div>';
        var productListDesign = '<div class="col-xs-12 padding0">' +
                '<div class="col-xs-3 padding0">' +
                '<div class="word-image-search">' +
                '<div class="dummy"></div>' +
                '<div class="img-container">' +
                '<div class="centerer"></div>' +
                '<img class="img-responsive" src="@{{product_image_url}}" alt="" />' +
                '</div>' +
                '</div>' +
                '</div>' +
                '<div class="col-xs-9" style="padding-left:0;">' +
                '@{{product_name}}' +
                '</div>' +
                '<div class="clearfix"></div>' +
                '</div>' +
                '<div class="clearfix"></div>';
        // top searechbar
        $('.search_input').typeahead({
            highlight: true
        },
                {
                    name: 'products',
                    display: 'products',
                    source: products.ttAdapter(),
                    templates: {
                        header: '<h4 class="search-header search-store">Products</h4>',
                        suggestion: Handlebars.compile(productListDesign)
                    },
                    limit: 5
                },
                {
                    name: 'people',
                    display: 'people',
                    source: people,
                    templates: {
                        header: '<h4 class="search-header search-categories">People</h4>',
                        suggestion: Handlebars.compile(peopleListDesign)
                    },
                    limit: 5
                });
        // on select search result
        jQuery('.search_input').on('typeahead:selected', function (e, datum) {
            console.log(datum);
            if (datum.user_detail_url && datum.user_detail_url != 'undefined' && datum.type == 'people') {
                window.location.href = datum.user_detail_url;
            } else if (datum.product_detail_url && datum.product_detail_url != 'undefined' && datum.type == 'product') {
                generate_modal({
                    element: $(this),
                    role: 'form',
                    index: 1,
                    header: 'Product Detail',
                    callback: function () {
                    },
                    innercallback: function () {
                    },
                    view_path: datum.product_detail_url,
                });
            } else if (datum.type == 'search') {
                if (datum.user_detail_url && datum.user_detail_url != 'undefined') {
                    window.location.href = datum.user_detail_url;
                } else if (datum.product_detail_url && datum.product_detail_url != 'undefined') {
                    window.location.href = datum.product_detail_url;
                }
            }
        });
    });
</script>