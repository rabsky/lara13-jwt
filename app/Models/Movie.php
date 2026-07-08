<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MovieCast;
use App\Models\MovieDirection;
use App\Models\MovieGenre;
use App\Models\Rating;

class Movie extends Model
{
    //
    public $timestamps = false;
    protected $table = 'movie';
    protected $primaryKey = 'mov_id';
    public $incrementing = false;

    public function cast(){
        return $this->hasMany(MovieCast::class,'mov_id','mov_id');
    }

    public function directors(){
        return $this->belongsToMany(Director::class,'movie_direction','mov_id','dir_id','mov_id','dir_id');
    }

    public function genres(){
        return $this->belongsToMany(Genre::class,'movie_genres','mov_id','gen_id','mov_id','gen_id');
    }

    public function ratings(){
        return $this->hasMany(Rating::class,'mov_id','mov_id');
    }

}
