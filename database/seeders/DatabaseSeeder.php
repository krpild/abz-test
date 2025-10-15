<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\EmployeeJob;
use App\Models\JobPosition;
use App\Models\User;
use GuzzleHttp\Promise\Create;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    private int $subordinateCount;

    public function __construct()
    {
        $this->subordinateCount = (int) getenv('SUBORDINATES');
    }

    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::factory()->create([ //user who creates everything
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        JobPosition::factory(50)->create(
            [
                'admin_created_id' => $user->id,
                'admin_updated_id' => $user->id,
            ]
        );

        $this->seedFifthLayer($user);
        $this->seedFourthLayer($user);
        $this->seedThirdLayer($user);
        $this->seedSecondLayer($user);
        $this->seedFirstLayer($user);
    }



    private function seedFifthLayer(User $user)
    {
        $employee = Employee::factory()->create(
            [
                'level' => 5,
                'admin_created_id' => $user->id,
                'admin_updated_id' => $user->id,
            ]
        );

        EmployeeJob::factory()->create(
            [
                'employee_id' => $employee->id,
                'job_position_id' => JobPosition::inRandomOrder()->first()->id,
            ]
        );
    }

    private function seedFourthLayer(User $user)
    {
        $supervisor = Employee::where('level', 5)->get();
        $subordinates = Employee::factory($this->subordinateCount)->create(
            [
                'supervisor_id' => $supervisor->first()->id,
                'level' => 4,
                'admin_created_id' => $user->id,
                'admin_updated_id' => $user->id,
            ]
        );

        foreach ($subordinates as $subordinate) {
            EmployeeJob::factory()->create(
                [
                    'employee_id' => $subordinate->id,
                    'job_position_id' => JobPosition::inRandomOrder()->first()->id,
                ]
            );
        }
    }

    private function seedThirdLayer(User $user)
    {
        $supervisors = Employee::where('level', 4)->get();
        foreach ($supervisors as $supervisor) {
            $subordinates = Employee::factory($this->subordinateCount)->create(
                [
                    'supervisor_id' => $supervisor->id,
                    'level' => 3,
                    'admin_created_id' => $user->id,
                    'admin_updated_id' => $user->id,
                ]
            );

            foreach ($subordinates as $subordinate) {
                EmployeeJob::factory()->create(
                    [
                        'employee_id' => $subordinate->id,
                        'job_position_id' => JobPosition::inRandomOrder()->first()->id,
                    ]
                );
            }
        }
    }

    private function seedSecondLayer(User $user)
    {
        $supervisors = Employee::where('level', 3)->get();
        foreach ($supervisors as $supervisor) {
            $subordinates = Employee::factory($this->subordinateCount)->create(
                [
                    'supervisor_id' => $supervisor->id,
                    'level' => 2,
                    'admin_created_id' => $user->id,
                    'admin_updated_id' => $user->id,
                ]
            );

            foreach ($subordinates as $subordinate) {
                EmployeeJob::factory()->create(
                    [
                        'employee_id' => $subordinate->id,
                        'job_position_id' => JobPosition::inRandomOrder()->first()->id,
                    ]
                );
            }
        }
    }

    private function seedFirstLayer(User $user)
    {
        $supervisors = Employee::where('level', 2)->get();
        foreach ($supervisors as $supervisor) {
            $subordinates = Employee::factory($this->subordinateCount)->create(
                [
                    'supervisor_id' => $supervisor->id,
                    'level' => 1,
                    'admin_created_id' => $user->id,
                    'admin_updated_id' => $user->id,
                ]
            );

            foreach ($subordinates as $subordinate) {
                EmployeeJob::factory()->create(
                    [
                        'employee_id' => $subordinate->id,
                        'job_position_id' => JobPosition::inRandomOrder()->first()->id,
                    ]
                );
            }
        }
    }
}
