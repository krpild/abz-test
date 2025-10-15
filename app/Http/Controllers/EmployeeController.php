<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;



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
        $employeeJob = $employee->employeeJob;
        if ($employeeJob) {
            $employeeJob->delete();
        }
        $employeeId = $employee->id;
        $employeeLevel = $employee->level;
        $count = Employee::where('level', $employeeLevel)->count();
        if ($count > 1) {
            $employee->delete();

            if ($employeeLevel  < 5 && $employeeLevel  > 1) {
                $subordinates = Employee::where('supervisor_id', $employeeId)->get();
                $newSupervisor = Employee::where('level', $employeeLevel)->inRandomOrder()->first();

                foreach ($subordinates as $subordinate) {
                    $subordinate->update(['supervisor_id' => $newSupervisor->id]);
                }
            }
        }


        return redirect('/employees');
    }

    public function store()
    {
        request()->validate([
            'name' => 'required|min:2|max:256',
            'email' => ['required', Rule::email()
                ->preventSpoofing()],
            'job_position_id' => ['required'],
            'date' => ['required', Rule::date()->format('d.m.y')],
            'phone_number' => ['required', 'regex:/^\+[0-9]{3}\ \([0-9]{2}\)\ [0-9]{3}\ [0-9]{2}\ [0-9]{2}/u'],
            'salary' => ['required', 'decimal:0,2', 'min:0', 'max:500000']
        ]);

        request()->validate(['photo' => 'required|image|max:5120|dimensions:min_width=300,min_height=300',]);
        $image = request()->file('photo');
        $img = Image::read($image)->orient()->resizeCanvas(300, 300);
        $imageName = Str::random() . '.jpg';
        $img->save(public_path('images/' . $imageName), 80);

        $supervisor = Employee::where('name', request('supervisor'))->first();

        if (!$supervisor) {

            throw ValidationException::withMessages(
                ['supervisor' => 'No such person exists.']
            );
        }

        $employee = Employee::create([
            'photo' => $imageName,
            'name' => request('name'),
            'phone_number' => request('phone_number'),
            'email' => request('email'),
            'salary' => request('salary'),
            'level' => $supervisor->level - 1,
            'supervisor_id' => $supervisor->id ?? null,
            'admin_updated_id' => Auth::id(),
            'admin_created_id' => Auth::id(),
            'employment_date' => request('date')
        ]);

        $employeeJob = EmployeeJob::create([
            'employee_id' => $employee->id,
            'job_position_id' => request('job_position_id')
        ]);

        $employee->update([
            'job_position_id' => $employeeJob->id,
        ]);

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
            'phone_number' => ['required', 'regex:/^\+[0-9]{3}\ \([0-9]{2}\)\ [0-9]{3}\ [0-9]{2}\ [0-9]{2}/u'],
            'salary' => ['required', 'decimal:0,2', 'min:0', 'max:500000']
        ]);

        $imageName = "";

        if (request('avatar_existing') && !request('photo')) {
            $imageName = request('avatar_existing');
        } else {
            request()->validate(['photo' => 'required|image|max:5120|dimensions:min_width=300,min_height=300',]);
            $image = request()->file('photo');
            $img = Image::read($image)->orient()->resizeCanvas(300, 300);
            $imageName = Str::random() . '.jpg';
            $img->save(public_path('images/' . $imageName), 80);
        }

        $supervisor = Employee::where('name', request('supervisor'))->first();

        if (!$supervisor) {
            if ($employee->level < 5) {
                throw ValidationException::withMessages(
                    ['supervisor' => 'No such person exists.']
                );
            }
        }

        if ($supervisor && $supervisor->level <= $employee->level) {
            throw ValidationException::withMessages(
                ['supervisor' => 'Supervisor must be higher in the hierarchy.']
            );
        }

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
            'photo' => $imageName,
            'name' => request('name'),
            'phone_number' => request('phone_number'),
            'job_position_id' => $employeeJob->id,
            'email' => request('email'),
            'salary' => request('salary'),
            'supervisor_id' => $supervisor->id ?? null,
            'admin_updated_id' => Auth::id(),
            'employment_date' => request('date')
        ]);

        return redirect('/employees');
    }
}
