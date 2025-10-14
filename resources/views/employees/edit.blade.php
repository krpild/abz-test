@extends('components.layout')

@section('title', 'Edit Employee')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/autocomplete.css') }}">
    <link href="https://cdn.jsdelivr.net/gh/kartik-v/bootstrap-fileinput@5.5.0/css/fileinput.min.css" media="all"
        rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.min.css"
        crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
        crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('vendor/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">

@stop
@section('plugins.TempusDominusBs4', true)
@section('plugins.KrajeeFileinput', true)
@section('content')
    <br>
    <h1 style="font-family: source sans pro">Edit employee</h1>
    <br>
    <div style="width: 50%; border-style: solid; border-width: 1px">
        <form id="update-form" method="POST" action="/employees/edit/{{ $employee->id }}" style="margin: 2rem"
            autocomplete="off" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <x-adminlte-input-file-krajee name="photo" id="photo" label="Set Profile Picture" preset-mode="avatar"
                value="{{ asset('images/' . $employee->photo) }}" :config="[
                    'showUpload' => false,
                    'showRemove' => false,
                    'showUpload' => true,
                    'resizeImage' => true,
                    'browseIcon' => 'Browse',
                    'browse' => 'Browse',
                    'allowedFileExtensions' => ['jpg', 'png'],
                    'maxFileSize' => 5120,
                    'initialPreviewAsData' => true,
                    'initialPreview' => [asset('images/' . $employee->photo)],
                    'initialPreviewConfig' => [['caption' => $employee->photo]],
                    'initialPreviewShowDelete' => false,
                    'fileActionSettings' => [
                        'showUpload' => false,
                        'showZoom' => true,
                        'showDrag' => false,
                        'showRotate' => false,
                        'showDownload' => false,
                    ],
                ]" />
            @if ($employee->photo)
                <input type="hidden" name="avatar_existing" value="{{ $employee->photo }}">
            @endif
            <span id="photo-error" style="color: red"></span>
            <x-adminlte-input label="Name" id="name" name="name" value="{{ $employee->name }}">
                <x-slot name="bottomSlot" style="">
                    <div style="width: 100%; display: flex; justify-content: flex-end">
                        <span class="text-sm text-gray" id="letters">
                        </span>
                    </div>
                </x-slot>
            </x-adminlte-input>
            <x-adminlte-input type="tel" label="Phone number" id="phone_number" name="phone_number"
                pattern="^\+380\s?\(\d{2}\)\s?\d{3}\s?\d{2}\s?\d{2}$" value="{{ $employee->phone_number }}">
                <x-slot name="bottomSlot" style="">
                    <div style="width: 100%; display: flex; justify-content: flex-end">
                        <span class="text-sm text-gray">
                            Required format +380 (xx) XXX XX XX
                        </span>
                    </div>
                </x-slot>
            </x-adminlte-input>

            <x-adminlte-input label="Email" type="email" id="email" name="email" value="{{ $employee->email }}" />
            <x-adminlte-input label="Salary" id="salary" name="salary" value="{{ $employee->salary }}" />
            @php
                $employees = App\Models\Employee::without('employeeJob')->where('level', '>', $employee->level)->get();
                $employeeArray = [];
                foreach ($employees as $e) {
                    $employeeArray[] = $e->name;
                }
                $jobs = App\Models\JobPosition::all();
                $jobArray = [];
                foreach ($jobs as $job) {
                    $jobArray[$job->id] = $job->title;
                }
            @endphp
            <div class="autocomplete">
                <x-adminlte-input style="width: 100%" label="Supervisor" id="supervisor" name="supervisor"
                    :value="old('supervisor') ??
                        (App\Models\Employee::where('id', $employee->supervisor_id)->first()->name ?? '')" />
            </div>

            <x-adminlte-select label="Position" name="job_position_id" id="job_position_id">
                <x-adminlte-options :options="$jobArray" empty-option="Select an option..."
                    selected="{{ $employee->employeeJob->job_position_id }}" />
            </x-adminlte-select>
            @php
                $config = [
                    'format' => 'DD.MM.YY',
                ];
            @endphp
            <x-adminlte-input-date name="date" label="Date of employment" igroup-size="sm" :config="$config"
                :value="$employee->employment_date">
            </x-adminlte-input-date>

            <div style="display:flex; width: 100%;">
                <div class="mx-2" style="flex: 1;">
                    <b>Created at:</b> {{ date('d.m.y', strtotime($employee->created_at)) }}
                </div>
                <div class="mx-4" style="flex: 1;">
                    <b>Admin created ID:</b> {{ $employee->admin_created_id }}
                </div>
            </div>
            <br>
            <div style="display:flex; width: 100%;">
                <div class="mx-2" style="flex: 1;">
                    <b>Updated at:</b> {{ date('d.m.y', strtotime($employee->updated_at)) }}
                </div>
                <div class="mx-4" style="flex: 1;">
                    <b>Admin updated ID:</b> {{ $employee->admin_updated_id }}
                </div>
            </div>
            <br>
            <div style="display:flex; width: 100%; flex: 1; justify-content:flex-end">
                <div style="text-align: right">

                    <x-adminlte-button style="width: 150px" class="btn-flat" type="submit" theme="secondary" label="Cancel"
                        form="cancel" />
                    <x-adminlte-button style="width: 150px" class="btn-flat" type="submit" label="Submit" theme="primary"
                        label="Save" form="update-form" />
                </div>
            </div>
        </form>
    </div>
    <form id="cancel" method="GET" action="/employees">
        @csrf
    </form>
@stop

@section('js')
    <script src="{{ asset('js/autocomplete.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('vendor/moment/moment.min.js') }}"></script>
    <script src="{{ asset('vendor/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/gh/kartik-v/bootstrap-fileinput@5.5.0/js/plugins/buffer.min.js"
        type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/gh/kartik-v/bootstrap-fileinput@5.5.0/js/plugins/filetype.min.js"
        type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/gh/kartik-v/bootstrap-fileinput@5.5.0/js/plugins/piexif.min.js"
        type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/gh/kartik-v/bootstrap-fileinput@5.5.0/js/plugins/sortable.min.js"
        type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/gh/kartik-v/bootstrap-fileinput@5.5.0/js/fileinput.min.js"></script>
    <script>
        autocomplete(document.getElementById("supervisor"), @json($employeeArray));
        document.addEventListener('DOMContentLoaded', () => {
            letterCount(document.getElementById("name"));
        })
        document.addEventListener('input', () => {
            letterCount(document.getElementById("name"));
        });
        document.addEventListener('DOMContentLoaded', function() {
            const $input = $('#photo');
        });
    </script>
@stop
