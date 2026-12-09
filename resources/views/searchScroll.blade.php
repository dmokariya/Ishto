@if(count($data))
@if($searchType == 'products')
@foreach($data as $key => $d)
<?php
if ($d['img1'] && file_exists('upload/itm_thumb/thumb_list_' . $d['img1'])) {
    $product_thumb_url = 'upload/itm_thumb/thumb_list_' . $d['img1'];
} else {
    $product_thumb_url = 'assets/img/product_thumb_list_default.jpg';
}
?>
<div class="col-sm-3">
    <div class="be-post">
        <a href="{{route('productDetailView',array($d['i_id'],slugify($d['i_name'])))}}" class="product_detail" data-product-id="{{$d['i_id']}}">
            <div class="product-image">
                <div class="dummy"></div>
                <div class="img-container">
                    <div class="centerer"></div>
                    <img src="{{asset($product_thumb_url)}}" alt="product_image">
                </div>
            </div>
        </a>
        <a href="{{route('productDetailView',array($d['i_id'],slugify($d['i_name'])))}}" class="be-post-title product_detail" data-product-id="{{$d['i_id']}}">{{ ucwords($d['i_name']) }}</a>
        <span>
            <a href="javascript:void(0)" class="be-post-tag"><i class="fa fa-globe"></i> {{ucwords($d['countryName'])}}</a>
        </span>
        <div class="author-post">
            <?php
            // main image url
            if ($d['u_image'] && file_exists('upload/user_thumb/thumb_' . $d['u_image'])) {
                $main_thumb_url = 'upload/user_thumb/thumb_' . $d['u_image'];
                $main_original_url = 'upload/user_img/' . $d['u_image'];
            } else {
                $main_thumb_url = 'assets/img/main_thumb_default.jpg';
                $main_original_url = 'assets/img/main_thumb_default.jpg';
            }
            ?>
            <img src="{{asset($main_thumb_url)}}" alt="" class="ava-author img-thumbnail">
            <span>by <a href="{{route("userDetail",array($d['u_name']))}}">{{ucwords($d['user'])}}</a></span>
        </div>
    </div>
</div>
@if( ($key != 0 && is_int(($key+1)/4)))
<div class="clearfix"></div>
@endif
@endforeach
@elseif($searchType == 'people')
@foreach($data as $key => $u)
<div class="col-sm-3 people_search_div">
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
            <img src="{{asset($main_thumb_url)}}" alt=""/>
            <img class="src-image" src="{{ asset('assets/img/buyer_seller.jpg') }}"/>
        </div>
        <div class="content">
            <h3>
                <a href="{{route("userDetail",array($u['u_name']))}}">{{str_limit(ucwords($u['user']),15,'...')}}</a>
            </h3>
            <h6><i class="fa fa-globe"></i> {{$u['countryName']}}</h6>
            @if(Auth::check() && Auth::user()->u_id && $u['u_id'] != Auth::user()->u_id)
            <?php
            $from_id = \App\Follower::where('frm_uid', Auth::user()->u_id)->where('to_uid', $u['u_id'])->exists();
            ?>
            @if($from_id)
            <a class="btn color-12 size-2 hover-12 follow_btn" data-type='unfollow'
               data-url="{{route('followUnfollowPeople')}}"
               data-from-id='{{Auth::user()->u_id}}' data-to-id='{{$u['u_id']}}'><i
                    class="fa fa-user"></i>Unfollow</a>
            @else
            <a class="btn color-11 size-2 hover-11 follow_btn" data-type='follow'
               data-url="{{route('followUnfollowPeople')}}"
               data-from-id='{{Auth::user()->u_id}}' data-to-id='{{$u['u_id']}}'><i
                    class="fa fa-user"></i>Follow</a>
            @endif
            @elseif(!Auth::check())
            <a class="btn color-11 size-2 hover-11 follow_btn"><i class="fa fa-user"></i>Follow</a>
            @endif
        </div>
    </div>
</div>
@if( ($key != 0 && is_int(($key+1)/4)))
<div class="clearfix"></div>
@endif
@endforeach
@endif
@endif
<script src="{{asset('assets/script/blurAvatar.js')}}"></script>