@extends('includes.layout')

@section('title') Courses @endsection

@section('vite_imports')
    @vite(['resources/js/transactions.js'])
@endsection

@section('content')
    <div id="transactions-container">
        <h1>Courses</h1>

        @include('groceries.filters')

        <div id="groceries-list-wrapper" class="mt-5 list-wrapper">
            @include('groceries.list')
        </div>
    </div>
@endsection
