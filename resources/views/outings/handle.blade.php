@php
    use App\Enums\TransactionType;
    use App\Models\GroceryProduct;
    use Carbon\Carbon;
    use Illuminate\Pagination\LengthAwarePaginator;
    /** @var LengthAwarePaginator $transactions */
@endphp

<div class="content-wrapper">
    <div class="d-flex justify-content-end align-items-end">
        <div>
            <button
                type="button"
                class="btn btn-sm btn-success"
                data-bs-toggle="modal"
                data-bs-target="#modal-outing-form"
                data-action="create"
                data-type="sortie"
            >
                <i class="fas fa-plus-circle"></i> Créer
            </button>
        </div>
    </div>

    <div class="d-flex justify-content-end align-items-end">
        <div class="d-none mt-4 bulk-action-wrapper">
            <button
                type="button"
                class="btn btn-sm btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modal-outing-bulk-form"
                data-action="bulk"
            >
                <i class="fas fa-pencil"></i>
            </button>

            <button
                type="button"
                class="ms-1 btn btn-sm btn-danger"
                data-bs-toggle="modal"
                data-bs-target="#modal-outings-bulk-delete-form"
            >
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>

    <table class="mt-2 table table-striped table-bordered align-middle">
        <thead>
            <tr>
                <th style="width: 2rem;">
                    <input type="checkbox" class="form-check bulk-select-all" />
                </th>

                <th>
                    <a
                        href="#"
                        class="sort-list"
                        data-sort_col="name"
                        data-sort_dir={{ $sort_dir_outings_name }}
                    >
                        Nom
                    </a>
                </th>

                <th style="width: 7rem">
                    <a
                        href="#"
                        class="sort-list"
                        data-sort_col="items_sum_price"
                        data-sort_dir={{ $sort_dir_outings_amount }}
                    >
                        Montant
                    </a>
                </th>

                <th>Label(s)</th>
                <th>Description</th>
                <th style="width: 6rem"></th>
            </tr>
        </thead>

        <tbody>
            @php /** @var GroceryProduct $outing */ @endphp
            @forelse ($outings as $outing)
                <tr>
                    <td>
                        <input type="checkbox" class="form-check bulk-select" data-item_id="{{ $outing->id }}"/>
                    </td>

                    <td>{{ $outing->name }}</td>
                    <td>{{ formatAmount($outing->amount) }}€</td>

                    <td>
                        @foreach($outing->labels as $label)
                            <span class="badge text-bg-info">{{ $label->appellation }}</span>
                        @endforeach
                    </td>

                    <td>{{ $outing->description }}</td>

                    <td class="text-center">
                        <button
                            type="button"
                            class="btn btn-sm btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-groc-product-form"
                            data-item_id="{{ $outing->id }}"
                            data-url="{{ route('outings_get', $outing->id) }}"
                            data-action="edit"
                            data-type="produit"
                        >
                            <i class="fas fa-pencil"></i>
                        </button>

                        <button
                            type="button"
                            class="ms-1 btn btn-sm btn-danger btn-action confirm-before-action"
                            data-url="{{ route('outings_delete', $outing->id) }}"
                            data-message="Supprimer cette sortie ?"
                            data-list="#outings-handle-wrapper"
                        >
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted fst-italic">
                        <i class="fa-solid fa-ban me-1"></i> Aucun résultat
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
