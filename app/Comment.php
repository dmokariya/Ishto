<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'comments';
    protected $guarded = array();

    public function storeData($input) {
        return static::create($input);
    }

    public function getComment($post_id) {
        $data = static::select("comments.*")
                ->where('comments.post_id','=',$post_id)
                ->where('comments.step_id','=',0)
                ->get();
                
        return $data;
    }

    public function deleteData($id)
    {
        return static::select("comments.*")->where('comments.post_id','=',$id)->delete();
    }
}
