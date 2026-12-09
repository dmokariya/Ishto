<?php

namespace App;

use Illuminate\Database\Eloquent\Model,
    Carbon\Carbon;

class Review extends Model {

    protected $table = "tbl_review";
    public $timestamps = false;
    protected $fillable = array('re_from', 're_to', 're_text', 're_quality', 're_quanity', 're_resp', 're_avg', 're_date', 're_status');
    protected $guarded = array('re_id');

    public function getReDateAttribute() {
        $ca = Carbon::parse($this->attributes['re_date']);
        return $ca->diffForHumans();
//        if ($ca->diffInDays() <= 7) {
//        } else {
//            return $ca->toFormattedDateString();
//        }
    }

}
