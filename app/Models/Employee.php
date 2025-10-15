<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Employee extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeFactory> */
    use HasFactory;



    protected $fillable = ['employee_job_id', 'name', 'salary', 'phone_number', 'email', 'employment_date', 'updated', 'created', 'level', 'admin_updated_id', 'admin_created_id', 'supervisor_id', 'photo'];

    protected $with = ['employeeJob'];

    public function employeeJob(): HasOne
    {
        return $this->hasOne(EmployeeJob::class);
    }

    public function nullTitle(): string
    {
        return $this->title ?? '';
    }
}
