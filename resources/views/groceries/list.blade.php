@php
    use App\Enums\TransactionType;
    use App\Models\GroceryProduct;
    use Carbon\Carbon;
    use Illuminate\Pagination\LengthAwarePaginator;
    /** @var LengthAwarePaginator $transactions */
@endphp

<div class="content-wrapper">
    {{--    <div class="pagination-wrapper">--}}
    {{--        {{ $transactions->links() }}--}}
    {{--    </div>--}}

    <div>
        Total : <span class="fw-bold">{{ formatAmount($total_price) }}€</span>
    </div>

    <table class="mt-2 table table-striped table-bordered align-middle">
        <thead>
            <tr>
                <th>
                    <a
                        href="#"
                        class="sort-list"
                        data-sort_col="name"
                        data-sort_dir={{ $sort_dir_name }}
                    >
                        Nom moche
                    </a>
                </th>

                <th style="width: 7rem">
                    <a
                        href="#"
                        class="sort-list"
                        data-sort_col="items_sum_price"
                        data-sort_dir={{ $sort_dir_sum_price }}
                    >
                        Total
                    </a>
                </th>

                <th>Marque</th>
                <th>Catégorie</th>
                <th>Description</th>
                <th>Fournisseur</th>
                <th style="width: 6rem"></th>
            </tr>
        </thead>

        <tbody>
            @php /** @var GroceryProduct $groc_product */ @endphp
            @forelse ($groceries as $groc_product)
                <tr>
                    <td>
                        <span title="{{ $groc_product->name }}">
                            {{
                                !empty($groc_product->pretty_name)
                                    ? $groc_product->pretty_name
                                    : $groc_product->name
                            }}
                        </span>
                    </td>

                    <td>{{ formatAmount($groc_product->items_sum_price) }}€</td>

                    <td>
                        @if (!empty($groc_product->brand))
                            {{ $groc_product->brand->name }}
                        @else
                            –
                        @endif
                    </td>

                    <td>
                        <a
                            href="javascript:void(0)"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-groc-categ-form"
                            data-item_id="{{ $groc_product->category->id }}"
                            data-url="{{ route('groceries_category_get', $groc_product->category->id) }}"
                            data-action="edit"
                            data-type="catégorie"
                            title="{{ $groc_product->category->name }}"
                        >
                            {{
                                !empty($groc_product->category->pretty_name)
                                    ? $groc_product->category->pretty_name
                                    : $groc_product->category->name
                            }}
                        </a>
                    </td>

                    <td>{{ $groc_product->description }}</td>
                    <td>{{ $groc_product->provider->name }}</td>

                    <td class="text-center">
                        <button
                            type="button"
                            class="btn btn-sm btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-groc-product-form"
                            data-item_id="{{ $groc_product->id }}"
                            data-url="{{ route('groceries_product_get', $groc_product->id) }}"
                            data-action="edit"
                            data-type="produit"
                        >
                            <i class="fas fa-pencil"></i>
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

@include('groceries.modal_groc_product_form')
@include('groceries.modal_groc_category_form')
