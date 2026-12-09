<div class="col-xs-12 col-md-3">
    @if(Auth::check())
    <a class="btn btn-block size-1 color-1 hover-1" href="{!! URL::route('discuss.your.post') !!}"><i class="fa fa-clipboard" aria-hidden="true"></i>Your Post</a>
    <a class="btn btn-block size-1 color-1 hover-1" href="{!! URL::route('discuss.your.answer') !!}"><i class="fa fa-reply-all" aria-hidden="true"></i>Your Answer</a>
    @endif
    <a class="btn btn-block size-1 color-1 hover-1" href="{!! URL::route('startdiscussion') !!}"><i class="fa fa-plus"></i>Start Discussion</a>
    <div class="be-vidget">
        <h3 class="letf-menu-article">
            Categories
        </h3>
        <div class="creative_filds_block">
            <div class="ul numbered">
                <a href="{!! URL::route('discuss') !!}">All Category</a>
                @if(!empty($categories) && $categories->count())
                    @foreach($categories as $key => $value)
                        <a href="{!! URL::route('discuss.category',$value->slug) !!}">{{$value->name}}<span>{{get_count_category($value->id)}}</span></a>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
    
    <div class="be-vidget">
        <h3 class="letf-menu-article">
            Tags
        </h3>
        <div class="tags_block clearfix">
            <ul>
                @if(!empty($tags) && $tags->count())
                    @foreach($tags as $key => $value)
                        <li><a href="{!! URL::route('discuss.tag',$value->slug) !!}">{{$value->name}}</a></li>
                    @endforeach
                @endif
            </ul>
        </div>
    </div>

    <div class="be-vidget">
        <h3 class="letf-menu-article">
            Related Questions
        </h3>
        <div class="creative_filds_block">
            <div class="ul numbered">
                <ul>
                    @if(!empty($re_question) && $re_question->count())
                        @foreach($re_question as $key => $value)
                            <li><a href="{!! URL::route('discuss.details',$value->slug) !!}">{{$value->title}}</a></li>
                        @endforeach
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>