<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EmployeeController::class, 'index'])
        ->name('employees.index');

Route::post('/employees', [EmployeeController::class, 'store'])
        ->name('employees.store');

Route::put('/employees/{id}', [EmployeeController::class, 'update'])
        ->name('employees.update');

Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])
        ->name('employees.destroy');
        
Route::get('/employees/export/pdf', [EmployeeController::class, 'exportPdf'])
        ->name('employees.export.pdf');

// Route::get('/employees/export/excel', [EmployeeController::class, 'exportExcel'])
//  		->name('employees.export.excel');

Route::get('/employees/export/csv', [EmployeeController::class, 'exportCsv'])
    ->name('employees.export.csv');