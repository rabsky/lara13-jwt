<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MovieDirection;

class Director extends Model
{
    //
    public $timestamps = false;
    protected $table = 'director';
    protected $primaryKey = 'dir_id';

    public function movies(){
        // return $this->hasMany(MovieDirection::class,'dir_id','dir_id');
        return $this->belongsToMany(Movie::class,'movie_direction','dir_id','mov_id','dir_id','mov_id');
    }

}
