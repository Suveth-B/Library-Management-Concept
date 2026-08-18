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
    <center>
        <h1>ADD STUDENT IN LIBRARY MANAGEMENT</h1>
        <div>
    <form action="/addstudent" method="post">
        @csrf
        Name:<input type="text" name="name" placeholder="Enter Your Name"><br><br>
        Email:<input type="email" name="email" placeholder="Enter Your Email"><br><br>
        <button type="submit">AddStudent</button>
    </form>
</div>
   </center>
</body>
</html>