@extends('layouts.default')
@section('head')
@include('forum.forum-css')
<meta name="keywords" content="Ishto, ishtoapp, wholesale, import export, social media, social network, marketplace, b2b marketplace, suppliers and customers, buyers, food, FMCG, Fashion, clothing, India, UAE, Dubai">
<meta name="description" content="Ask a question that has been bugging you and get an answer from someone from the community. Or simply start a topic of discussion and discuss with everyone.">
<meta property="og:image" content="http://lorempixel.com/1200/600/business/">
<meta name="author" content="Ishto Technologies, Fze." />
<meta name="robots" content="index, follow">
<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<script>
    (adsbygoogle = window.adsbygoogle || []).push({
        google_ad_client: "ca-pub-4191856576518578",
        enable_page_level_ads: true
    });
</script>

@endsection

@section('content')
<title>{{$title}}</title>
<div id="content-block">
    <div class="container be-detail-container">
        <ol class="breadcrumb mainbc">
            <li><a href="{{route('home')}}">Home</a></li>
            <li class="active">Your Answer</li>
        </ol>
        <div class="discussionMainDiv">
            <h2 class="content-title">Your Answer list</h2>            
                @include('forum.forum-left-side')
                <div class="col-xs-12 col-md-9">
                    <div class="">
                        <div class="row">
                            <div class="col-xs-12 col-md-12">
                                @if(!empty($answer) && $answer->count())
                                @foreach($answer as $key => $value)
                                <?php $user = get_user_detail($value->user_id); ?>
                                <div class="discuss">
                                    <div class="post-desc">
                                        <div class="title post-label">
                                            <a  href="{!! URL::route('discuss.details',$value->slug) !!}" style="color: #000;">{{$value->title}}</a>
                                        </div>
                                        <div class="post-text">
                                            {{$value->text}}
                                        </div>
                                        <div class="author-post">
                                            <?php $user = get_user_detail($value->user_id); ?>
                                            @if(empty($user->u_image))
                                            <img src="{!! asset('default.jpg') !!}" alt="" class="ava-author">
                                            @else
                                            <img src="{!! asset('/upload/user_thumb/') !!}/thumb_{{$user->u_image}}" alt="" class="ava-author">
                                            @endif
                                            <span>by <a href="blog-detail-2.html">{{$user->u_firstnm}} {{$user->u_lastnm}}</a>, {{ $value->created_at->format('d M Y') }}</span>
                                        </div>
                                        <div class="info-block">
                                            <span style="margin-bottom: 0px;margin-right: 0px;">
                                                @if(Auth::check())
                                                @if(Auth::user()->u_id == $user->u_id)                                       
                                                <a class="btn color-11  hover-11" data-toggle="modal" data-target="#myModal{{$value->id}}" style="margin-bottom: 0px;margin-right: 0px;"><i class="fa fa-pencil"></i>Edit</a>
                                                <a class="btn color-11 hover-11" href="{!! URL::route('answer.delete',$value->id) !!}" style="margin-bottom: 0px;margin-right: 0px;"><i class="fa fa-trash"></i>Delete</a>
                                                <!-- Modal -->
                                                <div id="myModal{{$value->id}}" class="modal fade" role="dialog">
                                                    <div class="modal-dialog modal-lg">

                                                        <!-- Modal content-->
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                <h4 class="modal-title">Edit Answer</h4>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form class="form-block" action="{{route('discuss.answer.edit')}}" method="POST">
                                                                    {{ csrf_field() }}
                                                                    <div class="form-group{{ $errors->has('text') ? ' has-error' : '' }}">
                                                                        <textarea name="text" class="form-input" required="" placeholder="Your text">{!! $value->text !!}</textarea>
                                                                        @if ($errors->has('text'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('text') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                    <input type="hidden" name="answer_id" value="{{$value->id}}">
                                                                    <button type="submit" class="btn color-1 size-2 hover-1">submit</button>
                                                                </form>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn color-12 hover-12" data-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                @endif
                                                @endif
                                                @if(Auth::check() && Auth::user()->u_id && $user->u_id != Auth::user()->u_id)
                                                <?php
                                                $from_id = \App\Follower::where('frm_uid', Auth::user()->u_id)->where('to_uid', $user->u_id)->exists();
                                                ?>
                                                @if($from_id)
                                                <a class="btn btn-block color-12 hover-12 follow_btn"
                                                   data-type='unfollow'
                                                   data-url="{{route('followUnfollowPeople')}}"
                                                   data-from-id='{{Auth::user()->u_id}}'
                                                   data-to-id='{{$user->id}}' style="margin-bottom: 0px;margin-right: 0px;"><i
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
                                            @if(Auth::check())
                                            @if(Auth::user()->u_id != $user->u_id)                                       
                                            <a class="btn color-11  hover-11" id="btnchatwith" data-userid="{{$user->u_id}}" style="margin-bottom: 0px;"><i class="fa fa-envelope"></i>Message</a>
                                            @endif
                                            @endif
                                        </div> 
                                    </div>
                                </div>
                                @endforeach
                                @endif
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