<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    // Employee List
    public function index()
    {
        return response()->json(
            Employee::latest()->get()
        );
    }

    // Add Employee
    public function store(Request $request)
    {
        $employee = Employee::create($request->all());

        return response()->json([
            'message' => 'Employee Added',
            'employee' => $employee
        ]);
    }

    // Single Employee
    public function show($id)
    {
        return response()->json(
            Employee::findOrFail($id)
        );
    }

    // Update Employee
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $employee->update($request->all());

        return response()->json([
            'message' => 'Employee Updated'
        ]);
    }

    // Delete Employee
    public function destroy($id)
    {
        Employee::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Employee Deleted'
        ]);
    }
}
