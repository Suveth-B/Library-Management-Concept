<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Book;
use App\Models\Issue;

class UserController extends Controller
{
    public function addstudent(Request $request){
       Student::create([
        'name'=>$request->name,
         'email'=>$request->email
       ]);
       return back()->with('success',"Student Added in Library");
    }

    public function addbook(Request $request){
         Book::create([
        'title'=>$request->title,
       ]);
       return back()->with('success',"Book Added");
    }

    public function issuebook(Request $request){
      $studentid=$request->student_id;
      $bookid=$request->book_id;
       $count=Issue::where('student_id',$studentid)->whereNull('returndate')->count();
       if($count>=3){
         return back()->with('error',"Add Only Three Books!!!!");
       }
       $book=Book::find($bookid);
       if(!$book->isavailable){
        return back()->with('error',"Book is Already Taken!!!!");
       }
       Issue::create([
        'student_id'=>$studentid,
        'book_id'=>$bookid,
        'issuedate'=>now(),
        'expiredate'=>now()->addDays(14),
       ]);
       
     $book->isavailable=false;
     $book->save();
     return back()->with('success',"Book Issued Successfully");
    }



    public function returnbook($id){
      $issue=Issue::find($id);
      if(!$issue){
        return back()->with('error',"Book is not Available");
      }
      $issue->returndate=now();
      $issue->save();

      $book = Book::find($issue->book_id);
    if ($book) {
        $book->isavailable = true;
        $book->save();
    }
     return redirect('/return'); 
    }


    public function search(Request $request){
      $from=$request->from;
      $to=$request->to;
       if ($from && $to) {
        $issue =Issue::whereBetween('issuedate', [$from, $to])->get();
    } else {
        $issue = Issue::all();
    }
    return view('return', compact('issue'));
    }

    public function view(){
      $issue=Issue::all();
      return view('return', compact('issue'));
    }
}
