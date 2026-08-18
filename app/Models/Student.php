<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Issue;
class Student extends Model
{
   protected $fillable=['name','email'];

   public function issues(){
    return $this->hasMany(Issue::class);
}
}
