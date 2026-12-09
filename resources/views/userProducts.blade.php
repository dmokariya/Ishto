@extends('layouts.default')
@section('head')
<title>Product Showcase by {{ucwords($user['u_firstnm'].' '.$user['u_lastnm'].' from '.$user['u_city'].', '.$user['userCountry'])}} | Chat to shop | Ishto</title>
<meta property="og:title" content="Product Showcase by {{ucwords($user['u_firstnm'].' '.$user['u_lastnm'].' from '.$user['u_city'].', '.$user['userCountry'])}} | Chat to shop | Ishto" />
<meta name="description" content="Showcase and virtual shop of {{ucwords($user['u_firstnm'].' '.$user['u_lastnm'].' from '.$user['u_city'].', '.$user['userCountry'])}}. Select the products and chat with me to find the latest stock and pricing.">
<meta property="og:description" content="Showcase and virtual shop of {{ucwords($user['u_firstnm'].' '.$user['u_lastnm'].' from '.$user['u_city'].', '.$user['userCountry'])}}. Select the products and chat with me to find the latest stock and pricing.">
<meta name="robots" content="index, follow, noarchive">
<meta property="og:site_name" content="Ishto" />
<meta property="og:type" content="website" />
<meta property="fb:app_id" content="169563306797382"/>
<link rel="publisher" href="https://plus.google.com/+Ishtoapp"/>
@stop
@section('content')
<!-- MAIN CONTENT -->
<div id="content-block">
    <div class="container be-detail-container userProfile">
        <ol class="breadcrumb">
            <li><a href="{{route('userDetail',[$user['u_name']])}}">{{ucwords($user['u_firstnm'].' '.$user['u_lastnm'])}}</a></li>
            <li class="active">Products</li>
        </ol>
        <div class="row">            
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
                            <div class="col-lg-12 text-center form-group">
                                @if(Auth::check())
                                @if(Auth::user()->u_id != $user['user_id'])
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
                                @endif
                                @elseif(!Auth::check())
                                <a class="btn color-10 size-2 hover-2 follow_btn margin0"><i class="fa fa-user"></i>Follow</a>
                                @endif
                            </div>
                            <div class="clearfix"></div>
                            @if(Auth::check())
                            @if(Auth::user()->u_id != $user['user_id'])
                            <div class="col-lg-12 text-center">                                        
                                <a class="btn color-11 size-2 hover-11 margin0" id="btnchatwith" data-userid="{{$user['user_id']}}"><i class="fa fa-envelope"></i>Message</a>
                            </div>
                            <div class="clearfix"></div>
                            @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-9 users_tab_section">                
                <div class="card_section">
                    <h2>Products</h2>
                    <div class="row">
                        @if(isset($products) && !empty($products) && count($products))
                        @foreach($products as $key => $p)
                        <?php
                        if ($p['img1'] && file_exists('upload/itm_thumb/thumb_list_' . $p['img1'])) {
                            $product_thumb_url = 'upload/itm_thumb/thumb_list_' . $p['img1'];
                        } else {
                            $product_thumb_url = 'assets/img/product_thumb_list_default.jpg';
                        }
                        ?>
                        <div class="col-sm-4">
                            <div class="be-post">
                                <a href="{{route('productDetailView',array($p['i_id'],slugify($p['category']),slugify($p['subcategory']),slugify($p['i_name'])))}}" class="product_detail"
                                   data-product-id="{{$p['i_id']}}">
                                    <div class="product-image">
                                        <div class="dummy"></div>
                                        <div class="img-container">
                                            <div class="centerer"></div>
                                            <img src="{{asset($product_thumb_url)}}"
                                                 alt="product_image">
                                        </div>
                                    </div>
                                </a>
                                <a href="{{route('productDetailView',array($p['i_id'],slugify($p['category']),slugify($p['subcategory']),slugify($p['i_name'])))}}" class="be-post-title product_detail"
                                   data-product-id="{{$p['i_id']}}">{{ ucwords($p['i_name']) }}</a>
                                <span class="pull-right">
                                    Popularity:<br />
                                    <a href="javascript:void(0)" class="be-post-tag"><i class="fa fa-line-chart"></i> {{ $p['popularity'] }}</a>
                                </span>
                                <span>
                                    Country:<br />
                                    <a href="javascript:void(0)" class="be-post-tag"><i class="fa fa-globe"></i> {{ucwords($p['countryName'])}}</a>
                                </span>
                            </div>
                        </div>
                        @if( ($key != 0 && is_int(($key+1)/3)))
                        <div class="clearfix"></div>
                        @endif
                        @endforeach
                        @else
                        <div class="text-center">No Products Found.</div>
                        @endif   
                    </div>
                    <div class="col-sm-12 text-center">
                        <div id='links' class='text-center'>{{$products->render()}}</div>
                    </div>
                    <div class='clearfix'></div>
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
        $("#btnchatwith").click(function () {
            jqcc.cometchat.chatWith($(this).data('userid'));
        });
    });
</script>
@endsection
