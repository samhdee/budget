@php
    use Carbon\Carbon;
    use Carbon\CarbonPeriod;
@endphp

@extends('includes.layout')

@section('title')
    Dashboard
@endsection

@section('vite_imports')
    @vite(['resources/scss/dashboard.scss', 'resources/js/dashboard.js'])
@endsection

@section('content')
    <div id="dashboard-wrapper">
        <h1>Dashboard</h1>

        @php
            $now = Carbon::now();
            $period = CarbonPeriod::create(
                Carbon::parse($first_date->occurred_at)->startOfMonth()->format('Y-m-d'),
                '1 month',
                $now->format('Y-m-d')
            );
        @endphp

        <select id="transac-date-select" class="form-select" style="width: 130px">
            @foreach ($period as $month)
                <option
                    value="{{ $month->format('Y-m') }}"
                    @if ($month->format('m/Y') === $now->format('m/Y'))
                        selected="selected"
                    @endif
                >
                    {{ $month->format('m/Y') }}
                </option>
            @endforeach
        </select>

        <div id="transac-global-wrapper">
            <ul id="goals-tabs" class="mt-4 nav nav-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button
                        id="charges-tab"
                        class="nav-link active"
                        data-bs-toggle="tab"
                        data-bs-target="#charges-tab-pane"
                        type="button"
                        role="tab"
                        aria-controls="charges-tab-pane"
                        aria-selected="true"
                    >
                        Charges
                    </button>
                </li>

                <li class="nav-item" role="presentation">
                    <button
                        id="leasures-tab"
                        class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#leasures-tab-pane"
                        type="button"
                        role="tab"
                        aria-controls="leasures-tab-pane"
                        aria-selected="false"
                    >
                        Loisirs
                    </button>
                </li>
            </ul>

            <div id="recurrences-tab-content" class="tab-content">
                <div
                    id="charges-tab-pane"
                    class="tab-pane fade container show active"
                    role="tabpanel"
                    aria-labelledby="charges-tab"
                    tabindex="0"
                >
                    <div id="general-wrapper" class="mt-5 list-wrapper">
                        @include('goals.charges')

                        <hr class="my-5" />

                        @include('goals.charges-graphs')
                    </div>
                </div>

                <div
                    id="leasures-tab-pane"
                    class="tab-pane fade container"
                    role="tabpanel"
                    aria-labelledby="leasures-tab"
                    tabindex="0"
                >
                    <div class="mt-4">
                        @include('goals.leasures')

                        <hr class="my-5" />

                        @include('goals.leasures-graphs')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
