@extends('layouts.default')
@section('head')
<title>{{ucwords($user['u_firstnm'].' '.$user['u_lastnm'])}} | Ishto</title>
<meta name="description" content="I am {{ucwords($user['u_firstnm'].' '.$user['u_lastnm'].' from '.$user['u_city'].', '.$user['userCountry'])}} - I am in wholesale trading. Send me a message to find prices of my products. I am usually live on Ishto. Check out my profile, products, followers, following and reviews added by other users. Finding customers and suppliers is made very easy and transparent by Ishto.">
<meta property="og:description" content="I am {{ucwords($user['u_firstnm'].' '.$user['u_lastnm'].' from '.$user['u_city'].', '.$user['userCountry'])}} - I am in wholesale trading. Send me a message to find prices of my products. I am usually live on Ishto. Check out my profile, products, followers, following and reviews added by other users. Finding customers and suppliers is made very easy and transparent by Ishto." />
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
        <ol class="breadcrumb mainbc">
            <li><a href="{{route('home')}}">Home</a></li>
            <li class="active">{{ucwords($user['u_firstnm'].' '.$user['u_lastnm'])}}</li>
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
            
            <div class="col-md-9 users_tab_section">
                <div class='card_section'>
                    <h2>Info</h2>
                    <div class="row">
                        <div class="col-sm-6 personal_info_div">
                                                     
                        </div>
                        
                        <div class='clearfix'></div>
                    </div>
                </div>

                <div class="card_section">
                    <h2>Products</h2>
                    <div class="row">
                        @if(isset($user['products']) && !empty($user['products']) && count($user['products']))
                        @foreach($user['products'] as $key => $p)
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
                        @if(count($user['products']) == 3)
                        <div class="col-sm-12 text-center">                        
                            <a class="btn-view-product btn color-1 size-2 hover-2" href="{{route('userProducts',[$user['u_name']])}}"> View All Products</a>
                        </div>
                        <div class="clearfix"></div>
                        @endif
                        @else
                        <div class="text-center">No Products Found.</div>
                        @endif   
                    </div>
                </div>
                <div class="card_section">
                    <h2>Reviews</h2>  
                    <div class="row">
                        @if(Auth::check() && Auth::user()->u_id != $user['user_id'])
                        <div class="col-sm-12 add_review_button">
                            <button type="button" data-url="{{route('addReview')}}"
                                    data-user-id="{{$user['user_id']}}" id="addReview"
                                    class="btn color-11 size-2 hover-11 btn addReview"
                                    style="margin:0;margin-bottom: 20px;">ADD REVIEW
                            </button>
                        </div>
                        <div class="clearfix"></div>
                        @endif
                        @if(isset($user['reviews']) && !empty($user['reviews']) && count($user['reviews']))
                        @foreach($user['reviews'] as $key => $r)
                        <div class="col-sm-6 review_users">
                            <div class="be-comment">
                                <div class="be-img-comment">
                                    <?php
                                    // main image url
                                    if ($r['u_image'] && file_exists('upload/user_thumb/thumb_' . $r['u_image'])) {
                                        $main_thumb_url = 'upload/user_thumb/thumb_' . $r['u_image'];
                                        $main_original_url = 'upload/user_img/' . $r['u_image'];
                                    } else {
                                        $main_thumb_url = 'assets/img/main_thumb_default.jpg';
                                        $main_original_url = 'assets/img/main_thumb_default.jpg';
                                    }
                                    ?>
                                    <a href="{{route("userDetail",array($r['re_from_u_name']))}}">
                                        <img src="{{asset($main_thumb_url)}}" alt=""
                                             class="be-ava-comment img-thumbnail">
                                    </a>
                                </div>
                                <div class="be-comment-content">
                                    <span class="be-comment-name">
                                        <a href="{{route("userDetail",array($r['re_from_u_name']))}}">{{ucwords($r['review_from'])}}</a>
                                    </span>
                                    <span class="be-comment-time">
                                        <i class="fa fa-clock-o"></i>{{$r['re_date']}}
                                    </span>
                                    <span id="stars" class="starrr"
                                          data-rating='{{round($r['re_avg'])}}'
                                          data-disabled="true"></span>
                                    <p class="be-comment-text">
                                        {{ucfirst($r['re_text'])}}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @if( ($key != 0 && is_int(($key+1)/2)))
                        <div class="clearfix"></div>
                        @endif
                        @endforeach
                        @if(count($user['reviews']) == 4)
                        <div class="col-sm-12 text-center">                        
                            <a class="btn-view-product btn color-1 size-2 hover-2" href="{{route('userReviews',[$user['u_name']])}}"> View All Reviews</a>
                        </div>
                        <div class="clearfix"></div>
                        @endif
                        @else
                        <div class="text-center">No Reviews Found.</div>
                        @endif   
                    </div>
                </div>
                <div class="card_section">
                    <h2>Followers <small class="text-muted">({{$user['count_followers'] ? $user['count_followers'] : '0'}})</small></h2>                    
                    <div class="row">
                        @if(isset($user['followers']) && !empty($user['followers']) && count($user['followers']))
                        @foreach($user['followers'] as $key => $fws)
                        <div class="col-sm-6 follow_users">
                            <div class="be-comment">
                                <div class="be-img-comment">
                                    <?php
                                    // main image url
                                    if ($fws['u_image'] && file_exists('upload/user_thumb/thumb_' . $fws['u_image'])) {
                                        $main_thumb_url = 'upload/user_thumb/thumb_' . $fws['u_image'];
                                        $main_original_url = 'upload/user_img/' . $fws['u_image'];
                                    } else {
                                        $main_thumb_url = 'assets/img/main_thumb_default.jpg';
                                        $main_original_url = 'assets/img/main_thumb_default.jpg';
                                    }
                                    ?>
                                    <a href="{{route("userDetail",array($fws['u_name']))}}">
                                        <img src="{{asset($main_thumb_url)}}" alt=""
                                             class="be-ava-comment img-thumbnail">
                                    </a>
                                </div>
                                <div class="be-comment-content">
                                    <span class="be-comment-name">
                                        <a href="{{route("userDetail",array($fws['u_name']))}}">{{ ucwords($fws['u_firstnm'].' '.$fws['u_lastnm']) }}</a>
                                    </span>
                                    <ul class="list-inline">
                                        <li><span class="text-muted"><i
                                                    class="fa fa-globe"></i></span> {{isset($fws['country']['ctr_name']) ? ucwords($fws['country']['ctr_name']) : '---' }}
                                        </li>
                                        <li><span class="text-muted"><i class="fa fa-users"></i> Followers</span>
                                            <b>{{$fws['count_followers'] ? $fws['count_followers'] : '0'}}</b>
                                        </li>
                                        <li><span class="text-muted"><i class="fa fa-users"></i> Following</span>
                                            <b>{{$fws['count_following'] ? $fws['count_following'] : '0'}}</b>
                                        </li>
                                    </ul>
                                    @if(Auth::check() && Auth::user()->u_id && $fws['u_id'] != Auth::user()->u_id)
                                    <?php
                                    $from_id = \App\Follower::where('frm_uid', Auth::user()->u_id)->where('to_uid', $fws['u_id'])->exists();
                                    ?>
                                    @if($from_id)
                                    <a class="btn btn-block color-12 size-2 hover-12 follow_btn"
                                       data-type='unfollow'
                                       data-url="{{route('followUnfollowPeople')}}"
                                       data-from-id='{{Auth::user()->u_id}}'
                                       data-to-id='{{$fws['u_id']}}'><i
                                            class="fa fa-user"></i>Unfollow</a>
                                    @else
                                    <a class="btn btn-block color-1 size-2 hover-2 follow_btn"
                                       data-type='follow'
                                       data-url="{{route('followUnfollowPeople')}}"
                                       data-from-id='{{Auth::user()->u_id}}'
                                       data-to-id='{{$fws['u_id']}}'><i
                                            class="fa fa-user"></i>Follow</a>
                                    @endif
                                    @elseif(!Auth::check())
                                    <a class="btn btn-block color-1 size-2 hover-2 follow_btn"><i
                                            class="fa fa-user"></i>Follow</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @if( ($key != 0 && is_int(($key+1)/2)))
                        <div class="clearfix"></div>
                        @endif
                        @endforeach
                        @if(count($user['followers']) == 4)
                        <div class="col-sm-12 text-center">                        
                            <a class="btn-view-product btn color-1 size-2 hover-2" href="{{route('userFollowers',[$user['u_name']])}}"> View All Followers</a>
                        </div>
                        <div class="clearfix"></div>
                        @endif
                        @else
                        <div class="text-center">No Followers Found.</div>
                        @endif     
                    </div>
                </div>
                <div class="card_section">
                    <h2>Following <small>({{$user['count_following'] ? $user['count_following'] : '0'}})</small></h2>
                    <div class="row">
                        @if(isset($user['following']) && !empty($user['following']) && count($user['following']))
                        @foreach($user['following'] as $key => $fwg)
                        <div class="col-sm-6 follow_users">
                            <div class="be-comment">
                                <div class="be-img-comment">
                                    <?php
                                    // main image url
                                    if ($fwg['u_image'] && file_exists('upload/user_thumb/thumb_' . $fwg['u_image'])) {
                                        $main_thumb_url = 'upload/user_thumb/thumb_' . $fwg['u_image'];
                                        $main_original_url = 'upload/user_img/' . $fwg['u_image'];
                                    } else {
                                        $main_thumb_url = 'assets/img/main_thumb_default.jpg';
                                        $main_original_url = 'assets/img/main_thumb_default.jpg';
                                    }
                                    ?>
                                    <a href="{{route("userDetail",array($fwg['u_name']))}}">
                                        <img src="{{asset($main_thumb_url)}}" alt=""
                                             class="be-ava-comment img-thumbnail">
                                    </a>
                                </div>
                                <div class="be-comment-content">
                                    <span class="be-comment-name">
                                        <a href="{{route("userDetail",array($fwg['u_name']))}}">{{ ucwords($fwg['u_firstnm'].' '.$fwg['u_lastnm']) }}</a>
                                    </span>
                                    <ul class="list-inline">
                                        <li><span class="text-muted"><i
                                                    class="fa fa-globe"></i></span> {{isset($fwg['country']['ctr_name']) ? ucwords($fwg['country']['ctr_name']) : '---' }}
                                        </li>
                                        <li><span class="text-muted"><i class="fa fa-users"></i> Followers</span>
                                            <b>{{$fwg['count_followers'] ? $fwg['count_followers'] : '0'}}</b>
                                        </li>
                                        <li><span class="text-muted"><i class="fa fa-users"></i> Following</span>
                                            <b>{{$fwg['count_following'] ? $fwg['count_following'] : '0'}}</b>
                                        </li>
                                    </ul>
                                    @if(Auth::check() && Auth::user()->u_id && $fwg['u_id'] != Auth::user()->u_id)
                                    <?php
                                    $from_id = \App\Follower::where('frm_uid', Auth::user()->u_id)->where('to_uid', $fwg['u_id'])->exists();
                                    ?>
                                    @if($from_id)
                                    <a class="btn btn-block color-12 size-2 hover-12 follow_btn"
                                       data-type='unfollow'
                                       data-url="{{route('followUnfollowPeople')}}"
                                       data-from-id='{{Auth::user()->u_id}}'
                                       data-to-id='{{$fwg['u_id']}}'><i
                                            class="fa fa-user"></i>Unfollow</a>
                                    @else
                                    <a class="btn btn-block color-1 size-2 hover-2 follow_btn"
                                       data-type='follow'
                                       data-url="{{route('followUnfollowPeople')}}"
                                       data-from-id='{{Auth::user()->u_id}}'
                                       data-to-id='{{$fwg['u_id']}}'><i
                                            class="fa fa-user"></i>Follow</a>
                                    @endif
                                    @elseif(!Auth::check())
                                    <a class="btn btn-block color-1 size-2 hover-2 follow_btn"><i
                                            class="fa fa-user"></i>Follow</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @if( ($key != 0 && is_int(($key+1)/2)))
                        <div class="clearfix"></div>
                        @endif
                        @endforeach
                        @if(count($user['following']) == 4)
                        <div class="col-sm-12 text-center">                        
                            <a class="btn-view-product btn color-1 size-2 hover-2" href="{{route('userFollowing',[$user['u_name']])}}"> View All Following</a>
                        </div>                                
                        <div class="clearfix"></div>
                        @endif
                        @else
                        <div class="text-center">No Following Found.</div>
                        @endif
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
        $("#btnchatwith").click(function () {
            jqcc.cometchat.chatWith($(this).data('userid'));
        })
    });

    @if (Auth::check() && Auth::user() -> u_id != $user['user_id']) // send notification if user is logged
            $(document).ready(function () {

        // send visit notification
        setTimeout(function () {
            $.ajax({
                url: "{{ route('visitedProfile') }}",
                type: "post",
                data: {user_id: "{{ $user['user_id'] }}"},
                success: function (data) {

                }
            });
        }, 3000);

    });
            @endif

</script>
@endsection
