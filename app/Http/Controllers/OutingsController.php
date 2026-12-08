<?php

namespace App\Http\Controllers;

use App\Enums\AmountSign;
use App\Enums\SortDirection;
use App\Enums\TransactionType;
use App\Models\Beneficiary;
use App\Models\Category;
use App\Models\Outing;
use App\Models\OutingItem;
use App\Models\Label;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class OutingsController extends Controller
{
    /**
     * index
     *
     * @return View
     */
    public function index(): View
    {
        $now = Carbon::now();

        return view('outings.index', [
            'outings' => Outing::getList(),
            'outings_items' => OutingItem::getList(),
            'labels' => Label::getDropdownList(),
            'first_date' => OutingItem::getFirstDate(),
            'total_amount' => OutingItem::getTotalAmount(),
            'sort_dir_items_date' => SortDirection::asc,
            'sort_dir_items_amount' => SortDirection::desc,
            'sort_dir_outings_amount' => SortDirection::desc,
            'sort_dir_outings_name' => SortDirection::asc,
        ]);
    }

    public function filter(Request $request)
    {
        // @TODO: Ajouter des règles de validation
        return view('outings.tabs', [
            'outings' => Outing::getList($request->input('filters')),
            'outings_items' => OutingItem::getList($request->input('filters')),
            'first_date' => OutingItem::getFirstDate(),
            'total_amount' => OutingItem::getTotalAmount(),
            'sort_dir_items_date' => $this->getSortDir($request, SortDirection::asc),
            'sort_dir_items_amount' => $this->getSortDir($request, SortDirection::desc),
        ]);
    }

    public function getItem(int $id)
    {
        return response()->json(['item' => OutingItem::getOne($id)]);
    }

    public function getTransactions(Request $request)
    {
        $data = $request->validate([
            'occurred_at' => ['required', 'date'],
            'beneficiary_name' => ['nullable', 'max:255'],
        ]);

        $filters = [
            'sign' => AmountSign::negative->value,
            'date_start' => Carbon::parse($data['occurred_at'])->clone(),
            'date_end' => Carbon::parse($data['occurred_at'])->addDays(3),
        ];

        $transactions = Transaction::getSearchList($filters);
        $transactions_formatted = [];

        foreach ($transactions as $transaction) {
            $transactions_formatted[] = [
                'id' => $transaction->id,
                'occurred_at' => $transaction->occurred_at->format('d/m/Y'),
                'amount' => formatAmount($transaction->amount) . '€',
                'benef_name' => !empty($transaction->beneficiary->pretty_name)
                    ? $transaction->beneficiary->pretty_name
                    : $transaction->beneficiary->raw_name,
            ];
        }

        return response()->json([
            'results' => $transactions_formatted,
        ]);
    }

    /**
     * @throws Throwable
     */
    public function storeItem(Request $request)
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:' . OutingItem::class],
            'occurred_at' => ['required', 'date'],
            'outings.*' => Rule::forEach(function () {
                return [
                    Rule::exists(Outing::class, 'id'),
                ];
            }),
            'outings' => ['nullable', 'exists:' . Outing::class . ',id'],
            'transactions.*' => Rule::forEach(function () {
                return [
                    Rule::exists(Transaction::class, 'id'),
                ];
            }),
            'transactions' => ['nullable', 'exists:' . Transaction::class . ',id'],
            'description' => ['nullable', 'max:255'],
        ]);

        if (!empty($data['id'])) {
            $outing_id = $data['id'];
            $item = OutingItem::find($data['id']);
            $item->occurred_at = trim($data['occurred_at']);
            $item->description = trim($data['description']) ?? null;

            $item->outings()->detach();

            if (!empty($data['outings'])) {
                $item->outings()->attach($data['outings']);
            }

            $item->transactions()->detach();

            if (!empty($data['transactions'])) {
                $item->transactions()->attach($data['transactions']);
            }

            $item->save();
        } else {
            $item = OutingItem::create([
                'occurred_at' => $data['occurred_at'],
                'description' => $data['description'] ?? null,
            ]);

            if (!empty($data['outings'])) {
                $item->outings()->attach($data['outings']);
            }

            if (!empty($data['transactions'])) {
                $item->transactions()->attach($data['transactions']);
            }

            $item->save();
            $outing_id = $item->id;
        }

        return response()->json([
            'updated' => $outing_id,
            'view' => view('outings.list', [
                'outings_items' => OutingItem::getList(),
                'first_date' => OutingItem::getFirstDate(),
                'total_amount' => OutingItem::getTotalAmount(),
                'sort_dir_items_date' => SortDirection::asc,
                'sort_dir_items_amount' => SortDirection::desc,
            ])->render(),
        ]);
    }

    /**
     * @throws Throwable
     */
    public function deleteItem(int $item_id)
    {
        \validator(\request()->route()->parameters(), [
            'id' => ['required', 'integer', 'exists:' . OutingItem::class],
        ])->validate();

        return response()->json([
            'deleted' => OutingItem::where('id', $item_id)->delete(),
            'view' => view('outings.list', [
                'outings_items' => OutingItem::getList(),
                'first_date' => OutingItem::getFirstDate(),
                'total_amount' => OutingItem::getTotalAmount(),
                'sort_dir_items_date' => SortDirection::asc,
                'sort_dir_items_amount' => SortDirection::desc,
            ])->render(),
        ]);
    }

    /**
     * bulkStore
     *
     * @param Request $request
     * @return JsonResponse
     * @throws Throwable
     */
    public function bulkStoreItems(Request $request): JsonResponse
    {
        $data = $request->validate([
            'item_ids.*' => Rule::forEach(function ($value, string $attribute) {
                return [
                    Rule::exists(OutingItem::class, 'id'),
                ];
            }),
            'occurred_at' => ['nullable', 'date'],
        ]);

        $nb_updated = 0;

        if (!empty($data['occurred_at'])) {
            $update_data['occurred_at'] = $data['occurred_at'];
        }

        if (!empty($update_data)) {
            $nb_updated = Outing::whereIn('id', $data['item_ids'])
                ->update($update_data);
        }

        if (empty($nb_updated)) {
            return response()->json(['message' => 'Rien à mettre à jour'], 426);
        }

        return response()->json([
            'updated' => $nb_updated,
            'view' => view('outings.list', [
                'outings_items' => OutingItem::getList(),
                'first_date' => OutingItem::getFirstDate(),
                'total_amount' => OutingItem::getTotalAmount(),
                'sort_dir_items_date' => SortDirection::asc,
                'sort_dir_items_amount' => SortDirection::desc,
            ])->render(),
        ]);
    }

    /**
     * @throws Throwable
     */
    public function bulkDeleteItems(Request $request)
    {
        $data = $request->validate([
            'item_ids.*' => Rule::forEach(function () {
                return [
                    Rule::exists(Outing::class, 'id'),
                ];
            }),
        ]);

        return response()->json([
            'deleted' => Outing::whereIn('id', $data['item_ids'])->delete(),
            'view' => view('outings.list', [
                'outings_items' => OutingItem::getList(),
                'first_date' => OutingItem::getFirstDate(),
                'total_amount' => OutingItem::getTotalAmount(),
                'sort_dir_items_date' => SortDirection::asc,
                'sort_dir_items_amount' => SortDirection::desc,
            ])->render()
        ]);
    }

    public function getAllOutings()
    {
        return response()->json(['results' => Outing::query()
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get()
        ]);
    }

    public function getOuting(int $id)
    {
        return response()->json(['item' => Outing::getOne($id)]);
    }

    /**
     * store
     *
     * @param Request $request
     * @return JsonResponse
     * @throws Throwable
     */
    public function storeOuting(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:' . Outing::class],
            'name' => ['required', 'max:255'],
            'amount' => ['required', 'decimal:2'],
            'labels.*' => Rule::forEach(function () {
                return [
                    Rule::exists(Label::class, 'id'),
                ];
            }),
            'labels' => ['nullable', 'exists:' . Label::class . ',id'],
            'description' => ['nullable', 'max:255'],
        ]);

        if (!empty($data['id'])) {
            $outing_id = $data['id'];
            $outing = Outing::find($data['id']);
            $outing->name = trim($data['name']);
            $outing->amount = $data['amount'];
            $outing->description = $data['description'] ?? null;

            $outing->labels()->detach();

            if (!empty($data['labels'])) {
                $outing->labels()->attach($data['labels']);
            }

            $outing->save();
        } else {
            $outing = Outing::create([
                'name' => trim($data['name']),
                'amount' => $data['amount'],
                'description' => $data['description'] ?? null,
            ]);

            if (!empty($data['labels'])) {
                $outing->labels()->attach($data['labels']);
            }

            $outing_id = $outing->id;
        }

        return response()->json([
            'updated' => $outing_id,
            'view' => view('outings.handle', [
                'outings' => Outing::getList($request->input('filters')),
                'sort_dir_outings_name' => $this->getSortDir($request, SortDirection::asc),
                'sort_dir_outings_amount' => $this->getSortDir($request, SortDirection::desc),
            ])->render(),
        ]);
    }

    /**
     * @throws Throwable
     */
    public function deleteOuting(int $outing_id)
    {
        \validator(\request()->route()->parameters(), [
            'id' => ['required', 'integer', 'exists:' . Outing::class],
        ])->validate();

        return response()->json([
            'deleted' => Outing::where('id', $outing_id)->delete(),
            'view' => view('outings.handle', [
                'outings' => Outing::getList(),
                'sort_dir_outings_name' => SortDirection::asc,
                'sort_dir_outings_amount' => SortDirection::desc,
            ])->render(),
        ]);
    }

    /**
     * bulkStore
     *
     * @param Request $request
     * @return JsonResponse
     * @throws Throwable
     */
    public function bulkStoreOutings(Request $request): JsonResponse
    {
        $data = $request->validate([
            'item_ids.*' => Rule::forEach(function ($value, string $attribute) {
                return [
                    Rule::exists(Outing::class, 'id'),
                ];
            }),
            'amount' => ['nullable', 'decimal:2'],
            'labels.*' => Rule::forEach(function () {
                return [
                    Rule::exists(Label::class, 'id'),
                ];
            }),
            'labels' => ['nullable', 'exists:' . Label::class . ',id'],
        ]);

        $nb_updated = 0;

        if (!empty($data['amount'])) {
            $update_data['amount'] = $data['amount'];
        }

        if (!empty($update_data)) {
            $nb_updated = Outing::whereIn('id', $data['item_ids'])
                ->update($update_data);
        }

        if (!empty($data['labels'])) {
            $outings = Outing::findMany($data['item_ids']);
            $nb_updated = $outings->count();

            $outings->each(function ($outing) use ($data) {
                $outing->labels()->detach($data['labels']);
                $outing->labels()->attach($data['labels']);
                $outing->save();
            });
        }

        if (empty($nb_updated)) {
            return response()->json(['message' => 'Rien à mettre à jour'], 426);
        }

        return response()->json([
            'updated' => $nb_updated,
            'view' => view('outings.handle', [
                'outings' => Outing::getList(),
                'sort_dir_outings_name' => SortDirection::asc,
                'sort_dir_outings_amount' => SortDirection::desc,
            ])->render(),
        ]);
    }

    /**
     * @throws Throwable
     */
    public function bulkDeleteOutings(Request $request)
    {
        $data = $request->validate([
            'item_ids.*' => Rule::forEach(function () {
                return [
                    Rule::exists(Outing::class, 'id'),
                ];
            }),
        ]);

        return response()->json([
            'deleted' => Outing::whereIn('id', $data['item_ids'])->delete(),
            'view' => view('outings.handle', [
                'outings' => Outing::getList(),
                'sort_dir_outings_name' => SortDirection::asc,
                'sort_dir_outings_amount' => SortDirection::desc,
            ])->render()
        ]);
    }
}
