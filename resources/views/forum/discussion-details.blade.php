@extends('layouts.default')
@section('head')
@include('forum.forum-css')
<meta name="keywords" content="Ishto, ishtoapp, wholesale, import export, social media, social network, marketplace, b2b marketplace, suppliers and customers, buyers, food, FMCG, Fashion, clothing, India, UAE, Dubai">
<meta name="description" content="Ask a question that has been bugging you and get an answer from someone from the community. Or simply start a topic of discussion and discuss with everyone.">
<meta property="og:image" content="http://lorempixel.com/1200/600/business/">
<meta name="author" content="Ishto Technologies, Fze." />
<meta name="robots" content="index, follow">
@endsection

@section('content')
<title>{{$title}}</title>
<div id="content-block">
    <div class="container be-detail-container">
        <div class="discussionMainDiv">
            <h2 class="content-title">Our Discussion</h2>            
            @include('forum.forum-left-side')
            <div class="col-xs-12 col-md-9">
                <div class="">
                    <div class="row">
                        <div class="col-xs-12 col-md-12">
                            @if(!empty($discuss))
                            <?php $user = get_user_detail($discuss->user_id); ?>
                            <div class="discuss">
                                <div class="post-desc">
                                    <div class="title post-label">
                                        <a  href="{!! URL::route('discuss.details',$discuss->slug) !!}" style="color: #000;">{{$discuss->title}}</a>
                                        <span style="float: right;">
                                            @if(Auth::check())
                                            @if(Auth::user()->u_id == $user->u_id)                                       
                                            <a class="btn color-11  hover-11" href="{!! URL::route('discuss.edit',$discuss->id) !!}" style="margin-bottom: 0px;margin-right: 0px;"><i class="fa fa-pencil"></i>Edit</a>
                                            <a class="btn color-11 hover-11" href="{!! URL::route('discuss.delete',$discuss->id) !!}" style="margin-bottom: 0px;margin-right: 0px;"><i class="fa fa-trash"></i>Delete</a>
                                            @endif
                                            @endif
                                        </span>
                                    </div>

                                    <div class="post-text">
                                        {!! clean_html($discuss->description) !!}
                                    </div>
                                    <div class="author-post">
                                        @if(empty($user->u_image))
                                        <img src="{!! asset('default.jpg') !!}" alt="" class="ava-author">
                                        @else
                                        <img src="{!! asset('/upload/user_thumb/') !!}/thumb_{{$user->u_image}}" alt="" class="ava-author">
                                        @endif
                                        <span>by <a href="{!! URL::route('userDetail',$user->u_name) !!}">{{$user->u_firstnm}} {{$user->u_lastnm}}</a>, {{ $discuss->created_at->format('d M Y') }}</span>
                                        <span class="post-category pull-right">
                                            <?php
                                            $tag = explode(',', $discuss->tags);
                                            foreach ($tag as $key => $tag) {
                                                $tg = get_forum_tags($tag);
                                                echo '<button type="button" class="btn btn-primary btn-xs" style="margin-right: 5px;">' . $tg . '</button>';
                                            }
                                            ?>
                                        </span>
                                    </div>
                                    <div class="info-block">
                                        <span><i class="fa fa-eye"></i> {{$discuss->view}}</span>
                                        <span><i class="fa fa-comment-o"></i> {{$comment->count()}}</span>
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
                            @endif
                        </div>
                        <h2 class="content-title"><i class="fa fa-reply" aria-hidden="true"></i> Reply</h2>
                        <div class="col-xs-12 col-md-12">
                            @if(!empty($answer) && $answer->count())
                            @foreach($answer as $key => $value)
                            <div class="discuss">
                                <div class="post-desc">
                                    <div class="post-text">
                                        {!! clean_html($value->text) !!}
                                    </div>
                                    <div class="author-post">
                                        <?php $user = get_user_detail($value->user_id); ?>
                                        @if(empty($user->u_image))
                                        <img src="{!! asset('default.jpg') !!}" alt="" class="ava-author">
                                        @else
                                        <img src="{!! asset('/upload/user_thumb/') !!}/thumb_{{$user->u_image}}" alt="" class="ava-author">
                                        @endif
                                        <span>by <a href="{!! URL::route('userDetail',$user->u_name) !!}">{{$user->u_firstnm}} {{$user->u_lastnm}}</a>, {{ $discuss->created_at->format('d M Y') }}</span>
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
                                                                    <textarea name="text" id="editor2" class="form-input" required="" placeholder="Your text">{{ strip_tags($value->text) }}</textarea>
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
                                            <a class="btn color-11  hover-11 follow_btn"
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
                        </div>
                        <div class="col-xs-12 col-sm-12">
                            <div class="blog-wrapper blog-list">
                                <div class="be-comment-block" style="padding: 50px 20px;">
                                    <h1 class="comments-title"><i class="fa fa-reply" aria-hidden="true"></i> Answer</h1> 
                                    @if(Auth::check())                           
                                    <form class="form-block" action="{{route('discuss.answer')}}" method="POST">
                                        {{ csrf_field() }}
                                        <div class="row">
                                            <div class="col-xs-12">                                 
                                                <div class="form-group{{ $errors->has('text') ? ' has-error' : '' }}">
                                                    <textarea name="text" id="editor1" class="form-input" required="" placeholder="Your text"></textarea>
                                                    @if ($errors->has('text'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('text') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <input type="hidden" name="post_id" value="{{$discuss->id}}">
                                            <button type="submit" class="btn color-1 size-2 hover-1 pull-right">submit</button>
                                        </div>
                                    </form>
                                    @else
                                    <a class="btn color-11  hover-11" href="{!! URL::route('login') !!}" style="margin-bottom: 0px;margin-right: 0px;"><i class="fa fa-user"></i>Login</a>
                                    <a class="btn color-11 hover-11" href="{!! URL::route('signup') !!}" style="margin-bottom: 0px;margin-right: 0px;"><i class="fa fa-user-plus"></i>Sign Up</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12">
                            <div class="blog-wrapper blog-list">
                                <div class="be-comment-block" style="padding: 50px 20px;">
                                    <h1 class="comments-title">Comments ({{$comment->count()}})</h1>
                                    <div class="be-comment">
                                        @if(!empty($comment) && $comment->count())
                                        @foreach($comment as $key => $value)
                                        <div class="be-img-comment">    
                                            <a href="{!! URL::route('userDetail',$user->u_name) !!}">
                                                <?php $user = get_user_detail($value->user_id); ?>
                                                @if(empty($user->u_image))
                                                <img src="{!! asset('default.jpg') !!}" alt="" class="be-ava-comment">
                                                @else
                                                <img src="{!! asset('/upload/user_thumb/') !!}/thumb_{{$user->u_image}}" alt="" class="be-ava-comment">
                                                @endif
                                            </a>
                                        </div>
                                        <div class="be-comment-content">
                                            <span class="be-comment-name">
                                                <a href="{!! URL::route('userDetail',$user->u_name) !!}">{{$user->u_firstnm}} {{$user->u_lastnm}}</a>
                                            </span>
                                            <span class="be-comment-time">
                                                <i class="fa fa-clock-o"></i>
                                                {{ $value->created_at->format('d M Y') }}
                                            </span>

                                            <p class="be-comment-text">
                                                {{$value->text}}
                                                <!-- <a href="#demo" data-toggle="collapse" style="float:right;"><i class="fa fa-reply" aria-hidden="true"></i> Replay</a> -->
                                            </p>
                                            <!-- <input type="" name="" id="demo" placeholder="Enter Your Text" class="collapse be-comment-text" style="width: 100%;background: #fff;"> -->

                                        </div>
                                        @endforeach
                                        @endif
                                    </div>
                                    @if(Auth::check())                            
                                    <form class="form-block" action="{{route('discuss.comment')}}" method="POST">
                                        {{ csrf_field() }}
                                        <div class="row">
                                            <div class="col-xs-12">                                 
                                                <div class="form-group{{ $errors->has('text') ? ' has-error' : '' }}">
                                                    <textarea name="text" class="form-input" required="" placeholder="Your text"></textarea>
                                                    @if ($errors->has('text'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('text') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <input type="hidden" name="post_id" value="{{$discuss->id}}">
                                            <button type="submit" class="btn color-1 size-2 hover-1 pull-right">submit</button>
                                        </div>
                                    </form>
                                    @else
                                    <a class="btn color-11  hover-11" href="{!! URL::route('login') !!}" style="margin-bottom: 0px;margin-right: 0px;"><i class="fa fa-user"></i>Login</a>
                                    <a class="btn color-11 hover-11" href="{!! URL::route('signup') !!}" style="margin-bottom: 0px;margin-right: 0px;"><i class="fa fa-user-plus"></i>Sign Up</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>            
        </div>
    </div>
    <div class="container">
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
<script type="text/javascript">
    $(document).ready(function () {
        $('.blog-post').removeClass('sumome-article');
    });
</script>
<script src="http://cdn.ckeditor.com/4.6.2/standard-all/ckeditor.js"></script>
<script>
    CKEDITOR.replace('editor1', {
        extraPlugins: 'uploadimage,image2',
        height: 200,
        filebrowserUploadUrl: "{{ asset('ckediter/discussion_upload.php') }}",
    });

    CKEDITOR.replace('editor2', {
        extraPlugins: 'uploadimage,image2',
        height: 200,
        filebrowserUploadUrl: "{{ asset('ckediter/discussion_upload.php') }}",
    });
</script>
@endsection