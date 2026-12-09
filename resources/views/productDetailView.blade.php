<?php
if ($productDetail['img1'] && file_exists('upload/itm_thumb/thumb_detail_' . $productDetail['img1'])) {
    $product_detail_main_url = 'upload/itm_image/' . $productDetail['img1'];
    $product_detail_thumb_url = 'upload/itm_thumb/thumb_detail_' . $productDetail['img1'];
} else {
    $product_detail_main_url = 'assets/img/product_thumb_default.jpg';
    $product_detail_thumb_url = 'assets/img/product_thumb_detail_default.jpg';
}
?>
@extends('layouts.default')
@section('head')
<title>{{ucwords($productDetail['i_name'])}}, {{ucwords($productDetail['subcategory'])}}, {{ucwords($productDetail['category'])}} - Wholesale Products on Ishto</title>
<meta property="og:title" content="{{ucwords($productDetail['i_name'])}}, {{ucwords($productDetail['subcategory'])}}, {{ucwords($productDetail['category'])}} - Wholesale Products on Ishto" />
<meta name="description" content="{{ucfirst(trim($productDetail['i_desc']))}}, Send me a message on Ishto to inquire about latest stock and pricing.">
<meta property="og:description" content="{{ucfirst(trim($productDetail['i_desc']))}}, Send me a message on Ishto to inquire about latest stock and pricing.">
<meta property="og:image" content="{{asset($product_detail_main_url)}}">
<meta name="robots" content="index, follow, noarchive">
<meta name="author" content="Ishto Technologies, Fze." />
<meta property="og:type" content="website" />
<meta property="fb:app_id" content="169563306797382"/>
<meta property="og:site_name" content="Ishto" />
<link rel="publisher" href="https://plus.google.com/+Ishtoapp"/>
@stop
@section('content')
<div class="col-sm-12 product_detail_div product_detail_div_view">
    <div class="container">
        <ol class="breadcrumb mainbc">
            <li><a href="#">Showcase</a></li>
            <li><a href="{{route('products',[$productDetail['i_catid'],slugify($productDetail['category'])])}}">{{ucwords($productDetail['category'])}}</a></li>
            <li><a href="{{route('products',[$productDetail['i_subct'],slugify($productDetail['category']),slugify($productDetail['subcategory'])])}}">{{ucwords($productDetail['subcategory'])}}</a></li>
            <li class="active">{{ucwords($productDetail['i_name'])}}</li>
        </ol>
        <div class="detailDiv">
            <div class="col-sm-6 text-center padding0">

                <div class="easyzoom easyzoom--overlay easyzoom--with-thumbnails">                
                    <a href="{{asset($product_detail_main_url)}}">
                        <img class="img-responsive img-thumbnail" src="{{asset($product_detail_thumb_url)}}" alt="" />
                    </a>
                </div>

                <div class="thumbnails">
                    <?php
                    if ($productDetail['img1'] && file_exists('upload/itm_thumb/thumb_detail_' . $productDetail['img1'])) {
                        for ($i = 1; $i <= 8; $i++) {
                            if (!$productDetail['img' . $i]) {
                                break;
                            }
                            if ($productDetail['img' . $i] && file_exists('upload/itm_thumb/thumb_detail_' . $productDetail['img' . $i])) {
                                $product_detail_main_url = 'upload/itm_image/' . $productDetail['img' . $i];
                                $product_detail_thumb_url = 'upload/itm_thumb/thumb_detail_' . $productDetail['img' . $i];
                                $product_detail_carousel_thumb_url = 'upload/itm_thumb/thumb_detail_carousel_' . $productDetail['img' . $i];
                            } else {
                                $product_detail_main_url = 'assets/img/product_thumb_default.jpg';
                                $product_detail_thumb_url = 'assets/img/product_thumb_detail_default.jpg';
                                $product_detail_carousel_thumb_url = 'assets/img/product_thumb_detail_carousel_default.jpg';
                            }
                            ?>                    
                            <div class="item {{$i == 1 ? 'active' : ''}}">
                                <a href="{{asset($product_detail_main_url)}}" data-standard="{{asset($product_detail_thumb_url)}}">
                                    <div class="product-detail-carousel-image">
                                        <div class="dummy"></div>
                                        <div class="img-container">
                                            <div class="centerer"></div>                                    
                                            <img class="img-responsive img-thumbnail" src="{{asset($product_detail_carousel_thumb_url)}}" alt="" />
                                        </div>
                                    </div>
                                </a>                
                            </div>
                            <?php
                        }
                    } else {
                        $product_detail_main_url = 'assets/img/product_thumb_default.jpg';
                        $product_detail_thumb_url = 'assets/img/product_thumb_detail_default.jpg';
                        $product_detail_carousel_thumb_url = 'assets/img/product_thumb_detail_carousel_default.jpg';
                        ?>
                        <div class="item active">
                            <a href="{{asset($product_detail_thumb_url)}}" data-standard="{{asset($product_detail_main_url)}}">
                                <div class="product-detail-carousel-image">
                                    <div class="dummy"></div>
                                    <div class="img-container">
                                        <div class="centerer"></div>
                                        <img class="img-responsive img-thumbnail" src="{{asset($product_detail_carousel_thumb_url)}}" alt="" />
                                    </div>
                                </div>
                            </a>                
                        </div>
                    <?php } ?>
                </div>        
            </div>
            <div class="col-sm-6 description">
                <h2>{{ucwords($productDetail['i_name'])}}</h2>
                <a href="{{route('products',[$productDetail['i_catid'],slugify($productDetail['category'])])}}" class="small text-muted"><i class="fa fa-square-o"></i> {{ucwords($productDetail['category'])}}</a>
                <a href="{{route('products',[$productDetail['i_subct'],slugify($productDetail['category']),slugify($productDetail['subcategory'])])}}" class="small text-muted"><i class="fa fa-clone"></i> {{ucwords($productDetail['subcategory'])}}</a>
                <a href="javascript:void(0)" class="small text-muted theme_color cursor-text"><i class="fa fa-line-chart"></i> Popularity <b>{{ $productDetail['popularity'] }}</b></a>
                <p>{{ucfirst($productDetail['i_desc'])}}</p>
                <legend>Product By</legend>
                <div class="col-sm-12">            
                    <div class="be-comment">
                        <div class="be-img-comment">
                            <a href="{{route("userDetail",array($productDetail['u_name'])) }}">
                                <?php
                                // main image url
                                if ($productDetail['userImage'] && file_exists('upload/user_thumb/thumb_' . $productDetail['userImage'])) {
                                    $main_thumb_url = 'upload/user_thumb/thumb_' . $productDetail['userImage'];
                                    $main_original_url = 'upload/user_img/' . $productDetail['userImage'];
                                } else {
                                    $main_thumb_url = 'assets/img/main_thumb_default.jpg';
                                    $main_original_url = 'assets/img/main_thumb_default.jpg';
                                }
                                ?>
                                <img src="{{asset($main_thumb_url)}}" alt="" class="be-ava-comment img-thumbnail">
                            </a>
                        </div>
                        <div class="be-comment-content">
                            <span class="be-comment-name">
                                <a href="{{route("userDetail",array($productDetail['u_name']))}}">{{$productDetail['productBy']}}</a>
                            </span>                    
                            <ul class="list-inline">
                                <li><span class="text-muted"><i class="fa fa-globe"></i></span> {{$productDetail['userCountry']}}</li>
                                <li><span class="text-muted"><i class="fa fa-users"></i> Followers</span> <b>{{$productDetail['userDetail']['count_followers']}}</b></li>
                                <li><span class="text-muted"><i class="fa fa-users"></i> Following</span> <b>{{$productDetail['userDetail']['count_following']}}</b></li>
                            </ul>
                            @if(Auth::check() && Auth::user()->u_id && $productDetail['userDetail']['u_id'] != Auth::user()->u_id)
                            <?php
                            $from_id = \App\Follower::where('frm_uid', Auth::user()->u_id)->where('to_uid', $productDetail['userDetail']['u_id'])->exists();
                            ?>
                            @if($from_id)
                            <a class="btn color-12 size-2 hover-12 follow_btn margin0" data-type='unfollow' data-url="{{route('followUnfollowPeople')}}" data-from-id='{{Auth::user()->u_id}}' data-to-id='{{$productDetail['userDetail']['u_id']}}'><i class="fa fa-user"></i>Unfollow</a>
                            @else
                            <a class="btn color-1 size-2 hover-2 follow_btn margin0" data-type='follow' data-url="{{route('followUnfollowPeople')}}" data-from-id='{{Auth::user()->u_id}}' data-to-id='{{$productDetail['userDetail']['u_id']}}'><i class="fa fa-user"></i>Follow</a>
                            @endif
                            @elseif(!Auth::check())
                            <a class="btn color-1 size-2 hover-2 follow_btn margin0"><i class="fa fa-user"></i>Follow</a>
                            @endif
                            <a class="btn color-11 size-2 hover-11 margin0" id="btnchatwith" data-userid="{{$productDetail['userDetail']['u_id']}}"><i class="fa fa-envelope"></i>Message</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>
<div class="clearfix"></div>
<div class="products_showcase product_detail_div_view">
    <div class="container">
        <div class="title text-center">
            <h2 class='theme_color'>Suggested Products</h2>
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
                        <a href="{{route('productDetailView',array($productDetail['i_id'],slugify($productDetail['category']),slugify($productDetail['subcategory']),slugify($productDetail['i_name'])))}}" class="product_detail"
                           data-product-id="{{$p['i_id']}}">
                            <div class="product-image">
                                <div class="dummy"></div>
                                <div class="img-container">
                                    <div class="centerer"></div>
                                    <img src="{{asset($product_thumb_url)}}" alt="product_image">
                                </div>
                            </div>
                        </a>
                        <a href="{{route('productDetailView',array($productDetail['i_id'],slugify($productDetail['category']),slugify($productDetail['subcategory']),slugify($productDetail['i_name'])))}}" class="be-post-title product_detail" data-product-id="{{$p['i_id']}}">{{ ucwords($p['i_name']) }}</a>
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
                            <img src="{{asset($main_thumb_url)}}" alt=""
                                 class="ava-author img-thumbnail">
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
            <a class="btn-view-product btn color-1 size-2 hover-2 afterLogin" href="{{route('products')}}"><i
                    class="fa fa-cubes"></i>View All Products</a>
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
</div>
<script>
    $(document).ready(function () {
        //initiate the plugin and pass the id of the div containing gallery images        
        var $easyzoom = $('.easyzoom').easyZoom();

        // Setup thumbnails example
        var api1 = $easyzoom.filter('.easyzoom--with-thumbnails').data('easyZoom');

        $('.thumbnails').on('click', 'a', function (e) {
            var $this = $(this);

            $this.parents().eq(4).find('.item').each(function () {
                $(this).removeClass('active');
            });

            $this.parent().addClass('active');

            e.preventDefault();

            // Use EasyZoom's `swap` method
            api1.swap($this.data('standard'), $this.attr('href'));
        });

        $(".thumbnails").owlCarousel({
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
                [1000, 4],
                [1200, 4],
                [1400, 4],
                [1600, 4]
            ],
        });

        $("#products_showcase").owlCarousel({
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

        $("#btnchatwith").click(function () {
            jqcc.cometchat.chatWith($(this).data('userid'));
        })

        @if (Auth::check() && $productDetail['userDetail']['u_id'] != Auth::user() -> u_id) // send notification if user is logged
                $(document).ready(function () {

            // send visit notification
            setTimeout(function () {
                $.ajax({
                    url: "{{ route('visitedProduct') }}",
                    type: "post",
                    data: {user_id: "{{ $productDetail['userDetail']['u_id'] }}"},
                    success: function (data) {

                    }
                });
            }, 3000);

        });
                @endif

    });
</script>
@endsection