@php
    use App\Models\GroceryBrand;
    use App\Models\GroceryCategory;
    use App\Models\GroceryProvider;
    use Carbon\Carbon;
@endphp

<div
    id="groceries-filter-wrapper"
    class="filters-wrapper d-flex gap-3"
    data-url="{{ route('groceries_filter') }}"
    data-target="#groceries-tabs-wrapper"
>
    <div class="form-floating">
        <select id="groc-filter-provider" name="provider_id" class="form-select">
            <option value="">Tous</option>

            @php /** @var GroceryProvider $provider */ @endphp
            @foreach($providers as $provider)
                <option value="{{ $provider->id }}">
                    {{ $provider->name }}
                </option>
            @endforeach
        </select>

        <label for="groc-filter-provider">Fournisseur</label>
    </div>

    <div class="form-floating">
        <select id="groc-filter-category" name="category_id" class="select2">
            <option value="">Tous</option>

            @php /** @var GroceryCategory $category */ @endphp
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{
                        !empty($category->pretty_name)
                            ? $category->pretty_name
                            : $category->name
                     }}
                </option>
            @endforeach
        </select>

        <label for="groc-filter-type">Catégorie</label>
    </div>

    <div class="form-floating">
        <select id="groc-filter-brand" name="brand_id" class="select2">
            <option value="">Tous</option>

            @php /** @var GroceryBrand $brand */ @endphp
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}">
                    {{
                        !empty($brand->pretty_name)
                            ? $brand->pretty_name
                            : $brand->name
                     }}
                </option>
            @endforeach
        </select>

        <label for="groc-filter-type">Marques</label>
    </div>

    <div class="filter-wrapper with-reset form-floating">
        <input
            id="groc-filter-name"
            type="text"
            name="product_name"
            class="form-control"
            size="30"
        />

        <label for="groc-filter-name">Nom</label>

        <button
            type="button"
            class="filter-reset d-none btn btn-sm btn-close-white"
            data-target="#groc-filter-name"
        >
            <i class="fas fa-xmark-circle"></i>
        </button>
    </div>

    <div class="form-floating">
        <input
            type="month"
            name="month"
            class="form-control"
            min="{{ Carbon::parse($first_date->ordered_at)->startOfMonth()->format('Y-m') }}"
            max="{{ Carbon::now()->format('Y-m') }}"
            value="{{ Carbon::now()->format('Y-m') }}"
            data-default_value="{{ Carbon::now()->format('Y-m') }}"
            autocomplete="off"
        />

        <label for="groc-filter-month">Mois</label>
    </div>

    <div>
        <button type="button" class="btn btn-sm btn-danger all-filter-reset">
            <i class="fas fa-trash"></i>
        </button>
    </div>
</div>
