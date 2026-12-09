<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Discuss_answer extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'discuss_answer';
    protected $guarded = array();

    public function storeData($input) {
        return static::create($input);
    }

    public function getAnswer($post_id) {
        $data = static::select("discuss_answer.*")
                ->where('discuss_answer.post_id','=',$post_id)
                ->get();
                
        return $data;
    }

    public function getYourAnswer($user_id) {
        $data = static::select("forum_discussion.user_id as user_i","forum_discussion.*","discuss_answer.*")
            ->join("forum_discussion","forum_discussion.id","=","discuss_answer.post_id")
            ->Where('discuss_answer.user_id', $user_id)
            ->paginate(15);

        return $data;
    }

    public function updateData($id, $input)
    {
        return static::where('id', $id)->update($input);
    }

    public function deleteData($id)
    {
        return static::select("discuss_answer.*")->where('discuss_answer.id','=',$id)->delete();
    }

    public function deleteAllAnswer($id)
    {
        return static::select("discuss_answer.*")->where('discuss_answer.post_id','=',$id)->delete();
    }
}
