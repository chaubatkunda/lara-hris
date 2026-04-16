<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::query()->get();
        return view('employee.home', compact('employees'));
    }

    public function create()
    {
        return view('employee.create');
    }

    public function store(Request $request)
    {
    }

    public function show(Employee $employee)
    {
    }

    public function edit(Employee $employee)
    {
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return back()->with('status', 'Employee has been deleted');
    }

    public function active(Employee $employee)
    {
        $employee->update([
            'status' => 'active'
        ]);

        return back()->with('status', 'Employee Active Successfully');

    }

    public function update(Request $request, Employee $employee)
    {
    }

    public function inactive(Employee $employee)
    {
        $employee->update([
            'status' => 'inactive'
        ]);

        return back()->with('status', 'Employee Inactive Successfully');
    }
}
