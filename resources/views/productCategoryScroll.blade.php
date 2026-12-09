@if(isset($categories) && count($categories))
<!-- <span class="badge">{{$productCount}}</span> -->
<li class="main-menu active all"><a href="javascript:void(0)" data-cat-name="All Categories">All Categories </a></li>
@foreach($categories as $key => $c)
<li class="main-menu">
    <a data-toggle="collapse" data-parent="#menu-content" data-target="#s{{$c['id']}}" data-cat-id="{{$c['id']}}" data-cat-name="{{ucwords($c['text'])}}" href="javascript:void(0)">
        <span class="catName">{{ucwords($c['text'])}}</span>
        <!-- <span class="badge">{{$c['count_products']}}</span> -->
        <div class="clearfix"></div>
    </a>
    @if(count($c['sub_category']))
    <ul class="sub-menu collapse" id="s{{$c['id']}}">
        @foreach($c['sub_category'] as $sc)
        <li>
            <!-- ({{$sc['count_products']}}) -->
            <a href="javacript:void(0)" data-cat-id="{{$sc['i_catid']}}" data-subcat-id="{{$sc['i_id']}}" data-subcat-name="{{ucwords($sc['i_subctname'])}}">{{ucwords($sc['i_subctname'])}}</a>
        </li>
        @endforeach
    </ul>
    @endif
</li>
@endforeach
@else
<li class="main-menu all"><a href="javascript:void(0);" style="pointer-events: none;">No categories found.</a></li>
@endif