<?php

namespace App\Http\Controllers;

use App\Models\EmployeeJob;
use App\Models\JobPosition;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class JobPositionController extends Controller
{
    public function index()
    {
        return view('positions.index');
    }

    public function create() {
        return view('positions.create');
    }

     public function store() {
        request()->validate([
            'title' => 'required|min:2|max:256'
        ]);

        JobPosition::create([
            'title' => request('title'),
            'admin_created_id' => Auth::id(),
            'admin_updated_id' => Auth::id(),
        ]);
        
        return redirect('/positions');
    }

    public function edit(JobPosition $jobPosition)
    {
        return view('positions.edit', ['jobposition' => $jobPosition]);
    }

    public function destroy(JobPosition $jobPosition) {
        EmployeeJob::where('job_position_id', $jobPosition->id)->delete();
        $jobPosition->delete();
        return redirect('/positions');
    }

    public function update(JobPosition $jobPosition)
    {
        request()->validate([
            'title' => 'required|min:2|max:256'
        ]);

        $jobPosition->update([
            'title' => request('title'),
            'admin_updated_id' => Auth::id(),
        ]);

        return redirect('/positions');
    }
}
