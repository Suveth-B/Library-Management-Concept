<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>
    <h1>Your Information</h1>
    <div>
        <form method="get" action="/search">
            from:<input type="date" name="from">
            To:<input type="date" name="to">
            <button type="submit">Search</button>
        </form>
    </div>
    <div>
        <table border="2">
            <tr>
                <th>Name</th>
                <th>BookName</th>
                <th>IssueDate</th>
                <th>ExpireDate</th>
                <th>Action</th>
            </tr>
            @foreach($issue as $issues)
            <tr>
                <td>{{$issues->student->name}}</td>
                <td>{{$issues->book->title}}</td>
                <td>{{$issues->issuedate}}</td>
                <td>{{$issues->expiredate}}</td>
                <td>
                    @if(!$issues->returndate)
                   <a href="/returnbook/{{ $issues->id }}">Return</a>
                  @else
              Returned
               @endif
                
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</center>
</body>
</html>