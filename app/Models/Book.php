<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Issue;
class Book extends Model
{
    protected $fillable=['title'];

    public function issues(){
    return $this->hasMany(Issue::class);
}
}
