<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class EmployeeController extends Controller
{

    //
    // function index(){
    //     $employees = Employee::orderby('id', 'desc')->paginate(5)->withQueryString();// select * from
    //     return view('dashboard', compact('employees'));
    // }

    function index(Request $request) {
    $employees = Employee::query();
    
    if ($request->filled('search')) {
        $employees->where('name', 'like', '%'.$request->search.'%');
    }
    
    if ($request->filled('position')) {
        //column //value
        $employees->where('position', $request->position);
    }
    
    if ($request->filled('status')) {
        $employees->where('status', $request->status);
    }

    $employees = $employees->orderBy('id', 'desc')->paginate(5)->withQueryString(); // select * from
    return view('dashboard', compact('employees'));
}

    function store(Request $request){
        $validate  = $request->validate([
            'name' => 'required|string',
            'gender' => 'required|string',
            'position' => 'required|string',
            'salary' => 'required|numeric',
            'status' => 'required|string',
        ]);

        Employee::create($validate);  // insert into table employee
    
        return redirect()
        ->route('employees.index')
        ->with('success', 'create employees successfully!');
    }

    function update(Request $request, $id){
        $validate  = $request->validate([
            'name' => 'required|string',
            'gender' => 'required|string',
            'position' => 'required|string',
            'salary' => 'required|numeric',
            'status' => 'required|string',
        ]);

        $employee = Employee::findOrfail($id);
    
        $employee->update($validate);
        return redirect()
        ->route('employees.index')
        ->with('success', 'updated employees successfully!');
    }

    function destroy($id){

         $employee = Employee::findOrfail($id);
         $employee->delete();
         
          return redirect()
        ->route('employees.index')
        ->with('success', 'deleted employees successfully!');
    }

    public function exportPdf()
    {
        $employees = Employee::orderBy('id', 'desc')->get();

        $pdf = Pdf::loadView('pdf',compact('employees'))->setPaper('a4', 'portrait'); //portrait
        // $pdf = Pdf::loadView('pdf',compact('employees'))->setPaper('a4', 'landscape'); //landscape

        return $pdf->download('employees.pdf');
    }

    //to CSV FILE 
    public function exportCsv()
{
    $employees = Employee::orderBy('id', 'desc')->get();

    $filename = 'employees.csv';

    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="' . $filename . '"',
    ];

    $columns = [
        'ID',
        'Full Name',
        'Gender',
        'Position',
        'Salary',
        'Status',
    ];

    $callback = function () use ($employees, $columns) {
        $file = fopen('php://output', 'w');

        // Header row
        fputcsv($file, $columns);

        // Employee rows
        foreach ($employees as $employee) {
            fputcsv($file, [
                $employee->id,
                $employee->name,
                $employee->gender,
                $employee->position,
                $employee->salary,
                $employee->status,
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

}

