@extends('layouts.default')
@section('head')
<title>Login | Ishto</title>
<meta property="og:title" content="Login | Ishto" />
<meta name="description" content="Login if you already have an account on Ishto. Or else click the sign up button.">
<meta property="og:description" content="Login if you already have an account on Ishto. Or else click the sign up button.">
<meta name="robots" content="index, follow, noarchive">
<meta property="og:site_name" content="Ishto" />
<meta property="og:type" content="website" />
<meta property="fb:app_id" content="169563306797382"/>
<meta name="author" content="Ishto Technologies, Fze." />
<meta property="og:url" content="https://www.ishtoapp.com/login" />
<meta property="og:image" content="https://media.arabnet.me/startupdb/uploads/logos/2016/09/04/New_Ishto_Logo_-_Social_And_Marketing.jpg">
<link rel="publisher" href="https://plus.google.com/+Ishtoapp"/>
@endsection
@section('content')
<!-- MAIN CONTENT -->
<div id="content-block">
    <div class="container">    
        <div id="loginbox" class="mainbox col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2">                    
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="panel-title">Log In</div>
                    <div class="forgot_div"><a href="javascript:void(0);" class="forgot_link">Forgot password?</a></div>
                </div>
                <div class="panel-body">                    
                    <form id="loginform" class="form-horizontal" role="form">
                        <div class="form-group margin0">                            
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                <input id="email" type="text" class="form-control" name="email" placeholder="Email..">
                            </div>
                            <span class="error" id="email_error"></span>
                        </div>
                        <div class="form-group margin0">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                                <input id="password" type="password" class="form-control" name="password" placeholder="Password...">
                            </div>
                            <span class="error" id="password_error"></span>
                            <span class="error" id="other_error"></span>
                        </div>
                        <div class="form-group">
                            <!-- Button -->
                            <div class="col-sm-12 controls">
                                <a id="sLoginBtn" data-url="{{route('loginUser')}}" href="javascript:void(0);" class="btn color-11 size-1 hover-11 margin0">Login</a>
                                <span class="social-signup">                                        
                                    <button type="button" class="btn color-2 size-1 hover-6 margin0 btn-fb" href="{{route('fbAuth')}}"><i class="fa fa-facebook"></i>Login via Facebook</button>
                                    <button type="button" class="btn color-2 size-1 hover-6 margin0 btn-google" href="{{route('gAuth')}}"><i class="fa fa-google"></i>Login via Google</button>
                                </span>
                            </div>
                        </div>
                    </form>
                    <form id="forgotform" class="form-horizontal none" role="form">
                        <div class="form-group margin0">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                <input id="email" type="text" class="form-control" name="email" placeholder="Email..">
                            </div>
                            <span class="error" id="email_error"></span>
                        </div>
                        <div class="form-group">
                            <!-- Button -->
                            <div class="col-sm-12 controls">
                                <a id="sForgotBtn" href="javascript:void(0);" data-url="{{route('forgotUser')}}" class="btn color-11 size-1 hover-11 margin0">Submit</a>
                            </div>
                        </div>
                    </form>
                    <div class="form-group">
                        <div class="col-md-12 control">
                            <div style="border-top: 1px solid #888; padding-top:15px; font-size:85%;">
                                Don't have an account! <a href="{{route('signup')}}">Sign Up Here</a>
                            </div>
                        </div>
                    </div>
                </div>                     
            </div>  
        </div>         
    </div>
</div>
<script>
    $(document).ready(function () {
        $(document).off('click', '.forgot_div .forgot_link').on('click', '.forgot_div .forgot_link', function () {
            var ele = $(this);
            ele.html('Back to Login');
            ele.addClass('back_to_login');
            $('#loginform').slideUp();
            $('#forgotform').slideDown();
            ele.removeClass('forgot_link');
        });
        $(document).off('click', '.forgot_div .back_to_login').on('click', '.forgot_div .back_to_login', function () {
            var ele = $(this);
            ele.html('Forgot password?');
            ele.addClass('forgot_link');
            $('#forgotform').slideUp();
            $('#loginform').slideDown();
            ele.removeClass('back_to_login');
        });
    });
</script>
@endsection
