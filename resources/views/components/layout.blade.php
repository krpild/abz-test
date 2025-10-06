@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Employees</h1>
@stop

@section('content')
    
    {{ $slot }}
    
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('vendor/livewire-powergrid/powergrid.css') }}">
@stop

@section('js')
    <script src="{{ asset('vendor/livewire-powergrid/powergrid.js') }}"></script>
@stop

