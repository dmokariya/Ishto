<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ForumDiscussion extends Model {

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'forum_discussion';
    protected $guarded = array();
    
    public function getData() {
        $data = static::select("forum_discussion.*")
                ->orderBy("forum_discussion.id","desc")
                ->paginate(15);

        return $data;
    }
    public function getRelatedData() {
        $data = static::select("forum_discussion.*")
                ->orderBy("forum_discussion.view","desc")
                ->take(10)
                ->get();

        return $data;
    }

    public function getDataSearch($title) {
        $data = static::select("forum_discussion.*")
            ->orWhere('title', 'like', '%' . $title . '%')
            ->paginate(15);

        return $data;
    }

    public function getYourPost($user_id) {
        $data = static::select("forum_discussion.*")
            ->Where('user_id', $user_id)
            ->paginate(15);

        return $data;
    }

    public function getpost1($slug) {
        $data = static::select("forum_discussion.*")
                ->where('forum_discussion.slug','=',$slug)
                ->first();

        if (!$data) {
            return null;
        }

        $id=$data->id;
        $view=($data->view)+1;
        static::where('id',$id)->update(array('view' => $view));

        return $data;
    }

    public function getpostEdit($id) {
        $data = static::select("forum_discussion.*")
                ->where('forum_discussion.id','=',$id)
                ->first();

        return $data;
    }

    public function getDataByTag($tag) {
        $data = static::select("forum_discussion.*")
            ->whereRaw('find_in_set(?, forum_discussion.tags)', array($tag))
            ->paginate(15);

        return $data;
    }

    public function getDataByCategory($cat) {
        $data = static::select("forum_discussion.*")
            ->whereRaw('find_in_set(?, forum_discussion.category)', array($cat))
            ->paginate(15);

        return $data;
    }

    public function storeData($input) {
        return static::create($input);
    }

    public function updateData($id, $input)
    {
        return static::where('id', $id)->update($input);
    }

    public function deleteData($id)
    {
        return static::find($id)->delete();
    }

}