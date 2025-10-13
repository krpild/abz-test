<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index()
    {
        return view('employees.index');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', ['employee' => $employee]);
    }

    public function create()
    {
        return view('employees.create');
    }

    public function destroy(Employee $employee)
    {
        $employee->employeeJob()->delete(); //add check later
        $employee->delete();

        return redirect('/employees');
    }

    public function store() 
    {
        return redirect('/employees');
    }

    public function update(Employee $employee)
    {
        //I got confused reading my own method, so don't mind the comments
        //validate
        request()->validate([
            'name' => 'required|min:2|max:256',
            'email' => ['required', Rule::email()
                ->preventSpoofing()],
            'job_position_id' => ['required'],
            'date' => ['required', Rule::date()->format('d.m.y')],
            'phone_number' => ['required', 'regex:/^\+[0-9]{3}\ \([0-9]{2}\)\ [0-9]{3}\ [0-9]{2}\ [0-9]{2}/u']
        ]);

        //Find job corresponding with employee
        $employeeJob = DB::table('employee_jobs')
            ->where('employee_id', $employee->id)
            ->firstOrFail();


        if ($employeeJob) { // check if employee has a job associated with them

            if ($employeeJob->job_position_id != request('job_position_id')) { //if job_position ids don't match, delete and create new instance

                DB::table('employee_jobs')->delete($employeeJob->id);

                EmployeeJob::create([
                    'employee_id' => $employee->id,
                    'job_position_id' => request('job_position_id')
                ]);
            }
        } else { // if no corresponding job found create new employee job association

            $employeeJob = EmployeeJob::create([
                'employee_id' => $employee->id,
                'job_position_id' => request('job_position_id')
            ]);
        }

        $employee->update([
            'name' => request('name'),
            'phone_number' => request('phone_number'),
            'job_position_id' => $employeeJob->id,
            'email' => request('email'),
            'salary' => request('salary')
        ]);

        return redirect('/employees');
    }
}
