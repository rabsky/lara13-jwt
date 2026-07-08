<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieDirection extends Model
{
    //
    public $timestamps = false;
    public $incrementing = false;
    protected $table = 'movie_direction';

    public function movie(){
        return $this->belongsTo(Movie::class,'mov_id','mov_id');
    }

    public function director(){
        return $this->belongsTo(Director::class,'dir_id','dir_id');
    }
}
