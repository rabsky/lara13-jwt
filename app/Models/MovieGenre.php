<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieGenre extends Model
{
    //
    public $timestamps = false;
    public $incrementing = false;
    protected $table = 'movie_genres';

    public function movie(){
        return $this->belongsTo(Movie::class,'mov_id','mov_id');
    }

    public function genre(){
        return $this->belongsTo(Genre::class,'gen_id','gen_id');
    }
}
