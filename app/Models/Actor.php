<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MovieCast;

class Actor extends Model
{
    //
    public $timestamps = false;
    protected $table = 'actor';
    protected $primaryKey = 'act_id';

    public function movies(){
        return $this->hasMany(MovieCast::class,'act_id','act_id');
    }
    
}
