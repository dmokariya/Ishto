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
    <div class="text-center theme_color" style="margin-bottom: 15px;">No Products Found.</div>
    @endif
</div>