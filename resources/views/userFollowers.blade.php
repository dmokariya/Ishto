@extends('layouts.default')
@section('head')
<title>{{ucwords($user['u_firstnm'].' '.$user['u_lastnm'])}} | Followers | Ishto</title>
<meta property="og:title" content="{{ucwords($user['u_firstnm'].' '.$user['u_lastnm'])}} | Followers | Ishto" />
<meta name="description" content="Followers of {{ucwords($user['u_firstnm'].' '.$user['u_lastnm'].' from '.$user['u_city'].', '.$user['userCountry'])}}. See my network of wholesalers and feel free to reach out to me if I could be of your assistance. Check out my profile, products, followers, following and reviews added by other users.">
<meta property="og:description" content="Followers of {{ucwords($user['u_firstnm'].' '.$user['u_lastnm'].' from '.$user['u_city'].', '.$user['userCountry'])}}. See my network of wholesalers and feel free to reach out to me if I could be of your assistance. Check out my profile, products, followers, following and reviews added by other users.">
<meta name="robots" content="index, follow, noarchive">
<meta property="og:site_name" content="Ishto" />
<meta property="og:type" content="website" />
<meta property="fb:app_id" content="169563306797382"/>
<meta property="og:url" content="https://www.ishtoapp.com/" />
<link rel="publisher" href="https://plus.google.com/+Ishtoapp"/>
@stop
@section('content')
<!-- MAIN CONTENT -->
<div id="content-block">
    <div class="container be-detail-container userProfile">
        <ol class="breadcrumb">
            <li><a href="{{route('userDetail',[$user['u_name']])}}">{{ucwords($user['u_firstnm'].' '.$user['u_lastnm'])}}</a></li>
            <li class="active">Followers</li>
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
                    <h2>Followers <small class="text-muted">({{$user['count_followers'] ? $user['count_followers'] : '0'}})</small></h2>                    
                    <div class="row">
                        @if(isset($followers) && !empty($followers) && count($followers))
                        @foreach($followers as $key => $fws)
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
                        @else
                        <div class="text-center">No Followers Found.</div>
                        @endif     
                    </div>
                    <div class="col-sm-12 text-center">
                        <div id='links' class='text-center'>{{$followers->render()}}</div>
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
