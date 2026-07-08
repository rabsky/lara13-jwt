<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieCast extends Model
{
    //
    public $timestamps = false;
    public $incrementing = false;
    protected $table = 'movie_cast';

    public function movie(){
        return $this->belongsTo(Movie::class,'mov_id','mov_id');
    }

    public function actor(){
        return $this->belongsTo(Actor::class,'act_id','act_id');
    }
}
