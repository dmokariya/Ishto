<div class="col-sm-12 product_detail_div">
    <div class="col-sm-6 text-center padding0">

        <div class="easyzoom easyzoom--overlay easyzoom--with-thumbnails">
            <?php
            if ($productDetail['img1'] && file_exists('upload/itm_thumb/thumb_detail_' . $productDetail['img1'])) {
                $product_detail_main_url = 'upload/itm_image/' . $productDetail['img1'];
                $product_detail_thumb_url = 'upload/itm_thumb/thumb_detail_' . $productDetail['img1'];
            } else {
                $product_detail_main_url = 'assets/img/product_thumb_default.jpg';
                $product_detail_thumb_url = 'assets/img/product_thumb_detail_default.jpg';
            }
            ?>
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
        <h3><a target="_blank" href='{{route('productDetailView',array($productDetail['i_id'],slugify($productDetail['category']),slugify($productDetail['subcategory']),slugify($productDetail['i_name'])))}}'>{{ucwords($productDetail['i_name'])}}</a></h3>
        <a href="{{route('products',[$productDetail['i_catid'],slugify($productDetail['category'])])}}" class="small text-muted"><i class="fa fa-square-o"></i> {{ucwords($productDetail['category'])}}</a>
        <a href="{{route('products',[$productDetail['i_subct'],slugify($productDetail['category']),slugify($productDetail['subcategory'])])}}" class="small text-muted "><i class="fa fa-clone"></i> {{ucwords($productDetail['subcategory'])}}</a><br />
        <a href="javascript:void(0)" class="small text-muted theme_color cursor-text"><i class="fa fa-line-chart"></i> Popularity <b>{{ $productDetail['popularity'] }}</b></a>
        <p class="product_desc">{{ucfirst(trim($productDetail['i_desc']))}}</p>
        <p>
            <a data-original-title="Facebook" rel="tooltip"  href="#" class="btn btn-facebook btn-sm share s_facebook" data-placement="left">
                <i class="fa fa-facebook"></i> Facebook
            </a>
            <a data-original-title="Google+" rel="tooltip"  href="#" class="btn btn-google btn-sm share s_plus" data-placement="left">
                <i class="fa fa-google-plus"></i> Google+
            </a>
            <a data-original-title="Twitter" rel="tooltip"  href="#" class="btn btn-twitter btn-sm share_twitter s_twitter" data-placement="left">
                <i class="fa fa-twitter"></i> Twitter
            </a>
            <a data-original-title="G-Mail" rel="tooltip"  href="#" class="btn btn-mail btn-sm share_mail s_gmail" data-placement="left">
                <i class="fa fa-envelope"></i> Mail
            </a>
            <a data-original-title="WhatsApp" rel="tooltip" class="btn btn-whatsapp btn-sm share_whatsapp s_whatsapp" href="whatsapp://send?text={{ route('productDetailView',array($productDetail['i_id'],slugify($productDetail['category']),slugify($productDetail['subcategory']),slugify($productDetail['i_name']))) }}" data-action="share/whatsapp/share">
                <i class="fa fa-whatsapp"></i> WhatsApp
            </a>
        </p>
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
                    <a class="btn color-1 size-2 hover-2 follow_btn modal_follow_btn margin0"><i class="fa fa-user"></i>Follow</a>
                    @endif
                    <a class="btn color-11 size-2 hover-11 margin0" href="javascript:void(0);" onclick="javascript:jqcc.cometchat.chatWith({{$productDetail['userDetail']['u_id']}});"><i class="fa fa-envelope"></i>Message</a>
                </div>
            </div>
        </div>
    </div>
    <div class="clearfix"></div>
</div>
<div class="clearfix"></div>
<script type="text/javascript">

    var text = $('.product_desc').html();

    $('.share').ShareLink({
        title: '{{ ucwords($productDetail["i_name"]) }}',
        text: text.trim(),
        image: "{{ asset($product_detail_thumb_url) }}",
        url: "{{ route('productDetailView',array($productDetail['i_id'],slugify($productDetail['category']),slugify($productDetail['subcategory']),slugify($productDetail['i_name']))) }}"
    });

    $('.share_twitter').ShareLink({
        title: '{{ucwords($productDetail["i_name"])}}',
        text: text.trim(),
        image: "{{asset($product_detail_thumb_url)}}",
        url: "{{route('productDetailView',array($productDetail['i_id'],slugify($productDetail['category']),slugify($productDetail['subcategory']),slugify($productDetail['i_name'])))}}"
    });

    $('.share_mail').ShareLink({
        title: '{{ucwords($productDetail["i_name"])}}',
        text: text.trim(),
        image: "{{asset($product_detail_thumb_url)}}",
        url: "{{route('productDetailView',array($productDetail['i_id'],slugify($productDetail['category']),slugify($productDetail['subcategory']),slugify($productDetail['i_name'])))}}"
    });

    $('.counter').ShareCounter({
        url: "{{route('productDetailView',array($productDetail['i_id'],slugify($productDetail['category']),slugify($productDetail['subcategory']),slugify($productDetail['i_name'])))}}"
    });

    @if(Auth::check() && $productDetail['userDetail']['u_id'] != Auth::user()->u_id) // send notification if user is logged            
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
    @endif
</script>