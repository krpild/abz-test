@extends('components.layout')

@section('title', 'Edit Position')

@section('css')
@stop

@section('content')
    <br>
    <h1 style="font-family: source sans pro">Create position</h1>
    <br>
    <div style="width: 50%; border-style: solid; border-width: 1px">
        <form id="update-form" method="POST" action="/positions/create/" style="margin: 2rem">
            @csrf
            <x-adminlte-input label="Name" id="title" name="title">
                <x-slot name="bottomSlot">
                    <div style="width: 100%; display: flex; justify-content: flex-end">
                        <span class="text-sm text-gray" id="letters">
                        </span>
                    </div>
                </x-slot>
            </x-adminlte-input>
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
    <form id="cancel" method="GET" action="/positions">
        @csrf
    </form>
@stop
@section('js')
    <script src="{{ asset('js/autocomplete.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            letterCount(document.getElementById("title"));
        })
        document.addEventListener('input', () => {
            letterCount(document.getElementById("title"));
        });
    </script>
@stop
