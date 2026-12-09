@extends('layouts.default')
@section('head')
<title>Sign Up | Ishto</title>
<meta property="og:title" content="Sign Up | Ishto" />
<meta name="description" content="Create an account with Ishto to enjoy the community of wholesalers. Seek or offer help on any matter related to import/export.">
<meta property="og:description" content="Create an account with Ishto to enjoy the community of wholesalers. Seek or offer help on any matter related to import/export.">
<meta name="robots" content="index, follow, noarchive">
<meta property="og:site_name" content="Ishto" />
<meta property="og:type" content="website" />
<meta property="fb:app_id" content="169563306797382"/>
<meta name="author" content="Ishto Technologies, Fze." />
<meta property="og:url" content="https://www.ishtoapp.com/signup" />
<meta property="og:image" content="https://media.arabnet.me/startupdb/uploads/logos/2016/09/04/New_Ishto_Logo_-_Social_And_Marketing.jpg">
<link rel="publisher" href="https://plus.google.com/+Ishtoapp"/>
@endsection
@section('content')
<!-- MAIN CONTENT -->
<div id="content-block">
    <div class="container">
        <div id="signupbox" class="mainbox col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="panel-title">Signup - Join Community of importers/exporters.</div>
                    <div class="signin_div"><a id="signinlink" href="{{route('login')}}">Log In</a></div>
                </div>  
                <div class="panel-body">
                    <form id="signupform" class="form-horizontal" role="form">                        
                        <input type="hidden" name="fb_id" value="{{Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->type == 'facebook' ? Session::get('socialSignupUserData')->identifier : ''}}">
                        <input type="hidden" name="t_id" value="{{Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->type == 'twitter' ? Session::get('socialSignupUserData')->identifier : ''}}">
                        <input type="hidden" name="l_id" value="{{Session::has('socialSignupUserData') && Session::get('socialSignupUserData')->type == 'linkedin' ? Session::get('socialSignupUserData')->identifier : ''}}">
                        <div class="form-group">
                            <label for="firstname" class="col-md-3 control-label">First Name</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="firstName" placeholder="First Name">
                                <span class="error" id="firstName_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="lastname" class="col-md-3 control-label">Last Name</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="lastName" placeholder="Last Name">
                                <span class="error" id="lastName_error"></span>
                            </div>
                        </div>
                        <div class="form-group">                                            
                            <label class="col-md-3 control-label">Country</label>
                            <div class="col-md-9">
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
                        <div class="form-group">
                            <label class="col-md-3 control-label">Phone</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <span class="input-group-addon country_pc" id="basic-addon1"></span>
                                    <input class="form-control" autocomplete="off" type="text" id="phone" name="phone" placeholder="Mobile Number" aria-describedby="basic-addon1">    
                                </div>
                                <input type="hidden" name="phone_verified" id="phone_verified">
                                <span class="error" id="phone_error"></span>    
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email" class="col-md-3 control-label">Email</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="email" id="email" placeholder="Email Address">
                                <span class="error" id="email_error"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password" class="col-md-3 control-label">Password</label>
                            <div class="col-md-9">
                                <input type="password" class="form-control" name="password" id="password" placeholder="Password">
                                <span class="error" id="password_error"></span>
                            </div>
                        </div>              
                        
                        
                        <div class="g-recaptcha" data-sitekey="6Lc0gHAUAAAAACOgSqpvBnDCpZEhPdVMD-2ROICW"></div>
                                  
                        <div class="form-group">
                            <!-- Button -->                                        
                            <div class="col-md-offset-3 col-md-9">
                                <button id="sSignupBtn" type="button" data-url="{{route('registerUser')}}" class="btn color-11 size-1 hover-11 margin0">Sign Up</button>
                                <span style="margin-left:8px;">OR</span>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #999; padding-top:20px"  class="form-group">
                            <div class="col-md-12 text-center">
                                <span class="social-signup">                                        
                                    <button type="button" class="btn color-2 size-1 hover-6 margin0 btn-fb" href="{{route('fbAuth')}}"><i class="fa fa-facebook"></i>Sign up via Facebook</button>
                                    <button type="button" class="btn color-2 size-1 hover-6 margin0 btn-google" href="{{route('gAuth')}}"><i class="fa fa-google"></i>sign up via Google</button>
                                </span>
                            </div>
                        </div>
                    </form>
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
<script>
    $(document).ready(function () {

    });
</script>

<script src='https://www.google.com/recaptcha/api.js?hl=en'></script>


@endsection
