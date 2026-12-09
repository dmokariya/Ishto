<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ForumTag extends Model {

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'forum_tags';
    protected $guarded = array();

    public function getData() {
        $data = static::select("forum_tags.*")
            ->get();

        return $data;
    }

    public function getSlugByTeg($slug) {
        $data = static::select("forum_tags.*")
            ->where('forum_tags.slug',$slug)
            ->first();

        return $data;
    }

}
