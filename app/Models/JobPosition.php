<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosition extends Model
{

    /** @use HasFactory<\Database\Factories\JobPositionFactory> */
    protected $fillable = ['title', 'updated_at', 'admin_created_id', 'admin_updated_id'];

    use HasFactory;

    public function employeeJobs(): HasMany
    {
        return $this->hasMany(EmployeeJob::class);
    }
}
