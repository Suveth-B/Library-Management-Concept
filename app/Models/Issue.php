<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\Book;
class Issue extends Model
{
    protected $fillable=[
        'student_id',
        'book_id',
        'issuedate',
         'expiredate',
         'returndate'
    ];

     public function student(){
    return $this->belongsTo(Student::class);
}

public function book(){
    return $this->belongsTo(Book::class);
}
}
