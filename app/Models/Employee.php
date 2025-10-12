<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Employee extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeFactory> */
    use HasFactory;

    protected $fillable = ['employee_job_id', 'name', 'salary', 'phone_number', 'email', 'employment_date', 'updated', 'created'];

    protected $with = ['employeeJob'];

    public function employeeJob(): HasOne
    {
        return $this->hasOne(EmployeeJob::class);
    }
}
