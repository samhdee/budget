@php
    use App\Enums\TransactionType;
    use App\Models\GroceryProduct;
    use Carbon\Carbon;
    use Illuminate\Pagination\LengthAwarePaginator;
    /** @var LengthAwarePaginator $transactions */
@endphp

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-end">
        <div>
            Total : <span class="fw-bold">{{ formatAmount($total_amount) }}€</span>
        </div>

        <div>
            <button
                type="button"
                class="btn btn-sm btn-success"
                data-bs-toggle="modal"
                data-bs-target="#modal-outing-item-form"
                data-action="create"
                data-type="sortie"
            >
                <i class="fas fa-plus-circle"></i> Créer
            </button>
        </div>
    </div>

    <table class="mt-2 table table-striped table-bordered align-middle">
        <thead>
        <tr>
            <th>
                <a
                    href="#"
                    class="sort-list"
                    data-sort_col="label"
                    data-sort_dir={{ $sort_dir_items_name }}
                >
                    Nom
                </a>
            </th>

            <th style="width: 7rem">
                <a
                    href="#"
                    class="sort-list"
                    data-sort_col="amount"
                    data-sort_dir={{ $sort_dir_items_amount }}
                >
                    Total
                </a>
            </th>

            <th>Sortie</th>
            <th style="width: 6rem"></th>
        </tr>
        </thead>

        <tbody>
            @php /** @var GroceryProduct $outing_item */ @endphp
            @forelse ($outings_items as $outing_item)
                <tr>
                    <td>
                        <span title="{{ $outing_item->name }}">
                            {{
                                !empty($outing_item->pretty_name)
                                    ? $outing_item->pretty_name
                                    : $outing_item->name
                            }}
                        </span>
                    </td>

                    <td>{{ formatAmount($outing_item->items_sum_price) }}€</td>

                    <td>
                        @if (!empty($outing_item->brand))
                            {{ $outing_item->brand->name }}
                        @else
                            –
                        @endif
                    </td>

                    <td>
                        <a
                            href="javascript:void(0)"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-groc-categ-form"
                            data-item_id="{{ $outing_item->category->id }}"
                            data-url="{{ route('groceries_category_get', $outing_item->category->id) }}"
                            data-action="edit"
                            data-type="catégorie"
                            title="{{ $outing_item->category->name }}"
                        >
                            {{
                                !empty($outing_item->category->pretty_name)
                                    ? $outing_item->category->pretty_name
                                    : $outing_item->category->name
                            }}
                        </a>
                    </td>

                    <td>{{ $outing_item->description }}</td>
                    <td>{{ $outing_item->provider->name }}</td>

                    <td class="text-center">
                        <button
                            type="button"
                            class="btn btn-sm btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-groc-product-form"
                            data-item_id="{{ $outing_item->id }}"
                            data-url="{{ route('groceries_product_get', $outing_item->id) }}"
                            data-action="edit"
                            data-type="produit"
                        >
                            <i class="fas fa-pencil"></i>
                        </button>

                        <button
                            type="button"
                            class="ms-1 btn btn-sm btn-danger btn-action confirm-before-action"
                            data-url="{{ route('outings_item_delete', $outing_item->id) }}"
                            data-message="Supprimer cet item ?"
                        >
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted fst-italic">
                        <i class="fa-solid fa-ban me-1"></i> Aucun résultat
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
