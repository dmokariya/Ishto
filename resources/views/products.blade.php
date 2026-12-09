@extends('layouts.default')
@section('head')
<title>Wholesale Products Showcase | Ishto</title>
<meta property="og:title" content="Wholesale Products Showcase | Ishto" />
<meta name="description" content="Wholesale products from all the industries for import/export or wholesale buying from traders across the world. Join Ishto and start chatting to find minimum order and current price..">
<meta property="og:description" content="Wholesale products from all the industries for import/export or wholesale buying from traders across the world. Join Ishto and start chatting to find minimum order and current price.">
<meta name="robots" content="index, follow, noarchive">
<meta property="og:site_name" content="Ishto" />
<meta property="og:type" content="website" />
<meta property="fb:app_id" content="169563306797382"/>
<meta property="og:url" content="https://www.ishtoapp.com/products" />
<link rel="publisher" href="https://plus.google.com/+Ishtoapp"/>
@stop
@section('content')
<!-- MAIN CONTENT -->
<div id="content-block" class="products">
    <div class="container be-detail-container">
        <div class="row">
            <div class="col-xs-12 mainbcdiv">
                <ol class="breadcrumb mainbc">
                    <li><a href="{{route('home')}}">Home</a></li>
                    <li class="active">Products</li>
                </ol>
            </div>
            <div class="col-xs-12 col-md-3 left-feild padding0 productCategoriesSidefield">
                <div class="product_categories left-feild">
                    <div class="be-vidget" id="scrollspy">
                        <h3 class="letf-menu-article">
                            Choose Category
                        </h3>
                        <div class="creative_filds_block menu-list nav-side-menu" id='category_div'>
                            <ul class="ul nav menu-content" id="menu-content">
                                @if(isset($categories) && count($categories))
                                <!-- <span class="badge">{{$productCount}}</span> -->
                                <li class="main-menu {{!isset($category_id) && !isset($subcategory_id) ? 'active' : ''}} all"><a href="{{route('products').(Request::get('country') ? '?country='.Request::get('country') : '')}}" data-cat-name="All Categories">All Categories </a></li>
                                @foreach($categories as $key => $c)
                                <li class="main-menu {{isset($category_id) && $category_id == $c['id'] ? 'active' : ''}} main_category_li">
                                    <a data-toggle="collapse" data-parent="#menu-content" data-target="#s{{$c['id']}}" data-cat-id="{{$c['id']}}" data-cat-name="{{ucwords($c['text'])}}" href="{{route('products',[$c['id'],slugify($c['text'])]).(Request::get('country') ? '?country='.Request::get('country') : '')}}">
                                        <span class="catName">{{ucwords($c['text'])}}</span>
                                        <!-- <span class="badge">{{$c['count_products']}}</span> -->
                                        <div class="clearfix"></div>
                                    </a>
                                    @if(count($c['sub_category']))
                                    <ul class="sub-menu collapse {{isset($category_id) && $category_id == $c['id'] ? 'in' : ''}}" id="s{{$c['id']}}">
                                        @foreach($c['sub_category'] as $sc)
                                        <li class="{{isset($subcategory_id) && $subcat_name && $subcategory_id == $sc['i_id'] ? 'active' : ''}}">
                                            <!-- ({{$sc['count_products']}}) -->
                                            <a href="{{route('products',[$sc['i_id'],slugify($c['text']),slugify($sc['i_subctname'])]).(Request::get('country') ? '?country='.Request::get('country') : '')}}" data-cat-id="{{$sc['i_catid']}}" data-subcat-id="{{$sc['i_id']}}" data-subcat-name="{{ucwords($sc['i_subctname'])}}">{{ucwords($sc['i_subctname'])}}</a>
                                        </li>
                                        @endforeach
                                    </ul>
                                    @endif
                                </li>
                                @endforeach
                                @else
                                <li class="main-menu all"><a href="javascript:void(0);" style="pointer-events: none;">No categories found.</a></li>
                                @endif
                            </ul>
                        </div>                    
                    </div>
                </div>
                @if(Auth::check())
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
                @endif
            </div>
            <div class="col-xs-12 col-md-9 _editor-content_">
                <div class="affix-block" id="basic-information">
                    <div class="be-large-post">
                        <div class="info-block style-2">
                            <div class="be-large-post-align col-sm-8 padding0">
                                <h3 class="info-block-label category_title">All Categories</h3>
                            </div>
                            <div class="be-large-post-align col-sm-3 pull-right padding0">
                                <input type="hidden" name="country" id="country" style="width:100%;border: 1px solid #ccc;border-radius: 0px;">
                            </div>
                            <div class="clearfix"></div>
                        </div>                        
                        <div class="be-large-post-align" id='productsList'>
                            <div class="row _post-container_">
                                @if(isset($products) && count($products))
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
                                        <a href="{{route('productDetailView',array($p['i_id'],slugify($p['category']),slugify($p['subcategory']),slugify($p['i_name'])))}}" class="product_detail" data-product-id="{{$p['i_id']}}">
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
                                            <a href="javascript:void(0)" class="be-post-tag"><i class="fa fa-globe"></i> {{ucwords($p['ctr_name'])}}</a>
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
                                            <img src="{{asset($main_thumb_url)}}" alt="" class="ava-author img-thumbnail">
                                            <span>by <a href="{{route("userDetail",array($p['u_name']))}}">{{ucwords($p['user'])}}</a></span>
                                        </div>
                                    </div>
                                </div>
                                @if( ($key != 0 && is_int(($key+1)/3)))
                                <div class="clearfix"></div>
                                @endif
                                @endforeach
                                @else
                                <div class="text-center" style="margin-bottom: 15px;">No Products Found.</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-sm-12 text-center">
                            <div id='links' class='text-center'>{{$products->appends(['country' => Request::get('country')])->render()}}</div>
                        </div>
                        <div class='clearfix'></div>
                    </div>
                </div>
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
    isSocialRegister = '{{ Session::has("socialSignupUserData") ? true : false }}';
    $(document).ready(function () {
        if (isSocialRegister) {
            $(".large-popup.register").slideDown();
        }

        var lastResults = [];

        if ($('.sub-menu li.active').length) {
            $('.category_title').html($('.sub-menu li.active a').html());
            $('title').html($('.sub-menu li.active a').html() + ' | ' + $('.main_category_li.active a span').html() + ' | Ishto');
            $('meta[name="keywords"]').attr('content', $('.sub-menu li.active a').html() + ',' + $('.main_category_li.active a span').html());
            $('meta[name="description"]').attr('content', $('.sub-menu li.active a').html() + ',' + $('.main_category_li.active a span').html());
        } else if ($('.main_category_li.active').length) {
            $('.category_title').html($('.main_category_li.active a span').html());
            $('title').html($('.main_category_li.active a span').html() + ' | Ishto');
            $('meta[name="keywords"]').attr('content', $('.main_category_li.active a span').html());
            $('meta[name="description"]').attr('content', $('.main_category_li.active a span').html());
        }

        $('#country').select2({
            placeholder: "Select Country...",
            ajax: {
                url: "{{ route('getCountry') }}",
                dataType: "json",
                type: "POST",
                quietMillis: 500,
                data: function (term, page) {
                    return {
                        json: JSON.stringify(lastResults),
                        str: term,
                        pageLimit: 100,
                        page: page
                    };
                },
                results: function (data, page) {
                    var more = (page * 100) < data.total;
                    lastResults = data.results;
                    return {results: data.results, more: more};
                }
            },
            allowClear: true,
        }).one('select2-focus', select2Focus).on("select2-blur", function () {
            $(this).one('select2-focus', select2Focus);
        }).on('change', function () {
            if ($(this).select2('data')) {
                current_url = '{{route("products")}}';
                window.location.href = current_url + '?country=' + $(this).select2('data').id + '&page=1';
            }
        }).on('select2-removed', function () {
            window.location.href = '{{route("products")}}';
        });

<?php if (Request::get('country') && isset($country_name) && $country_name) { ?>
            $('#country').select2('data', {id: '{{Request::get("country")}}', text: '{{$country_name}}'});
<?php } ?>

    });

</script>
@endsection