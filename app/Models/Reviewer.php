<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Rating;

class Reviewer extends Model
{
    //
    public $timestamps = false;
    protected $table = 'reviewer';
    protected $primaryKey = 'rev_id';


    public function ratings(){
        return $this->hasMany(Rating::class,'rev_id','rev_id');
    }

}
