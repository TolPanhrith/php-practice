<?php

use App\Http\Controllers\controllerStudent;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return view('Navbar');
});

Route::get('/home', function(){
    return view('pages.HomePage');
});

Route::get('/about', function(){
    return view('pages.AboutPage');
});

Route::get('/contact', function(){
    return view('pages.ContactPage');
});

Route::get('/student', function () {
    $students = [
        'id'       => 101,
        'name'     => 'John',
        'age'      => 20,
        'grade'    => 'A',
        'major'    => 'CS',
    ];

    return view('Pages.Student', compact('students'));
});


Route::get('/employees', function () {
    $employees = [
        [
            'id' => 1,
            'name' => 'John Doe',
            'position' => 'Manager',
            'department' => 'Sales',
        ],
        [
            'id' => 2,
            'name' => 'Jane Smith',
            'position' => 'Developer',
            'department' => 'IT',
        ],
        [
            'id' => 3,
            'name' => 'Michael Johnson',
            'position' => 'Designer',
            'department' => 'Backend Developer',
        ],
        [
            'id' => 4,
            'name' => 'Emily Davis',
            'position' => 'Analyst',
            'department' => 'Mobile Developer',
        ],
    ];

    return view('Pages.Employee', compact('employees'));
});


Route::get('/switch',function(){
    return view('pages.Switch');
});

function products()
{
    return [
        [
            'id'    => 1,
            'img'   => 'https://i.pinimg.com/1200x/7d/92/56/7d92562c11c102068baf82a60bc892e8.jpg',
            'title' => 'Dress',
            'price' => 25.00,
        ],
        [
            'id'    => 2,
            'img'   => 'https://i.pinimg.com/1200x/58/fb/88/58fb88a57276bb9b40231e4655513a58.jpg',
            'title' => 'Chinese',
            'price' => 27.50,
        ],
        [
            'id'    => 3,
            'img'   => 'https://i.pinimg.com/736x/dd/de/14/ddde149b1134c4387cd174a99b8d2e31.jpg',
            'title' => 'Shoes',
            'price' => 30.00,
        ],
        [
            'id'    => 4,
            'img'   => 'https://i.pinimg.com/736x/ee/70/57/ee70579d760d3dd4a9c75d5bdeffc61a.jpg',
            'title' => 'Shoes',
            'price' => 32.00,
        ],
    ];
}

Route:: get('/products', function(){
    $products = products();
    return view('product.products', compact('products'));
});


Route::get('/detail/{id}',function($id){
    $products = products();
    $product = collect($products)->firstWhere('id',$id);
    return view('product.detailProduct', compact('product'));
});


//route with controller 
Route::get('/students',[controllerStudent::class, 'index']);