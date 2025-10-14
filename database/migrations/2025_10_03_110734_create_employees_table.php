<?php

use App\Models\Employee;
use App\Models\EmployeeJob;
use App\Models\JobPosition;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('photo');
            $table->string('name');
            $table->string('phone_number');
            $table->string('email');
            $table->float('salary');
            $table->string('employment_date');
            $table->foreignIdFor(Employee::class, 'supervisor_id')
            ->nullable();
            $table->integer('level')
            ->nullable();
            $table->foreignIdFor(User::class, 'admin_created_id')
            ->constrained();
            $table->foreignIdFor(User::class, 'admin_updated_id')
            ->constrained();
            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
