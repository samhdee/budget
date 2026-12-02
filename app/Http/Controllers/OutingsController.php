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
            'sort_dir_item_name' => SortDirection::asc,
            'sort_dir_items_amount' => SortDirection::desc,
            'sort_dir_outings_amount' => SortDirection::desc,
            'sort_dir_going_out_name' => SortDirection::asc,
        ]);
    }

    public function filter(Request $request)
    {
        // @TODO: Ajouter des règles de validation
        return view('outings.tabs', [
            'outings' => Outing::getList(),
            'outings_items' => OutingItem::getList(),
            'labels' => Label::getDropdownList(),
            'first_date' => OutingItem::getFirstDate(),
            'total_amount' => OutingItem::getTotalAmount(),
            'sort_dir_item_name' => $this->getSortDir($request, SortDirection::asc),
            'sort_dir_amount' => $this->getSortDir($request, SortDirection::desc),
            'sort_dir_outing_name' => $this->getSortDir($request, SortDirection::asc),
        ]);
    }

    public function get(int $id)
    {
        return response()->json(['item' => Outing::getOne($id)]);
    }

    /**
     * store
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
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

        return response()->json(['updated' => $outing_id]);
    }

    public function getItem(int $id)
    {
        return response()->json(['item' => OutingItem::getOne($id)]);
    }

    public function storeItem(Request $request)
    {

    }

    public function delete(int $transac_id)
    {
        \validator(\request()->route()->parameters(), [
            'id' => ['required', 'integer', 'exists:' . Transaction::class],
        ])->validate();

        return response()->json(['deleted' => Transaction::where('id', $transac_id)->delete()]);
    }

    public function bulkDelete(Request $request)
    {
        $data = $request->validate([
            'item_ids.*' => Rule::forEach(function () {
                return [
                    Rule::exists(Transaction::class, 'id'),
                ];
            }),
        ]);

        return response()->json(['deleted' => Transaction::whereIn('id', $data['item_ids'])->delete()]);
    }
}
