@extends('layouts.default')
@section('head')
@include('forum.forum-css')
<meta name="keywords" content="Ishto, ishtoapp, wholesale, import export, social media, social network, marketplace, b2b marketplace, suppliers and customers, buyers, food, FMCG, Fashion, clothing, India, UAE, Dubai">
<meta name="description" content="Ask a question that has been bugging you and get an answer from someone from the community. Or simply start a topic of discussion and discuss with everyone.">
<meta property="og:image" content="http://lorempixel.com/1200/600/business/">
<meta name="author" content="Ishto Technologies, Fze." />
<meta name="robots" content="noindex, follow">
@endsection
@section('content')
<title>{{$title}}</title>
<div id="content-block">
    <div class="container be-detail-container">
        <ol class="breadcrumb mainbc">
            <li><a href="{{route('home')}}">Home</a></li>
            <li class="active">Discussion</li>
        </ol>
        <div class="discussionMainDiv">
            <h2 class="content-title">Our Discussion</h2>            
            @include('forum.forum-left-side')
            <div class="col-xs-12 col-md-9">
                <form class="form-block" id="search_form" action="{{route('discuss.search')}}" method="POST">
                    {{ csrf_field() }}
                    <div class="input-group">
                        <input type="text" name="title" id="demo" class="be-comment-text" placeholder="Enter Your Text"  style="width: 100%;background: #fff;">
                        <a href="javascript:void()" onclick="document.getElementById('search_form').submit();" class="input-group-addon"><i class="fa fa-search" aria-hidden="true"></i> Search</a>
                    </div>
                </form>
                <br>
                <div class="">
                    <div class="row">
                        <div class="col-xs-12 col-md-12">
                            @if($message = Session::get('success'))
                            <div class="alert alert-info alert-dismissible fade in" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <strong>Success!</strong> {{ $message }}
                            </div>
                            @endif
                            @if(!empty($discuss) && $discuss->count())
                            @foreach($discuss as $key => $value)
                            <?php $user = get_user_detail($value->user_id); ?>
                            <div class="discuss">
                                <div class="post-desc">
                                    <div class="title post-label">
                                        <a class="" href="{!! URL::route('discuss.details',$value->slug) !!}" style="color: #000;">{{$value->title}}</a>
                                        <span style="float: right;">
                                            @if(Auth::check())
                                            @if(Auth::user()->u_id == $user->u_id)                                       
                                            <a class="btn color-11  hover-11" href="{!! URL::route('discuss.edit',$value->id) !!}" style="margin-bottom: 0px;margin-right: 0px;"><i class="fa fa-pencil"></i>Edit</a>
                                            <a class="btn color-11 hover-11" href="{!! URL::route('discuss.delete',$value->id) !!}" style="margin-bottom: 0px;margin-right: 0px;"><i class="fa fa-trash"></i>Delete</a>
                                            @endif
                                            @endif
                                        </span>
                                    </div>

                                    <div class="post-text">
                                        @if(strlen($value->description) > 300)
                                        {{substr($value->description, 0, 300)}}.....
                                        @else
                                        {!! clean_html($value->description) !!}
                                        @endif
                                    </div>
                                    <div class="author-post">

                                        @if(empty($user->u_image))
                                        <img src="{!! asset('default.jpg') !!}" alt="" class="ava-author">
                                        @else
                                        <img src="{!! asset('/upload/user_thumb/') !!}/thumb_{{$user->u_image}}" alt="" class="ava-author">
                                        @endif
                                        <span>by <a href="{!! URL::route('userDetail',$user->u_name) !!}">{{$user->u_firstnm}} {{$user->u_lastnm}}</a>, {{ $value->created_at->format('d M Y') }}</span>
                                        <span class="post-category pull-right">
                                            <?php
                                            $tag = explode(',', $value->tags);
                                            foreach ($tag as $key => $tag) {
                                                $tg = get_forum_tags($tag);
                                                echo '<button type="button" class="btn btn-primary btn-xs" style="margin-right: 5px;">' . $tg . '</button>';
                                            }
                                            ?>
                                        </span>
                                    </div>
                                    <div class="info-block">
                                        <span><i class="fa fa-eye"></i> {{$value->view}}</span>
                                        <span><i class="fa fa-comment-o"></i> {{get_count_comments($value->id)}}</span>
                                        <span style="">
                                            @if(Auth::check() && Auth::user()->u_id && $user->u_id != Auth::user()->u_id)
                                            <?php
                                            $from_id = \App\Follower::where('frm_uid', Auth::user()->u_id)->where('to_uid', $user->u_id)->exists();
                                            ?>
                                            @if($from_id)
                                            <a class="btn color-11 hover-11 follow_btn"
                                               data-type='unfollow'
                                               data-url="{{route('followUnfollowPeople')}}"
                                               data-from-id='{{Auth::user()->u_id}}'
                                               data-to-id='{{$user->u_id}}' style="margin-bottom: 0px;margin-right: 0px;"><i
                                                    class="fa fa-user"></i>Unfollow</a>
                                            @else
                                            <a class="btn color-11  hover-11 follow_btn"
                                               data-type='follow'
                                               data-url="{{route('followUnfollowPeople')}}"
                                               data-from-id='{{Auth::user()->u_id}}'
                                               data-to-id='{{$user->u_id}}' style="margin-bottom: 0px;margin-right: 0px;"><i
                                                    class="fa fa-user"></i>Follow</a>
                                            @endif

                                            @elseif(!Auth::check())
                                            <a class="btn color-11  hover-11 hover-2 follow_btn"><i
                                                    class="fa fa-user" style="margin-bottom: 0px;margin-right: 0px;"></i>Follow</a>
                                            @endif
                                        </span>
                                    </div>        
                                </div>
                            </div>
                            @endforeach
                            @endif
                            <div class="text-center clearfix col-md-12">
                                {{ $discuss->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>            
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        $('.blog-post').removeClass('sumome-article');
    });
</script>
@endsection