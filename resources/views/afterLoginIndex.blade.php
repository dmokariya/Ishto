@extends('layouts.default')
@section('head')
<title>Discover Products and People - Follow. Chat. Deal.</title>
<meta name="description" content="Discover and explore all products and people on Ishto. Follow, chat, deal and socialize with them.">
<meta name="robots" content="index, follow, noarchive">
<style type="text/css">
    .timeline {
    position: relative;
    padding: 21px 0px 10px;
    margin-top: 4px;
    margin-bottom: 30px;
}

.timeline .line {
    position: absolute;
    width: 4px;
    display: block;
    background: currentColor;
    top: 0px;
    bottom: 0px;
    margin-left: 30px;
}

.timeline .separator {
    border-top: 1px solid currentColor;
    padding: 5px;
    padding-left: 40px;
    font-style: italic;
    font-size: .9em;
    margin-left: 30px;
}

.timeline .line::before { top: -4px; }
.timeline .line::after { bottom: -4px; }
.timeline .line::before,
.timeline .line::after {
    content: '';
    position: absolute;
    left: -4px;
    width: 12px;
    height: 12px;
    display: block;
    border-radius: 50%;
    background: currentColor;
}

.timeline .panel {
    position: relative;
    margin: 10px 0px 21px 70px;
    clear: both;
}

.timeline .panel::before {
    position: absolute;
    display: block;
    top: 8px;
    left: -24px;
    content: '';
    width: 0px;
    height: 0px;
    border: inherit;
    border-width: 12px;
    border-top-color: transparent;
    border-bottom-color: transparent;
    border-left-color: transparent;
}

.timeline .panel .panel-heading.icon * { font-size: 20px; vertical-align: middle; line-height: 40px; }
.timeline .panel .panel-heading.icon {
    position: absolute;
    left: -59px;
    display: block;
    width: 40px;
    height: 40px;
    padding: 0px;
    border-radius: 50%;
    text-align: center;
    float: left;
}

.timeline .panel-outline {
    border-color: transparent;
    background: transparent;
    box-shadow: none;
}

.timeline .panel-outline .panel-body {
    padding: 10px 0px;
}

.timeline .panel-outline .panel-heading:not(.icon),
.timeline .panel-outline .panel-footer {
    display: none;
}

</style>
@stop
@section('content')
<!-- MAIN CONTENT -->
<div id="content-block">
    <div class="container">

        <!-- Page header -->
        <div class="page-header">
          <h1 class='theme_color'>Welcome and Get Started: <small>Some quick links to start your journey.</small> </h1>
        </div>
        <!-- /Page header -->
	   <!-- Timeline -->
        <div class="timeline">
        
            <!-- Line component -->
            <div class="line text-muted"></div>
			
			<!-- Panel -->
            <article class="panel panel-primary">
        
                <!-- Icon -->
                <div class="panel-heading icon">
                    <i class="glyphicon glyphicon-plus"></i>
                </div>
                <!-- /Icon -->
        
                <!-- Heading -->
                <div class="panel-heading">
                    <h2 class="panel-title"><b>1. INVITE YOUR FRIENDS ON ISHTO</b></h2>
                </div>
                <!-- /Heading -->
        
                <!-- Body -->
                <div class="panel-body">
                    <h3>If you don’t see your friends invite them here: <u><a href="{{url('/find-friends')}}" class="">Find Friends & Invite</a></u></h3>
                </div>
                <!-- /Body -->
            </article>
            <!-- /Panel -->

            <!-- Separator -->
            <div class="separator">
            </div>
            <!-- /Separator -->
        
            <!-- Panel -->
            <article class="panel panel-success">
        
                <!-- Icon -->
                <div class="panel-heading icon">
                    <i class="glyphicon glyphicon-plus"></i>
                </div>
                <!-- /Icon -->
        
                <!-- Heading -->
                <div class="panel-heading">
                    <h2 class="panel-title"><b>2. YOUR PROFILE</b></h2>
                </div>
                <!-- /Heading -->
                <!-- Body -->
                <div class="panel-body">
                    <h3>To view and edit your own profile: <u><a href="{{route("userDetail",array(Auth::user()->u_name))}}">View Profile</a></u></h3>
                </div>
                <!-- /Body -->
        
            </article>
            <!-- /Panel -->

            <!-- Separator -->
            <div class="separator">
            </div>
            <!-- /Separator -->

            <!-- Panel -->
            <article class="panel panel-danger">
        
                <!-- Icon -->
                <div class="panel-heading icon">
                    <i class="glyphicon glyphicon-plus"></i>
                </div>
                <!-- /Icon -->
        
                <!-- Heading -->
                <div class="panel-heading">
                    <h2 class="panel-title"><b>3. SHOWCASING YOUR PRODUCTS IS NOW EASY AND FREE</b></h2>
                </div>
                <!-- /Heading -->
        
                <!-- Body -->
                <div class="panel-body">
                    <h3>To advertise your products free: <u><a href="{{url('/addProduct')}}">Add Products</a></u></h3>
                </div>
                <!-- /Body -->
        
            </article>
            <!-- /Panel -->

            <!-- Separator -->
            <div class="separator">
            </div>
            <!-- /Separator -->
        
            <!-- Panel -->
            <article class="panel panel-primary">
        
                <!-- Icon -->
                <div class="panel-heading icon">
                    <i class="glyphicon glyphicon-plus"></i>
                </div>
                <!-- /Icon -->
        
                <!-- Heading -->
                <div class="panel-heading">
                    <h2 class="panel-title"><b>4. PRODUCTS AND SHOWCASE</b></h2>
                </div>
                <!-- /Heading -->
        
                <!-- Body -->
                <div class="panel-body">
                    <h3>To view products added by other wholesalers Go to: <u><a href="{{url('/products')}}">Product Showcase</a></u></h3>
                </div>
                <!-- /Body -->
            </article>
            <!-- /Panel -->

            <!-- Separator -->
            <div class="separator">
            </div>
            <!-- /Separator -->
        
            <!-- Panel -->
            <article class="panel panel-success">
        
                <!-- Icon -->
                <div class="panel-heading icon">
                    <i class="glyphicon glyphicon-plus"></i>
                </div>
                <!-- /Icon -->
        
                <!-- Heading -->
                <div class="panel-heading">
                    <h2 class="panel-title"><b>5. CHAT WITH WHOLESALERS AND ONLINE USERS</b></h2>
                </div>
                <!-- /Heading -->
        
                <!-- Body -->
                <div class="panel-body">
                    <h3>To chat with people online – click on the blue chat bar in the corner below OR open embedded version: <u><a href="{{url('/cometchat/cometchat_embedded.php')}}">HERE</a></u></h3>
                </div>
                <!-- /Body -->
            </article>
            <!-- /Panel -->

            <!-- Separator -->
            <div class="separator">
            </div>
            <!-- /Separator -->
        
            <!-- Panel -->
            <article class="panel panel-danger">
        
                <!-- Icon -->
                <div class="panel-heading icon">
                    <i class="glyphicon glyphicon-plus"></i>
                </div>
                <!-- /Icon -->
        
                <!-- Heading -->
                <div class="panel-heading">
                    <h2 class="panel-title"><b>6. ASK OR ANSWER A QUESTION</b></h2>
                </div>
                <!-- /Heading -->
        
                <!-- Body -->
                <div class="panel-body">
                    <h3>To ask a burning question or to answer them, visit: <u><a href="{{url('/discuss')}}" class="">Discussions</a></u></h3>
                </div>
                <!-- /Body -->
            </article>
            <!-- /Panel -->

            <!-- Separator -->
            <div class="separator">
            </div>
            <!-- /Separator -->
        
            <!-- Panel -->
            <article class="panel panel-primary">
        
                <!-- Icon -->
                <div class="panel-heading icon">
                    <i class="glyphicon glyphicon-plus"></i>
                </div>
                <!-- /Icon -->
        
                <!-- Heading -->
                <div class="panel-heading">
                    <h2 class="panel-title"><b>7. BLOGS AND UPDATES</b></h2>
                </div>
                <!-- /Heading -->
        
                <!-- Body -->
                <div class="panel-body">
                    <h3>To read about wholesale trading visit: <u><a href="{{url('/blog')}}" class="">Blog</a></u></h3>
                </div>
                <!-- /Body -->
            </article>
            <!-- /Panel -->

            <!-- Separator -->
            <div class="separator">
            </div>
            <!-- /Separator -->
            
            <!-- Panel -->
            <article class="panel panel-success">
        
                <!-- Icon -->
                <div class="panel-heading icon">
                    <i class="glyphicon glyphicon-plus"></i>
                </div>
                <!-- /Icon -->
        
                <!-- Heading -->
                <div class="panel-heading">
                    <h2 class="panel-title"><b>8. NEED SUPPORT?</b></h2>
                </div>
                <!-- /Heading -->
        
                <!-- Body -->
                <div class="panel-body">
                    <h3>If you have any Ishto related questions, ask by sending message to us: <u> <a href="{{url('/user/support')}}" class="">Support</a></u></p>
                </div>
                <!-- /Body -->
            </article>
            <!-- /Panel -->
        
        </div>
        <!-- /Timeline -->

    </div>
    <div class="head-bg discover_people">
        <div class="head-bg-img"></div>
        <div class='container'>            
            <div class="head-bg-content">
                <h1 class='theme_color'>Wholesalers you might want to follow</h1>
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
                                    <img src="{{asset($main_thumb_url)}}" alt="" />
                                    <img class="src-image" src="{{ asset('assets/img/buyer_seller.jpg') }}"/>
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
	<div class="products_showcase afterLogin">
        <div class="container">
            <div class="title text-center">
                <h1 class='theme_color'>Products you might like</h1>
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
                            <a href="{{route('productDetailView',array($p['i_id'],slugify($p['i_name'])))}}" class="product_detail" data-product-id="{{$p['i_id']}}">
                                <div class="product-image">
                                    <div class="dummy"></div>
                                    <div class="img-container">
                                        <div class="centerer"></div>
                                        <img src="{{asset($product_thumb_url)}}" alt="product_image">
                                    </div>
                                </div>
                            </a>
                            <a href="{{route('productDetailView',array($p['i_id'],slugify($p['i_name'])))}}" class="be-post-title product_detail" data-product-id="{{$p['i_id']}}">{{ ucwords($p['i_name']) }}</a>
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
                                <img src="{{asset($main_thumb_url)}}" alt="" class="ava-author img-thumbnail">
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
        </div>        
    </div>
</div>
<script>
    $(document).ready(function () {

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

    });
</script>
@endsection
