<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ForumCategory extends Model {

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'forum_categories';
    protected $guarded = array();

    public function getData() {
        $data = static::select("forum_categories.*")
            ->get();

        return $data;
    }

    public function getSlugByCategory($slug) {
        $data = static::select("forum_categories.*")
            ->where('forum_categories.slug',$slug)
            ->first();

        return $data;
    }

}
