<!DOCTYPE html>
<html lang="en">
    <head>
        <link rel="manifest" href="{{asset('manifest.json')}}">
        <!-- THE HEAD -->
        @yield('head')
        @include('layouts.head')
        @yield('adiinviter_head')
        <!-- END THE HEAD -->
    </head>
    <body>
        <div id="fb-root"></div>
        <!-- Facebook API Start
        <script>(function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = "//connect.facebook.net/en_US/sdk.js#xfbml=1&version=v2.9&appId=169563306797382";
        fjs.parentNode.insertBefore(js, fjs);
        }(document, 'script', 'facebook-jssdk'));</script>
        <!-- Facebook API Finish-->
        <!-- success message -->
        <div class="success_mesage_fixed_top hidden"></div>
        <div class="error_mesage_fixed_top hidden"></div>
        <!-- THE LOADER -->
        <div class="be-loader">
            <div class="spinner">
                <div class="spinner-container container1">
                    <div class="circle1"></div>
                    <div class="circle2"></div>
                    <div class="circle3"></div>
                    <div class="circle4"></div>
                </div>
                <div class="spinner-container container2">
                    <div class="circle1"></div>
                    <div class="circle2"></div>
                    <div class="circle3"></div>
                    <div class="circle4"></div>
                </div>
                <div class="spinner-container container3">
                    <div class="circle1"></div>
                    <div class="circle2"></div>
                    <div class="circle3"></div>
                    <div class="circle4"></div>
                </div>
            </div>
        </div>
        <!-- END THE LOADER -->
        <!-- THE HEADER -->
        @include('layouts.header')
        <!-- END THE HEADER -->
        <div id='wrapAll'>
            @yield('content')
        </div>
        <!-- THE FOOTER -->
        @include('layouts.footer')
        <!-- END THE FOOTER -->
        <div class="be-fixed-filter"></div>
        <div class="large-popup login">
            <div class="large-popup-fixed"></div>
            <div class="container large-popup-container">
                <div class="row">
                    <div class="col-md-8 col-md-push-2 col-lg-6 col-lg-push-3 large-popup-content">
                        <div class="row" id="login_popup">
                            <div class="alert alert-info text-center success_social add_product" role="alert">
                                <i class="fa fa-info-circle fa-2x text-info"></i>
                                <span class="text-info"><strong>OOPS..!</strong> Please login to add product.</span>
                            </div>
                            <div class="col-md-12">
                                <i class="fa fa-times close-button"></i>
                                <h5 class="large-popup-title">Log in</h5>
                            </div>
                            <form class="popup-input-search" id="loginForm" autocomplete="off" onsubmit="return false;">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input class="input-signtype" type="email" name="email" placeholder="Your email" autocomplete="off">
                                        <span class="error" id="email_error"></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input class="input-signtype" type="password" name="password" placeholder="Password" autocomplete="off">
                                        <span class="error" id="password_error"></span>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-xs-12 for-signin">
                                    <span class="error" id="other_error"></span><br/>
                                    <button type="button" class="be-popup-sign-button" id="signIn" data-url="{{route('loginUser')}}">LOG IN</button>
                                    <a href="javascript:void(0);" id="forgot_link">Forgot password?</a>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-xs-12 social-login">
                                    <div class="col-md-6">
                                        <button type="button" class="btn color-2 size-1 hover-6" href="{{route('fbAuth')}}"><i class="fa fa-facebook"></i>Log in via facebook</button>
                                    </div>
                                    <div class="col-md-6">
                                        <button type="button" class="btn color-2 size-1 hover-6" href="{{route('gAuth')}}"><i class="fa fa-google"></i>Log in via google</button>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="col-md-6">
                                        <button type="button" class="btn color-2 size-1 hover-6" href="{{route('tAuth')}}"><i class="fa fa-twitter"></i>Log in via twitter</button>
                                    </div>
                                    <div class="col-md-6">
                                        <button type="button" class="btn color-2 size-1 hover-6" href="{{route('lAuth')}}"><i class="fa fa-linkedin"></i>Log in via linkedin</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="row none" id="forgot_popup">
                            <div class="col-md-12">
                                <i class="fa fa-times close-button"></i>
                                <h5 class="large-popup-title">Forgot Password</h5>
                            </div>
                            <form class="popup-input-search" id="forgotForm" autocomplete="off" onsubmit="return false;">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input class="input-signtype" type="email" name="email" placeholder="Your email" autocomplete="off">
                                        <span class="error" id="email_error"></span>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-xs-12 for-signin">
                                    <button type="button" class="be-popup-sign-button" id="forgotSubmit" data-url="{{route('forgotUser')}}">SUBMIT</button>
                                    <a href="javascript:void(0);" id="back_login_link">Back To Login</a>
                                </div>
                                <div class="clearfix"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="large-popup register">
            <div class="large-popup-fixed"></div>
            <div class="container large-popup-container">
                <div class="row">
                    <div class="col-md-10 col-md-push-1 col-lg-8 col-lg-push-2 large-popup-content">
                        @if(Session::has("socialSignupUserData"))
                        <div class="alert alert-info text-center success_social" role="alert">
                            <i class="fa fa-check-circle fa-2x text-success"></i>
                            <span><strong>Success..!</strong> Please enter the remaining fields to complete SignUp.</span>
                        </div>
                        @endif
                        <div class="row">
                            <div class="col-md-12">
                                <i class="fa fa-times close-button"></i>
                                <h5 class="large-popup-title">Register</h5>
                            </div>
                            <form class="popup-input-search" id="registerForm" autocomplete="off" onsubmit="return false;">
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
                                        <input class="input-signtype" autocomplete="off" type="text" name="firstName" placeholder="First Name" value="{{Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->type == 'twitter' ? $first_name : (Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->firstName ? Session::get('socialSignupUserData')->firstName : '') }}">
                                        <span class="error" id="firstName_error"></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input class="input-signtype" autocomplete="off" type="text" name="lastName" placeholder="Last Name" value="{{Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->type == 'twitter' ? $last_name : (Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->lastName ? Session::get('socialSignupUserData')->lastName : '') }}">
                                        <span class="error" id="lastName_error"></span>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="be-custom-select-block">
                                            <select class="be-custom-select" autocomplete="off" id="country" name="country">
                                                <option value="" disabled selected>Country</option>
                                                @if(isset($countries) && !empty($countries))
                                                @foreach($countries as $c)
                                                <option value="{{$c['ctr_id']}}" data-pc="{{$c['ctr_pid']}}">{{$c['ctr_name']}}</option>
                                                @endforeach
                                                @endif
                                            </select>
                                            <input type="hidden" name="country_hidden" id="country_hidden">
                                        </div>
                                        <span class="error" id="country_hidden_error"></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon country_pc" id="basic-addon1"></span>
                                            <input class="input-signtype" autocomplete="off" type="text" id="phone" name="phone" placeholder="Mobile Number" aria-describedby="basic-addon1">
<!--                                            <span class="input-group-addon verify" id="basic-addon1"><a href="javascript:void(0)" data-type="phone" data-url="{{route('verifyPhone')}}">Verify</a></span>-->
                                        </div>
                                        <input type="hidden" name="phone_verified" id="phone_verified">
                                        <span class="error" id="phone_error"></span>
<!--                                        <span class="error" id="phone_verified_error"></span>
                                        <a href="javascript:void(0)" id="change_phone" class="none change" data-type="phone" data-url="{{route('verifyPhone')}}">Change</a>
                                        <div class='otp_div'>
                                            <p><span>We have sent a 6 digit verification code to this number</span></p>
                                            <span>Don't get SMS? </span><a href='javascript:void(0)' id='resend_otp' data-type="phone" data-url="{{route('verifyPhone')}}" class="resend">Resend Code</a><br/>
                                            <label class='control-label'><span>OTP</span></label>
                                            <input class='input-signtype' autocomplete="off" type='text' name='otp' id='otp' maxlength="6" placeholder="Enter 6 digit OTP..">
                                            <span class='error' id='otp_error'></span><br/>
                                            <button type="button" class="btn color-1 size-2 hover-2" id="otp_submit" style="margin: 10px 0 0;">Submit</button>
                                        </div>                                        -->
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <!--                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <input class="input-signtype" autocomplete="off" type="text" name="uname" placeholder="Username" value="{{Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->firstName ? str_replace(' ','_',Session::get('socialSignupUserData')->firstName).(Session::get('socialSignupUserData')->lastName ? '_'.Session::get('socialSignupUserData')->lastName : '') : ''}}">
                                                                        <span class="error" id="uname_error"></span>
                                                                    </div>
                                                                </div>-->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <!--                                        <div class="input-group">                                                                                        -->
                                        <input class="input-signtype" autocomplete="off" type="text" name="email" id="email" placeholder="Email" value="{{Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->email ? Session::get('socialSignupUserData')->email : ''}}">
<!--                                            <span class="input-group-addon verify" id="basic-addon1"><a href="javascript:void(0)" data-type="email" data-url="{{route('verifyEmail')}}">Verify</a></span>-->
                                        <!--                                        </div>-->
                                        <!--                                        <input type="hidden" name="email_verified" id="email_verified">-->
                                        <span class="error" id="email_error"></span>
<!--                                        <span class="error" id="email_verified_error"></span>-->
                                        <!--                                        <a href="javascript:void(0)" id="change_email" class="none change" data-type="email" data-url="{{route('verifyEmail')}}">Change</a>
                                                                                <div class='otp_div'>
                                                                                    <p><span>We have sent a 6 digit verification code to this email address</span></p>
                                                                                    <span>Don't get E-Mail? </span><a href='javascript:void(0)' id='resend_code' data-type="email" data-url="{{route('verifyEmail')}}" class="resend">Resend Code</a><br/>
                                                                                    <label class='control-label'><span>CODE</span></label>
                                                                                    <input class='input-signtype' autocomplete="off" type='text' name='ev_code' id='ev_code' maxlength="6" placeholder="Enter 6 digit CODE..">
                                                                                    <span class='error' id='ev_code_error'></span><br/>
                                                                                    <button type="button" class="btn color-1 size-2 hover-2" id="ev_code_submit" style="margin: 10px 0 0;">Submit</button>
                                                                                </div>-->
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input class="input-signtype" autocomplete="off" type="password" name="password" placeholder="Password">
                                        <span class="error" id="password_error"></span>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <!--                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <input class="input-signtype" autocomplete="off" type="password" name="password_confirmation" placeholder="Repeat Password">
                                                                    </div>
                                                                </div>
                                                                <div class="clearfix"></div>-->
                                <div class="col-md-6 for-signin">
                                    <button type="button" class="be-popup-sign-button" id="signUp" data-url="{{route('registerUser')}}">SIGN UP</button>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-xs-12 social-signup">
                                    <button type="button" class="btn color-2 size-1 hover-6 margin0" href="{{route('fbAuth')}}"><i class="fa fa-facebook"></i>sign up via facebook</button>
                                    <button type="button" class="btn color-2 size-1 hover-6 margin0" href="{{route('gAuth')}}"><i class="fa fa-google"></i>sign up via google</button>
                                    <button type="button" class="btn color-2 size-1 hover-6 margin0" href="{{route('tAuth')}}"><i class="fa fa-twitter"></i>sign up via twitter</button>
                                    <button type="button" class="btn color-2 size-1 hover-6 margin0" href="{{route('lAuth')}}"><i class="fa fa-linkedin"></i>sign up via linkedin</button>
                                </div>
                                <div class="clearfix"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
        <script>
            var isSuccessNotification = '{{ Session::has("notificationSuccess") ? true : false }}';
            var successNotification = '{{ Session::has("notificationSuccess") ? Session::get("notificationSuccess") : "" }}';
            var isErrorNotification = '{{ Session::has("notificationError") ? true : false }}';
            var errorNotification = '{{ Session::has("notificationError") ? Session::get("notificationError") : "" }}';
            //chat
            var uniq_id = '{{ Session::get("uniq_id") }}';
            localStorage.setItem('chat_token', uniq_id);

            $(document).ready(function () {
                // footer management
                var w = $(window).height();
                var footerHeight = 149;
                var res = w - footerHeight;
                $("#wrapAll").css("min-height", res + "px");
                $(window).resize(function () {
                    w = $(window).height();
                    res = w - footerHeight;
                    $("#wrapAll").css("min-height", res + "px");
                });
                if (isSuccessNotification) {
                    $('.success_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-check"></i> &nbsp;' + successNotification).slideDown();
                    $('.success_mesage_fixed_top').slideUp(5000);
                } else if (isErrorNotification) {
                    $('.error_mesage_fixed_top').removeClass('hidden').html(errorNotification).slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }

                $(document).off('click', '.product_detail').on('click', '.product_detail', function (e) {
                    e.preventDefault();
                    var productId = $(this).data('product-id');
                    if (productId) {
                        generate_modal({
                            element: $(this),
                            role: 'form',
                            index: 1,
                            header: 'Product Detail',
                            callback: function () {
                            },
                            innercallback: function () {
                                //initiate the plugin and pass the id of the div containing gallery images
                                var $easyzoom = $('.product_detail_div .easyzoom').easyZoom();

                                // Setup thumbnails example
                                var api1 = $easyzoom.filter('.easyzoom--with-thumbnails').data('easyZoom');

                                $('.product_detail_div .thumbnails').on('click', 'a', function (e) {
                                    var $this = $(this);

                                    $this.parents().eq(4).find('.item').each(function () {
                                        $(this).removeClass('active');
                                    });

                                    $this.parent().addClass('active');

                                    e.preventDefault();

                                    // Use EasyZoom's `swap` method
                                    api1.swap($this.data('standard'), $this.attr('href'));
                                });

                                $(".product_detail_div .thumbnails").owlCarousel({
                                    navigation: true, // Show next and prev buttons
                                    slideSpeed: 300,
                                    pagination: false,
                                    navigationText: ["<i class='fa fa-angle-left fa-2x'></i>", "<i class='fa fa-angle-right fa-2x'></i>"],
                                    paginationSpeed: 400,
                                    itemsCustom: [
                                        [0, 2],
                                        [450, 2],
                                        [600, 2],
                                        [700, 2],
                                        [1000, 3],
                                        [1200, 3],
                                        [1400, 3],
                                        [1600, 3]
                                    ],
                                });
                            },
                            view_path: '{{ route("productDetail") }}' + '/' + productId,
                        });
                    }
                });
                
                $(document).off('click', '.exhibition_convo').on('click', '.exhibition_convo', function () {
                    var ele = $(this);
                    generate_modal({
                        element: ele,
                        role: 'form',
                        index: 2,
                        header: 'Get App',
                        callback: function () {
                            if (ele.data('body-modal')) {
                                $('body').addClass('modal-open');
                            }
                        },
                        innercallback: function () {
                        },
                        view_path: '{{ route("getAppModal") }}',
                    });
                });
                
                if (window.location.hash != '') {
                    var features = window.location.hash == '#feature' ? '#features' : '';
                    var about = window.location.hash == '#about_us' ? '#about' : '';
                    var contact = window.location.hash == '#contact_us' ? '#contact' : '';
                    if (features || about || contact) {
                        $('.header-menu li').removeClass('active-header');
                        (features ? $('.header-menu li.feature_menu').addClass('active-header') : (about ? $('.header-menu li.about_menu').addClass('active-header') : $('.header-menu li.contact_menu').addClass('active-header')));
                        $('html, body').animate({
                            scrollTop: $(features ? features : (about ? about : contact)).offset().top - 100
                        }, 1000);
                    }
                }
                
                $(".scroll_to_href").click(function (e) {
                    @if(Route::is('home'))
                        e.preventDefault();
                    @endif
                    var id = $(this).attr('href');
                    $('html, body').animate({
                        scrollTop: $(id).offset().top - 100
                    }, 1000);
                    //$('.header-menu li').removeClass('active-header');
                    //$(this).parent().addClass('active-header');
                });
            });
            
            function select2Focus() {
                var select2 = $(this).data('select2');
                setTimeout(function () {
                    if (!select2.opened()) {
                        select2.open();
                    }
                }, 0);
            }    
            
            if ('serviceWorker' in navigator) {
                console.log("Will the service worker register?");
                navigator.serviceWorker.register('{{asset("service-worker.js")}}')
                  .then(function(reg){
                    console.log("Yes, it did.");
                 }).catch(function(err) {
                    console.log("No it didn't. This happened:", err);
                });
             }
        </script>
    </body>
</html>
