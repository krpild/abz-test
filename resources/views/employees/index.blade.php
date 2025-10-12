@extends('components.layout')
@section('title', 'Employees')

@section('content')
    @livewire('employee-table')
    <x-adminlte-modal id="modalMin" title="Minimal">
        <div id="delete-name"> 

        </div>
            <x-slot name="footerSlot">
                <x-adminlte-button label="Cancel" data-dismiss="modal"/>
                <form method="POST" action="" id="delete-user">
                    @csrf
                    @method('DELETE')
                    <x-adminlte-button type="submit" theme="danger" label="Delete"/>
                </form>
            </x-slot>
    </x-adminlte-modal>
@stop
