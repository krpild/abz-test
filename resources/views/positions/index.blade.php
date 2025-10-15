@extends('components.layout')
@section('title', 'Positions')
@section('css')
    <link rel="stylesheet" href="{{ asset('vendor/livewire-powergrid/powergrid.css') }}">

@stop
@section('content')
    <br>
    <div style="display:flex; width: 100%;">
        <div class="mx-2" style="flex: 1;">
            <h1>Positions</h1>
        </div>
        <div class="mx-4" style="flex: 1; text-align:right">
            <form action="positions/create" method="GET">
                <x-adminlte-button type="submit" theme="secondary" label="Add job" />
            </form>
        </div>
    </div>
    <br>

    @livewire('job-position-table')
    <x-adminlte-modal id="modalMin" title="Minimal">
        <div id="delete-name">

        </div>
        <x-slot name="footerSlot">
            <x-adminlte-button label="Cancel" data-dismiss="modal" />
            <form method="POST" action="" id="delete-job">
                @csrf
                @method('DELETE')
                <x-adminlte-button type="submit" theme="danger" label="Delete" />
            </form>
        </x-slot>
    </x-adminlte-modal>
@stop
@section('js')
    <script src="{{ asset('vendor/livewire-powergrid/powergrid.js') }}"></script>
    <script>
        document.addEventListener('confirm-delete', event => {
            document.getElementById("delete-name").innerHTML = "Are you sure you want to delete position " + event.detail[1] + "?";
            document.getElementById("delete-job").action = "positions/delete/" + event.detail[0];
        })
    </script>

@stop