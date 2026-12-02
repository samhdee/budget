@extends('includes.layout')

@section('title')
    Courses
@endsection

@section('vite_imports')
    @vite(['resources/js/outings.js'])
@endsection

@section('content')
    <div id="outings-container">
        <h1>Sorties</h1>

        @include('outings.filters')

        <div id="goings_out-tabs-wrapper">
            @include('outings.tabs')
        </div>

        @include('outings.modal_form')
    </div>
@endsection
