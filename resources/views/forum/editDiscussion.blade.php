@extends('layouts.default')
@section('head')
@include('forum.forum-css')
<link rel="stylesheet" type="text/css" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.2/css/bootstrap-select.min.css">
<meta name="keywords" content="Ishto, ishtoapp, wholesale, import export, social media, social network, marketplace, b2b marketplace, suppliers and customers, buyers, food, FMCG, Fashion, clothing, India, UAE, Dubai">
<meta name="description" content="Edit the question and details.">
<meta property="og:image" content="https://media.arabnet.me/startupdb/uploads/logos/2016/09/04/New_Ishto_Logo_-_Social_And_Marketing.jpg">
<meta name="author" content="Ishto Technologies, Fze." />
<meta name="robots" content="noindex, follow">
@endsection

@section('content')
<title>{{$title}}</title>
<div id="content-block">
    <div class="container be-detail-container">
        <div class="discussionMainDiv">
            <h2 class="content-title">Create Discussion</h2>            
            @include('forum.forum-left-side')
            <div class="col-xs-12 col-md-9">
                <div class="row">
                    <div class="contect-form">
                        @if($message = Session::get('success'))
                        <div class="alert alert-info alert-dismissible fade in" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <strong>Success!</strong> {{ $message }}
                        </div>
                        @endif
                        {!! Session::forget('success') !!}
                        @if($message = Session::get('error'))
                        <div class="alert alert-danger alert-dismissible fade in" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <strong>Error!</strong> {{ $message }}
                        </div>
                        @endif
                        {!! Session::forget('error') !!}
                        <form class="form-block" action="{{route('discuss.update')}}" method="POST">
                            {{ csrf_field() }}
                            <div class="row">
                                <div class="col-xs-12 col-sm-12">
                                    <div class="form-group">
                                        <input class="form-input" name="title" value="{{$discuss->title}}" type="text" required="" placeholder="Title">
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6">
                                    <div class="form-group">
                                        <select name="category" data-live-search="true" class="selectpicker form-control" title="Select Category...">
                                            @if(!empty($categories) && $categories->count())
                                            @foreach($categories as $key => $value)
                                            <option value="{{$value->id}}" @if($discuss->category == $value->id) selected @endif >{{$value->name}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6">
                                    <div class="form-group">
                                        <select name="tags[]" data-live-search="true" class="selectpicker form-control" multiple title="Select Tags...">
                                            @if(!empty($tags) && $tags->count())
                                            @foreach($tags as $key => $value)
                                            <option  value="{{$value->id}}"
                                            <?php $tag = explode(',', $discuss->tags); ?>
                                                     @foreach($tag as $key => $value2)
                                                     @if($value2 == $value->id)
                                                     selected=""
                                                     @endif
                                                     @endforeach
                                                     >{{$value->name}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>                      
                                <div class="col-xs-12">                                 
                                    <div class="form-group">
                                        <textarea name="description" id="editor1" class="form-input" required="" placeholder="Your message">{!! $discuss->description !!}</textarea>
                                    </div>
                                </div>
                                <button type="submit" name="id" value="{{$discuss->id}}" class="btn btn-primary color-1 size-2 hover-1 pull-right">submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>            
        </div>
    </div>
</div>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.2/js/bootstrap-select.min.js"></script>
<script type="text/javascript">
$(document).ready(function () {
    $('.selectpicker').selectpicker();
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
</script>
@endsection