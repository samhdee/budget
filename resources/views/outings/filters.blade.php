@php
    use App\Enums\TransactionType;
    use Carbon\Carbon;
@endphp

<div class="d-flex justify-content-between align-items-center">
    <div
        id="outings-filter-wrapper"
        class="filters-wrapper d-flex gap-3"
        data-url="{{ route('outings_filter') }}"
        data-target="#outings-list-wrapper"
    >
        <div class="filter-wrapper form-floating">
            <select id="outings-filter-id" name="outing_id" class="form-select">
                <option value=""></option>

                @foreach ($outings as $outing)
                    <option value="{{ $outing->id }}">
                        {{ $outing->name }}
                    </option>
                @endforeach
            </select>

            <label for="outings-filter-id">Sortie</label>
        </div>

        <div class="filter-wrapper form-floating">
            <select id="outings-filter-label" name="label_id" class="select2">
                <option value=""></option>

                @foreach ($labels as $label)
                    <option value="{{ $label->id }}">{{ $label->appellation }}</option>
                @endforeach
            </select>

            <label for="outings-filter-label">Label par défaut</label>
        </div>

        <div class="form-floating">
            <input
                type="month"
                name="month"
                class="form-control"
                min="{{ !empty($first_date->occurred_at)
                    ? Carbon::parse($first_date->occurred_at)->startOfMonth()->format('Y-m')
                    : ''
                }}"
                max="{{ Carbon::now()->format('Y-m') }}"
                value="{{ Carbon::now()->format('Y-m') }}"
                data-default_value="{{ Carbon::now()->format('Y-m') }}"
            />

            <label for="transac-filter-month">Mois</label>
        </div>

        <div>
            <button type="button" class="ms-2 btn btn-sm btn-danger all-filter-reset">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</div>
