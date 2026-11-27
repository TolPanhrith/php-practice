<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    function index()
    {
        $employees = Employee::orderby('id', 'desc')->get();

        return view('dashboard', compact('employees'));
    }


    function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string',
            'gender' => 'required|string',
            'position' => 'required|string',
            'salary' => 'required|numeric',
            'status' => 'required|string',
        ]);


        Employee::create($validate);


        return redirect()
    ->route('employees.index')
    ->with('success', 'Create employee successfully!');
    }

    function update(Request $request, $id){
    $validate = $request->validate([
        'name' => 'required|string',
        'gender' => 'required|string',
        'position' => 'required|string',
        'salary' => 'required|numeric',
        'status' => 'required|string',
    ]);

    $employee = Employee::findOrFiald($id);

    $employee->update($validate);
    return redirect()
    ->route('employees.index')
    ->with('success', 'updated employees successfully!');
}
}