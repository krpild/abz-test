@extends('components.layout')

@section('title', 'Edit Position')

@section('css')
@stop

@section('content')
    <br>
    <h1 style="font-family: source sans pro">Edit position</h1>
    <br>
    <div style="width: 50%; border-style: solid; border-width: 1px">
        <form id="update-form" method="POST" action="/positions/edit/{{ $jobposition->id }}" style="margin: 2rem">
            @csrf
            @method('PATCH')

            <x-adminlte-input label="Name" id="title" name="title" value="{{ $jobposition->title }}">
                <x-slot name="bottomSlot" style="">
                    <div style="width: 100%; display: flex; justify-content: flex-end">
                        <span class="text-sm text-gray" id="letters">
                        </span>
                    </div>
                </x-slot>
            </x-adminlte-input>

            <div style="display:flex; width: 100%;">
                <div class="mx-2" style="flex: 1;">
                    <b>Created at:</b> {{ date('d.m.y', strtotime($jobposition->created_at)) }}
                </div>
                <div class="mx-4" style="flex: 1;">
                    <b>Admin created ID:</b> {{ $jobposition->admin_created_id }}
                </div>
            </div>
            <br>
            <div style="display:flex; width: 100%;">
                <div class="mx-2" style="flex: 1;">
                    <b>Updated at:</b> {{ date('d.m.y', strtotime($jobposition->updated_at)) }}
                </div>
                <div class="mx-4" style="flex: 1;">
                    <b>Admin updated ID:</b> {{ $jobposition->admin_updated_id }}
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
