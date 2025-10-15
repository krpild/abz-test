<?php

namespace App\Livewire;

use App\Models\JobPosition;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class JobPositionTable extends PowerGridComponent
{
    public string $tableName = 'job-position-table-gflhkw-table';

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
        return JobPosition::query();
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('title')
            ->add('updated_at') 
            ->add('updated_at_formatted',
                fn($job) =>
                $job->updated_at ? $job->updated_at->format('d.m.y') : null
            );
    }

    public function columns(): array
    {
        return [
            Column::make('Position', 'title')
                ->sortable()
                ->searchable(),

            Column::make('Updated at', 'updated_at_formatted', 'updated_at')
                ->sortable()
                ->searchable(),

            Column::action('Action')
        ];
    }

    public function filters(): array
    {
        return [];
    }


    public function actions(JobPosition $row): array
    {
        return [
            Button::add('edit')
                ->id('edit-' . $row->id)
                ->slot('Edit')
                ->class('btn btn-sm btn-primary mx-1')
                ->route('job-edit', ['jobPosition' => $row->id]),
            Button::add('Delete')
                ->id('delete-' . $row->id)
                ->slot('Delete')
                ->class('btn btn-sm btn-danger mx-1')
                ->attributes(['data-target' => '#modalMin', 'data-toggle' => 'modal'])
                ->dispatch('confirm-delete', [$row->id, $row->title])
        ];
    }
}
