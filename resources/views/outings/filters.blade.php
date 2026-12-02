@php use App\Enums\TransactionType; @endphp

<div class="d-flex justify-content-between align-items-center">
    <div
        id="benefs-filter-wrapper"
        class="filters-wrapper d-flex gap-3"
        data-url="{{ route('outings_filter') }}"
        data-target="#benef-list-wrapper"
    >
        <div class="filter-wrapper with-reset form-floating">
            <input
                id="goings-out-filter-going-out"
                type="text"
                name="going_out"
                class="form-control"
                size="30"
            />

            <label for="benef-filter-benef">Sortie</label>

            <button
                type="button"
                class="filter-reset d-none btn btn-sm btn-close-white"
                data-target="#goings-out-filter-going-out"
            >
                <i class="fas fa-xmark-circle"></i>
            </button>
        </div>

        <div class="filter-wrapper form-floating">
            <select id="going-out-filter-transac" name="with_transac" class="form-select" style="width: 130px">
                <option value="">Tout</option>
                <option value="true">Avec</option>
                <option value="false">Sans</option>
            </select>

            <label for="going-out-filter-transac">Transactions</label>
        </div>

        <div class="filter-wrapper form-floating">
            <select id="going-out-filter-label" name="label_id" class="select2">
                <option value=""></option>

                @foreach ($labels as $label)
                    <option value="{{ $label->id }}">{{ $label->appellation }}</option>
                @endforeach
            </select>

            <label for="going-out-filter-label">Label par défaut</label>
        </div>

        <div>
            <button type="button" class="ms-2 btn btn-sm btn-danger all-filter-reset">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</div>
