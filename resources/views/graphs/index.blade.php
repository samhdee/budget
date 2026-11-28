@php
    use Carbon\Carbon;
    use Carbon\CarbonPeriod;
@endphp

@extends('includes.layout')

@section('title')
    Graphiques
@endsection

@section('vite_imports')
    @vite(['resources/js/graphs.js'])
@endsection

@section('content')
    <div id="dashboard-wrapper">
        <h1>Graphiques</h1>

        @php
            $now = Carbon::now();
        @endphp

        <div class="filters-wrapper d-flex gap-2">
            <div class="month-select form-floating">
                <input
                    id="transac-date-select"
                    type="month"
                    name="month"
                    class="form-control"
                    min="{{ Carbon::parse($first_date->occurred_at)->startOfMonth()->format('Y-m') }}"
                    max="{{ $now->format('Y-m') }}"
                    value="{{ $now->format('Y-m') }}"
                    data-default_value="{{ $now->format('Y-m') }}"
                />

                <label for="transac-filter-month">Mois</label>
            </div>

            <div>
                <button type="button" class="btn btn-sm btn-danger all-filter-reset">
                    <i class="fas fa-rotate-left"></i>
                </button>
            </div>
        </div>

        <div id="graphs-global-wrapper" class="mt-4">
            @include('graphs.graphs')
        </div>
    </div>
@endsection
