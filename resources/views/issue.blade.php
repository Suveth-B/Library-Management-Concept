<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     @if(session('success'))
    <script>
        alert("{{session('success')}}");
    </script>
    @endif
     @if(session('error'))
    <script>
        alert("{{session('error')}}");
    </script>
    @endif
    <center>
    <h1>Issue Book</h1>
    <div>
        <form action="/issuebook" method="post">
                @csrf
                 <select name="student_id">
            @foreach(\App\Models\Student::all() as $stud)
                <option value="{{$stud->id}}">{{$stud->name}}</option>
              @endforeach
               </select><br><br>
              
             
              <select name="book_id">
                 @foreach(\App\Models\Book::all() as $b)
                <option value="{{$b->id}}">{{$b->title}}</option>
                   @endforeach
             </select><br><br>
           
             <button type="submit">IssueBook</button>
        </form>
    </div>
</center>
</body>
</html>