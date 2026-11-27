<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<style>
.container{
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.cart{
    background-color: rgb(224, 223, 223);
    padding: 10px;
    height: 450px;
    width: 350px;
}
.cart .img{
    height: 70%;
    cursor: pointer;
}
.cart .img img{
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.cart .text{
    font-size: 22px;
    padding: 10px;
    line-height: 35px;
}
</style>
<body>
@extends('Navbar')
@section('content')
    <div class="container">
        <div class="cart">
            <div class="img">
                <img src="{{ $product['img'] }}" alt="">
            </div>
            <div class="text">
                <p class="title">{{ $product['title'] }}</p>
                <p class="price">{{ $product['price'] }}</p>
            </div>
        </div>
    </div>
@endsection
</body>
</html>