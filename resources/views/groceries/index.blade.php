@extends('includes.layout')

@section('title') Courses @endsection

@section('vite_imports')
    @vite(['resources/js/groceries.js'])
@endsection

@section('content')
    <div id="groceries-container">
        <h1>Courses</h1>

        @include('groceries.filters')

        <div id="groceries-tabs-wrapper">
            @include('groceries.tabs')
        </div>
    </div>
@endsection
