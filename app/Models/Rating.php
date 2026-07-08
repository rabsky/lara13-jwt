<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    //
    public $timestamps = false;
    public $incrementing = false;
    protected $table = 'rating';

    public function movie(){
        return $this->belongsTo(Movie::class,'mov_id','mov_id');
    }

    public function reviewer(){
        return $this->belongsTo(Reviewer::class,'rev_id','rev_id');
    }

}
