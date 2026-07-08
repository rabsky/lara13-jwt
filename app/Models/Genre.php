<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MovieGenre;

class Genre extends Model
{
    //
    public $timestamps = false;
    protected $primaryKey = 'gen_id';

    public function movies(){
        return $this->belongsToMany(Movie::class,'movie_genres','gen_id','mov_id','gen_id','mov_id');
        // return $this->hasMany(Movie::class,)
    }
}
