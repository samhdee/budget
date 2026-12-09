@extends('includes.layout')

@section('title')
    Sorties
@endsection

@section('vite_imports')
    @vite(['resources/scss/outings.scss', 'resources/js/outings.js'])
@endsection

@section('content')
    <div id="outings-container">
        <h1>Sorties</h1>

        <div id="outings-tabs-wrapper">
            @include('outings.tabs')
        </div>

        @include('outings.modal_outing_item_form')
        @include('outings.modal_outing_form')
        @include('outings.modal_bulk_delete_outing_form')
        @include('outings.modal_bulk_outing_form')
    </div>
@endsection
