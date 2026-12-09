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
                <th style="width: 5rem;">
                    <a
                        href="#"
                        class="sort-list"
                        data-sort_col="label"
                        data-sort_dir={{ $sort_dir_items_date }}
                    >
                        Date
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

                <th>Trajet(s)</th>
                <th>Transaction(s)</th>
                <th>Description</th>
                <th style="width: 6rem"></th>
            </tr>
        </thead>

        <tbody>
            @php /** @var GroceryProduct $outing_item */ @endphp
            @forelse ($outings_items as $outing_item)
                <tr>
                    <td>{{ Carbon::parse($outing_item->occurred_at)->format('d/m/Y') }}</td>
                    <td>{{ formatAmount($outing_item->transactions_sum_amount - $outing_item->outings_sum_amount) }}€</td>

                    <td>
                        @if (!empty($outing_item->outings))
                            <ul>
                                @foreach ($outing_item->outings as $outing)
                                    <li>{{ $outing->name }} - {{ $outing->amount }}€</li>
                                @endforeach
                            </ul>
                        @endif
                    </td>

                    <td>
                        @if (!empty($outing_item->transactions))
                            <ul>
                                @foreach ($outing_item->transactions as $transaction)
                                    <li>{{ $transaction->beneficiary->getName() }} : {{ $transaction->amount }}€</li>
                                @endforeach
                            </ul>
                        @endif
                    </td>

                    <td>{{ $outing_item->description }}</td>

                    <td class="text-center">
                        <button
                            type="button"
                            class="btn btn-sm btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-outing-item-form"
                            data-item_id="{{ $outing_item->id }}"
                            data-url="{{ route('outings_item_get', $outing_item->id) }}"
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
                            data-list="#outings-list-wrapper"
                        >
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted fst-italic">
                        <i class="fa-solid fa-ban me-1"></i> Aucun résultat
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
