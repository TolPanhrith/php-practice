<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
</head>
<body>
    @extends('Navbar')
    @section('content')

    @php
        $grade = 'C';
        $a = 20;
        $b = 30;
        $c = 10;
    @endphp

    @switch($grade)
        @case('A')
            <h1>You got grade A</h1>
            @break
        @case('B')
            <h1>You got grade B</h1>
            @break
        @case('C')
            <h1>You got grade C</h1>
            @break
        @default
    @endswitch

    @if($a > $b && $a > $c)
        <h1>Max is A</h1>
    @elseif($b > $a && $b > $c)
        <h1>Max is B</h1>
    @else
        <h1>Max is C</h1>
    @endif
    
    @endsection
</body>
</html>