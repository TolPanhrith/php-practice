<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EmployeeController::class, 'index'])
    ->name('employees.index');

Route::post('/employees',[Employeecontroller::class, 'store'])
    ->name('employees.store');

Route::post('/employees/{id}',[EmployeeController::class,'update'])
    ->name('employees.update');