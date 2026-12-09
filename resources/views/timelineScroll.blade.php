@if(count($all_content_query))
@foreach($all_content_query as $tm)

@if($tm->type == 'follow')
<?php
// main image url
if ($tm->follow_from_image && file_exists('upload/user_thumb/thumb_' . $tm->follow_from_image)) {
    $main_thumb_url = 'upload/user_thumb/thumb_' . $tm->follow_from_image;
    $main_original_url = 'upload/user_img/' . $tm->follow_from_image;
} else {
    $main_thumb_url = 'assets/img/main_thumb_default.jpg';
    $main_original_url = 'assets/img/main_thumb_default.jpg';
}
?>                                    
<!--following view-->
<div class="message-item following" id="m16">
    <div class="message-inner">
        <div class="message-head clearfix">
            <div class="avatar pull-left"><a href="{{route("userDetail",array($tm->follow_from_u_name))}}"><img class='img-thumbnail' src="{{asset($main_thumb_url)}}"></a></div>
            <div class="user-detail">
                <h5 class="handle"><a href="{{route("userDetail",array($tm->follow_from_u_name))}}">{{ ($tm->follow_from_id == Auth::user()->u_id ? 'You' : ucwords($tm->follow_from)) }}</a> <small>started following</small> <a href="{{route("userDetail",array($tm->follow_to_u_name))}}">{{ ($tm->follow_to_id == Auth::user()->u_id ? 'You' : ucwords($tm->follow_to)) }}</a></h5>
                <div class="post-meta">
                    <div class="asker-meta">
                        <span class="qa-message-what"></span>
                        <span class="qa-message-when">
                            <span class="qa-message-when-data text-muted">{{ \Carbon\Carbon::parse($tm->created)->diffForHumans() }}</span>
                        </span>                                        
                    </div>
                </div>
            </div>
        </div>                        
    </div>
</div>
<!--End following view-->
@endif

@if($tm->type == 'review')
<?php
// main image url
if ($tm->review_from_image && file_exists('upload/user_thumb/thumb_' . $tm->review_from_image)) {
    $main_thumb_url = 'upload/user_thumb/thumb_' . $tm->review_from_image;
    $main_original_url = 'upload/user_img/' . $tm->review_from_image;
} else {
    $main_thumb_url = 'assets/img/main_thumb_default.jpg';
    $main_original_url = 'assets/img/main_thumb_default.jpg';
}
?>
<!--review view-->
<div class="message-item" id="m9">
    <div class="message-inner">
        <div class="message-head clearfix">
            <div class="avatar pull-left"><a href="{{route("userDetail",array($tm->review_from_u_name))}}"><img class='img-thumbnail' src="{{asset($main_thumb_url)}}"></a></div>
            <div class="user-detail">
                <h5 class="handle"><a href="{{route("userDetail",array($tm->review_from_u_name))}}">{{ ($tm->review_from_id == Auth::user()->u_id ? 'You' : ucwords($tm->review_from)) }}</a> <small>wrote review on</small> <a href="{{route("userDetail",array($tm->review_to_u_name))}}">{{ ($tm->review_to_id == Auth::user()->u_id ? 'Your' : ucwords($tm->review_to)) }}</a><small>{{($tm->review_to_id == Auth::user()->u_id ? '' : '\'s' )}} profile</small></h5>
                <div class="post-meta">
                    <div class="asker-meta">
                        <span class="qa-message-what"></span>
                        <span class="qa-message-when">
                            <span class="qa-message-when-data text-muted">{{ \Carbon\Carbon::parse($tm->created)->diffForHumans() }}</span>
                        </span>                                        
                    </div>
                </div>
            </div>
        </div>
        <div class="qa-message-content">
            <ul class='list-inline'>
                <li>Responsiveness <span id="stars" class="starrr" data-rating='{{$tm->responsiveness}}' data-disabled="true"></span></li>
                <li>Product Quality <span id="stars" class="starrr" data-rating='{{$tm->product_quality}}' data-disabled="true"></span></li>
                <li>Product Quantity <span id="stars" class="starrr" data-rating='{{$tm->product_quantity}}' data-disabled="true"></span></li>
            </ul>
            <p>{{$tm->re_text}}</p>
        </div>
    </div>
</div>
<!--End review view-->
@endif

@if($tm->type == 'product')
<?php
// main image url
if ($tm->product_by_image && file_exists('upload/user_thumb/thumb_' . $tm->product_by_image)) {
    $main_thumb_url = 'upload/user_thumb/thumb_' . $tm->product_by_image;
    $main_original_url = 'upload/user_img/' . $tm->product_by_image;
} else {
    $main_thumb_url = 'assets/img/main_thumb_default.jpg';
    $main_original_url = 'assets/img/main_thumb_default.jpg';
}
?>
<!--new product view-->
<div class="message-item" id="m7">
    <div class="message-inner">
        <div class="message-head clearfix">
            <div class="avatar pull-left"><a href="{{route("userDetail",array($tm->product_by_u_name))}}"><img class='img-thumbnail' src="{{asset($main_thumb_url)}}"></a></div>
            <div class="user-detail">
                <h5 class="handle"><a href="{{route("userDetail",array($tm->product_by_u_name))}}">{{ ($tm->product_by_id == Auth::user()->u_id ? 'You' : ucwords($tm->product_by)) }}</a> <small>added a new product</small> <a href='javascript:void(0);' class="product_detail" data-product-id="{{$tm->product_id}}">{{ucwords($tm->i_name)}}</a></h5>
                <div class="post-meta">
                    <div class="asker-meta">
                        <span class="qa-message-what"></span>
                        <span class="qa-message-when">
                            <span class="qa-message-when-data text-muted">{{ \Carbon\Carbon::parse($tm->created)->diffForHumans() }}</span>
                        </span>                                        
                    </div>
                </div>
            </div>
        </div>
        <div class="qa-message-content">
            <p>{{$tm->i_desc}}</p>
            <div class='product_images'>
                <?php
                if ($tm->img1 && file_exists('upload/itm_thumb/thumb_detail_' . $tm->img1)) {
                    for ($i = 1; $i <= 8; $i++) {
                        $img = 'img'.$i;
                        if (!$tm->$img) {
                            break;
                        }
                        if ($tm->$img && file_exists('upload/itm_thumb/thumb_detail_' . $tm->$img)) {
                            $product_detail_main_url = 'upload/itm_image/' . $tm->$img;
                            $product_detail_thumb_url = 'upload/itm_thumb/thumb_detail_' . $tm->$img;
                            $product_detail_carousel_thumb_url = 'upload/itm_thumb/thumb_detail_carousel_' . $tm->$img;
                        } else {
                            $product_detail_main_url = 'assets/img/product_thumb_default.jpg';
                            $product_detail_thumb_url = 'assets/img/product_thumb_detail_default.jpg';
                            $product_detail_carousel_thumb_url = 'assets/img/product_thumb_detail_carousel_default.jpg';
                        }
                        ?>                
                        <div class="product-detail-carousel-image pull-left">
                            <div class="dummy"></div>
                            <div class="img-container">
                                <div class="centerer"></div>                                        
                                <img class="img-responsive" src="{{asset($product_detail_carousel_thumb_url)}}" alt="" />
                            </div>
                        </div>                        
                        <?php
                    }                
                 } ?>                
                <div class='clearfix'></div>
            </div>
            <div class='clearfix'></div>
        </div>
    </div>
</div>
<!--End new product view-->
@endif
@endforeach
@endif
<script>
    $(document).ready(function(){
        $('.starrr').starrr();
    });
</script>