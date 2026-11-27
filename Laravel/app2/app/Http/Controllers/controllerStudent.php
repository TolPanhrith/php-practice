<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class controllerStudent extends Controller
{
    //
    function index(){
    $students = [
        "id" => 101,
        "name" => "John",
        "age" => 20,
        "grade" => "A" ,
    ];
    $score = [
        "c++" => 80,
        "php" => 90,
        "java" => 70,
        "laravel" => 100
    ];
    return view('student.students', compact('students', 'score'));
}
}
