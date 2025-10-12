@extends('adminlte::page')

@section('content_header')
    <h1>Employees</h1>
@stop

@section('content')
    
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('vendor/livewire-powergrid/powergrid.css') }}">

@stop

@section('js')
    <script src="{{ asset('vendor/livewire-powergrid/powergrid.js') }}"></script>
    <script>
        document.addEventListener('confirm-delete', event => {
            document.getElementById("delete-name").innerHTML = "Are you sure you want to delete employee " + event.detail[1] + "?";
            document.getElementById("delete-user").action = "delete/" + event.detail[0];
        })
    </script>

@stop
