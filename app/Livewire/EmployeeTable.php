<?php

namespace App\Livewire;

use App\Models\Employee;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class EmployeeTable extends PowerGridComponent
{
    public string $tableName = 'employee-table-fvmplf-table';

    public function setUp(): array
    {
        return [
            PowerGrid::header()
                ->showSearchInput()
                ->withoutLoading(),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
        ];
    }

    public function datasource(): Builder
    {
        $query = Employee::query()
            ->with(['employeeJob.jobPosition']);

        if ($this->sortField === 'title') {
            $direction = $this->sortDirection === 'asc' ? 'ASC' : 'DESC';
            $query->leftJoin('employee_jobs', 'employee_jobs.employee_id', '=', 'employees.id')
                ->leftJoin('job_positions', 'job_positions.id', '=', 'employee_jobs.job_position_id')
                ->orderByRaw("CASE WHEN job_positions.title IS NULL THEN 1 ELSE 0 END, job_positions.title {$direction}")
                ->select('employees.*');
        }

        return $query;
    }

    public function relationSearch(): array
    {
        return [
            'employeeJob.jobPosition' => ['title']
        ];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('photo', fn($employee) => '<img src="' . asset("images/{$employee->photo}") . '" 
          alt="photo"
          style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">')
            ->add('title', fn($employee) => e($employee->employeeJob->jobPosition->title ?? 'No job assigned'))
            ->add('name')
            ->add('salary', fn($employee) => e("$" . number_format($employee->salary, 2)))
            ->add('phone_number')
            ->add('email')
            ->add('employment_date')
            ->add('created_at');
    }

    public function columns(): array
    {
        return [
            Column::make('Photo', 'photo'),

            Column::make('Name', 'name')
                ->sortable()
                ->searchable(),

            Column::make('Title', 'title')
                ->sortable()
                ->searchable(),

            Column::make('Date of employment', 'employment_date')
                ->sortable()
                ->searchable(),

            Column::make('Phone number', 'phone_number')
                ->sortable()
                ->searchable(),

            Column::make('Email', 'email')
                ->sortable()
                ->searchable(),

            Column::make('Salary', 'salary')
                ->sortable()
                ->searchable(),

            Column::action('Action'),
        ];
    }

    public function filters(): array
    {
        return [];
    }

    public function actions(Employee $row): array
    {
        return [
            Button::add('edit')
                ->id('edit-' . $row->id)
                ->slot('Edit')
                ->class('btn btn-sm btn-primary mx-1')
                ->route('employee-edit', ['employee' => $row->id]),
            Button::add('Delete')
                ->id('delete-' . $row->id)
                ->slot('Delete')
                ->class('btn btn-sm btn-danger mx-1')
                ->attributes(['data-target' => '#modalMin', 'data-toggle' => 'modal'])
                ->dispatch('confirm-delete', [$row->id, $row->name])
        ];
    }
}
