<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use Illuminate\Http\Request;
use URL;
use DB;
use Input;
use Validator;
use Redirect;
use View;
use App\ForumCategory;
use App\ForumTag;
use App\ForumDiscussion;
use App\Comment;
use App\Discuss_answer;

class ForumController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
        $this->moduleTitleP = 'forum';

        $this->category = new ForumCategory;
        $categories = $this->category->getData();
        $this->tag = new ForumTag;
        $tags = $this->tag->getData();
        $this->discussion = new ForumDiscussion;
        $re_question = $this->discussion->getRelatedData();
        $this->comment = new Comment;
        $this->discuss_answer = new Discuss_answer;

        view()->share('moduleTitleP',$this->moduleTitleP);
        view()->share('categories',$categories);
        view()->share('tags',$tags);
        view()->share('re_question',$re_question);
        view()->share('title','Ishto - Social Network and Community of Wholesalers.');

    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $discuss =  $this->discussion->getData();
        view()->share('title','Ask a Question or Start a Discussion - Ishto');
        return view($this->moduleTitleP.'.index',compact('discuss'))
            ->with('i',0);
    }

    public function discussSearch(Request $request)
    {
        $discuss =  $this->discussion->getDataSearch($request->title);
        view()->share('title',$request->title .' - Ishto');
        return view($this->moduleTitleP.'.index',compact('discuss'))
            ->with('i',0);
    }

    public function viewByTag($slug)
    {
        $tag=$this->tag->getSlugByTeg($slug);
        if (!$tag) {
            abort(404);
        }
        $discuss =  $this->discussion->getDataByTag($tag->id);
        view()->share('title',$tag->name .' Tag - Ishto');
        return view($this->moduleTitleP.'.index',compact('discuss'))
            ->with('i',0);
    }

    public function viewByCategory($slug)
    {
        $cat=$this->category->getSlugByCategory($slug);
        if (!$cat) {
            abort(404);
        }
        $discuss =  $this->discussion->getDataByCategory($cat->id);
        view()->share('title',$cat->name .' Category - Ishto');
        return view($this->moduleTitleP.'.index',compact('discuss'))
            ->with('i',0);
    }

    public function discussDetails($id)
    {
        $discuss =  $this->discussion->getpost1($id);
        if (!$discuss) {
            abort(404);
        }
        $answer =  $this->discuss_answer->getAnswer($discuss->id);
        $comment =  $this->comment->getComment($discuss->id);

        view()->share('title',$discuss->title.' - Ishto');
        return view($this->moduleTitleP.'.discussion-details',compact('discuss','comment','answer'))
            ->with('i',0);
    }

    public function yourPost()
    {
        $user_id = auth()->guard('web')->user()->u_id;
        $discuss =  $this->discussion->getYourPost($user_id);
		view()->share('title',' Posts added by you on Ishto');
        return view($this->moduleTitleP.'.index',compact('discuss'))
            ->with('i',0);
    }

    public function yourAnswer()
    {
        $user_id = auth()->guard('web')->user()->u_id;
        $answer =  $this->discuss_answer->getYourAnswer($user_id);
		view()->share('title',' Answers by you on Ishto');
        return view($this->moduleTitleP.'.answerList',compact('answer'))
            ->with('i',0);
    }

    public function discussEdit($id)
    {
        $discuss =  $this->discussion->getpostEdit($id);
		view()->share('title','Modify title and description of your post.');
        return view($this->moduleTitleP.'.editDiscussion',compact('discuss'))
            ->with('i',0);
    }

    public function discussUpdate(Request $request)
    {
        $input = array_except($request->all(),array('_token'));

        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'category' => 'required',
            'tags' => 'required',
        ]);

        if ($validator->passes()) {
            $input['user_id'] = auth()->guard('web')->user()->u_id;
            $input['tags'] = implode(',', $input['tags']);
            $input['slug'] = $this->url_slug($input['title']);
            $this->discussion->updateData($input['id'],$input);
            \Session::put('success','Your Discussion Update successfully');
            return redirect()->back();
        }
        \Session::put('success','Your Discussion Update successfully');
        return redirect()->back();
        
    }

    public function discussDelete($id)
    {
        $this->discussion->deleteData($id);
        $this->discuss_answer->deleteAllAnswer($id);
        $this->comment->deleteData($id);

        \Session::put('success','Your Discussion Delete successfully');
        return redirect()->back();
    }

    public function storeComment(Request $request)
    {
        $this->validate($request, [
            'text' => 'required',
        ]);
        
        $input = array_except($request->all(),array('_token'));
        $input['user_id'] = auth()->guard('web')->user()->u_id;
        $input['step_id'] = 0;

        $this->comment->storeData($input);

        \Session::put('success','Your Discussion created successfully');
        return redirect()->back();


    }

    public function AnswerEdit(Request $request)
    {
        $input = array_except($request->all(),array('_token'));

        $validator = Validator::make($request->all(), [
            'text' => 'required',
        ]);

        if ($validator->passes()) {
            $input2['text'] = $input['text'];

            $this->discuss_answer->updateData($input['answer_id'],$input2);
            \Session::put('success','Your Discussion Update successfully');
            return redirect()->back();
        }
        \Session::put('success','Your Discussion Answer Update successfully');
        return redirect()->back();
        
    }

    public function AnswerDelete($id)
    {
        $this->discuss_answer->deleteData($id);

        \Session::put('success','Your Discussion Answer Delete successfully');
        return redirect()->back();
    }

    public function storeAnswer(Request $request)
    {
        $this->validate($request, [
            'text' => 'required',
        ]);
        
        $input = array_except($request->all(),array('_token'));
        $input['user_id'] = auth()->guard('web')->user()->u_id;

        $this->discuss_answer->storeData($input);

        \Session::put('success','Your Discussion Answer created successfully');
        return redirect()->back();


    }

    public function startDiscussion()
    {
        view()->share('title','Write a question and describe - Ishto');
		return view($this->moduleTitleP.'.start-discussion');
    }

    public function storeDiscussion(Request $request)
    {

        $input = array_except($request->all(),array('_token', 'discussion'));

        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'category' => 'required',
            'tags' => 'required',
        ]);

        if ($validator->passes()) {
            $input['user_id'] = auth()->guard('web')->user()->u_id;
            $input['tags'] = implode(',', $input['tags']);
            $input['slug'] = $this->url_slug($input['title']);
            $input['view'] = 0;
            $this->discussion->storeData($input);
            \Session::put('success','Your Discussion created successfully');
            return redirect()->back();
        }
        \Session::put('error','All fields are required!!');
        return redirect()->back()->withInput();
    }

    function url_slug($str, $replace=array(), $delimiter='-', $maxLength=200) 
    {

        if( !empty($replace) ) {
            $str = str_replace((array)$replace, ' ', $str);
        }

        $clean = iconv('UTF-8', 'ASCII//TRANSLIT', $str);
        $clean = preg_replace("%[^-/+|\w ]%", '', $clean);
        $clean = strtolower(trim(substr($clean, 0, $maxLength), '-'));
        $clean = preg_replace("/[\/_|+ -]+/", $delimiter, $clean);
        return $clean.'';
    }
}
