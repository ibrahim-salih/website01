<!DOCTYPE html>
<html>
<head>
    <title>{{ $mailData['title'] }} </title>
</head>
<body>
    <h1>{{ $mailData['title'] }}</h1>
    <p>{{ $mailData['body'] }}</p>
    <p>{{__('admin/header.hi')}} / {{ $data['name'] }}</p>
    <p>{{ $mailData['body'] }}  :-
    <br>{{ $mailData['password'] }}
</body>
</html>
