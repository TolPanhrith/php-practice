<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    @extends('Navbar')
        @section('content')
            <h1>Student List</h1>
            <h1>{{ $students['id'] }}</h1>
            <h1>{{ $students['name'] }}</h1>
            <h1>{{ $students['age'] }}</h1>
            <h1>{{ $students['grade'] }}</h1>
            <h1>{{ $score['php'] }}</h1>
            <h1>{{ $score['c++'] }}</h1>
            <h1>{{ $score['java'] }}</h1>
            <h1>{{ $score['laravel'] }}</h1>

        @endsection
</body>
</html>