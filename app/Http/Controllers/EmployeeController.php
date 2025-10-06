<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index() {
        return view('employees');
    }

    public function edit(Employee $employee) {
        return view('employee-edit', ['employee' => $employee]);
    }

    public function create() {
        return view('employee-create');
    }
}
