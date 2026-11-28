@php
    use Carbon\Carbon;
    use Carbon\CarbonPeriod;
@endphp

@extends('includes.layout')

@section('title')
    Comparaisons
@endsection

@section('vite_imports')
    @vite(['resources/js/comparisons.js'])
@endsection

@section('content')
    <div id="dashboard-wrapper">
        <h1>Comparaisons</h1>

        @php
            $now = Carbon::now();
        @endphp

        <div class="d-flex gap-2 align-items-center">
            <div>Comparer avec :</div>

            <div class="month-select form-floating">
                <input
                    id="transac-date-select"
                    type="month"
                    name="month"
                    class="form-control"
                    min="{{ Carbon::parse($first_date->occurred_at)->startOfMonth()->format('Y-m') }}"
                    max="{{ $now->clone()->subMonth()->format('Y-m') }}"
                    value="{{ $now->clone()->subMonth()->format('Y-m') }}"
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

        <div id="comparisons-global-wrapper" class="mt-4">
            @include('comparisons.comparisons')
        </div>
    </div>
@endsection
