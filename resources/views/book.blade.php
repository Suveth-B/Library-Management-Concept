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
        <h1>ADD BOOK</h1>
        <div>
    <form action="/addbook" method="post">
        @csrf
        BookName:<input type="text" name="title" placeholder="Enter Your BookName"><br><br>
        <button type="submit">AddBook</button>
    </form>
</div>
   </center>
</body>
</html>