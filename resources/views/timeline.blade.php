@extends('layouts.default')
@section('head')
<title>Timeline - news and updates from other wholesalers | Ishto</title>
<meta property="og:title" content="Timeline - news and updates from other wholesalers | Ishto" />
<meta name="description" content="Updates, news and actions of your followings on timeline. This makes the process of doing business transparent and much more fun.">
<meta property="og:description" content="Updates, news and actions of your followings on timeline. This makes the process of doing business transparent and much more fun." />
<meta name="author" content="Ishto Technologies, Fze." />
<meta name="robots" content="index, follow, noarchive">
<meta property="og:image" content="http://lorempixel.com/1200/600/business/">
<meta property="og:url" content="https://www.ishtoapp.com/" />
<meta property="og:site_name" content="Ishto" />
<meta property="og:type" content="website" />
<meta property="fb:app_id" content="169563306797382"/>
@stop
@section('content')
<!-- MAIN CONTENT -->
<div id="content-block">
    <div class="timeline_overview">        
        <div class="container">
            <div class="col-sm-12">                
                <ol class="breadcrumb mainbc">
                    <li><a href="{{route('home')}}">Home</a></li>
                    <li class="active">Timeline</li>
                </ol>
            </div>
            <div class="clearfix"></div>
            <?php
            // main image url
            if ($user['u_image'] && file_exists('upload/user_thumb/thumb_' . $user['u_image'])) {
                $main_thumb_url = 'upload/user_thumb/thumb_' . $user['u_image'];
                $main_original_url = 'upload/user_img/' . $user['u_image'];
            } else {
                $main_thumb_url = 'assets/img/main_thumb_default.jpg';
                $main_original_url = 'assets/img/main_thumb_default.jpg';
            }
            // cover image url
            if ($user['cover_img'] && file_exists('upload/cover_img/' . $user['cover_img'])) {
                $cover_thumb_url = 'upload/cover_img/' . $user['cover_img'];
                $cover_original_url = 'upload/cover_img/' . $user['cover_img'];
            } else {
                $cover_thumb_url = 'assets/img/banner_default.jpg';
                $cover_original_url = 'assets/img/banner_default.jpg';
            }
            ?>
            <div class="col-md-3 left-feild">
                <div class="be-user-block">
                    <div class="be-user-detail">
                        <a href="{{asset($main_original_url)}}" data-lightbox="thumb_image" class="be-ava-user">
                            <img align="left" class="bg_thumb"
                                 style="background-image: url('{{ asset($main_thumb_url) }}')"
                                 src="{{ asset('assets/img/main_thumb_transparent.png') }}"
                                 alt="User Picture">
                        </a>                            
                        <p class="be-use-name">{{ucwords($user['u_firstnm'].' '.$user['u_lastnm'])}}</p>
                        @if($user['u_city'] || $user['userCountry'])
                        <p><i class='fa fa-globe'></i> {{ucwords($user['u_city'].($user['u_city'] && $user['userCountry'] ? ', ' : '').$user['userCountry'])}}</p>
                        @endif
                    </div>
                    <div class="be-user-activity-block">
                        <div class="row">
                            @if(Auth::check())
                            @if(Auth::user()->u_id != $user['user_id'])
                            <div class="col-lg-12 text-center form-group">
                                @if($user['follow'])
                                <a class="btn color-12 size-2 hover-12 follow_btn margin0"
                                   data-type='unfollow' data-url="{{route('followUnfollowPeople')}}"
                                   data-from-id='{{Auth::user()->u_id}}'
                                   data-to-id='{{$user['user_id']}}'><i class="fa fa-user"></i>Unfollow</a>
                                @else
                                <a class="btn color-10 size-2 hover-2 follow_btn margin0" data-type='follow'
                                   data-url="{{route('followUnfollowPeople')}}"
                                   data-from-id='{{Auth::user()->u_id}}'
                                   data-to-id='{{$user['user_id']}}'><i class="fa fa-user"></i>Follow</a>
                                @endif
                            </div>
                            <div class="clearfix"></div>
                            @endif
                            @elseif(!Auth::check())
                            <div class="col-lg-12 text-center form-group">
                                <a class="btn color-10 size-2 hover-2 follow_btn margin0"><i class="fa fa-user"></i>Follow</a>
                            </div>
                            <div class="clearfix"></div>
                            @endif
                            @if(Auth::check())
                            @if(Auth::user()->u_id != $user['user_id'])
                            <div class="col-lg-12 text-center">                                        
                                <a class="btn color-11 size-2 hover-11 margin0" id="btnchatwith" data-userid="{{$user['user_id']}}"><i class="fa fa-envelope"></i>Message</a>
                            </div>
                            <div class="clearfix"></div>
                            @endif
                            @endif
                            @if(Auth::check() && Auth::user()->u_id == $user['user_id'])                            
                            <div class="col-lg-12 text-center">                                        
                                <a href="{{route('startdiscussion')}}" class="btn color-10 size-3 hover-2 margin0"><i class="fa fa-question"></i>Ask Question</a>
                                <a href="{{route('addProduct')}}" class="btn color-11 size-3 hover-11 margin0"><i class="fa fa-plus"></i>Add Product</a>
                            </div>
                            <div class="clearfix"></div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="be-user-block hidden-xs">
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
            </div>
            <div class="col-sm-9">                
                <div class="qa-message-list" id="wallmessages"></div>
            </div>
            <div class="clearfix"></div>
            <div class="col-xs-12 visible-xs">                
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
    </div>
</div>
<script>
    var loadable = true;
    var page = 1;
    $(document).ready(function () {

        $(window).scroll(function () {
            if ($("#wallmessages").find(".loader_large").length) {
                return false;
            } else {
                if (loadable) {
                    // if (($(this).scrollTop() + $(this).innerHeight()) >= $(this)[0].scrollHeight) {
                    if ($(window).scrollTop() >= ($(window).height() - $(window).height()) * 0.7) {
                        page++;
                        showData(page);
                    }
                }
            }
        });

        showData(page);
    });

    function showData(page)
    {
        page = typeof page !== 'undefined' ? page : 1;

        $.ajax({
            url: "{{ route('timeline') }}",
            cache: false,
            dataType: 'json',
            type: "get",
            data: {page: page},
            beforeSend: function () {

                if (page == 1) {
                    $("#wallmessages").html('<div class="loader_large"><center><i class="fa fa-circle-o-notch fa-spin fa-4x theme_color"></i></center></div>');
                } else {
                    $("#wallmessages").append('<div class="loader_large"><center><i class="fa fa-circle-o-notch fa-spin fa-4x theme_color"></i></center></div>');
                }

            },
            success: function (result) {
                //---this will make empty the 'div' and it will fill it with requested data--------

                if (result.result == "success") {

                    $("#wallmessages .loader_large").remove();
                    if (result.data == "0") {
                        loadable = false;
                        if (page == 1) {
                            $("#wallmessages").html("<div class='text-center'>That's all folks!</div>");
                        }
                    } else {
                        $("#wallmessages").append(result.data);
                    }

                } else {
                    loadable = false;
                    $("#wallmessages").html('<div class="alert alert-danger text-center">Oops ! Something went wrong. Please refresh the page.</div>');
                }
            }
        });

    }

</script>
@endsection
