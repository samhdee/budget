<?php

namespace App\Http\Controllers;

use App\Enums\AmountSign;
use App\Enums\SortDirection;
use App\Enums\TransactionType;
use App\Models\Beneficiary;
use App\Models\Category;
use App\Models\GroceryBrand;
use App\Models\GroceryCategory;
use App\Models\GroceryOrder;
use App\Models\GroceryProduct;
use App\Models\GroceryProvider;
use App\Models\Label;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GroceriesController extends Controller
{
    /**
     * index
     *
     * @return View
     */
    public function index(): View
    {
        $now = Carbon::now();

        return view('groceries.index', [
            'groceries' => GroceryProduct::getList(['month' => $now]),
            'providers' => GroceryProvider::getDropdownList(),
            'categories' => GroceryCategory::getDropdownList(),
            'brands' => GroceryBrand::getDropdownList(),
            'first_date' => GroceryOrder::getFirstDate(),
            'total_price' => GroceryProduct::getTotalPrice(['month' => $now]),
            'sort_dir_name' => SortDirection::desc,
            'sort_dir_sum_price' => SortDirection::asc,
        ]);
    }

    public function filter(Request $request)
    {
        $filters = $request->input('filters');

        if (
            !empty($filters)
            && !empty($filters['month'])
            && is_string($filters['month'])
        ) {
            $filters['month'] = Carbon::parse($filters['month']);
        }

        // @TODO: Ajouter des règles de validation
        return view('groceries.tabs', [
            'groceries' => GroceryProduct::getList($filters, $request->input('sort')),
            'providers' => GroceryProvider::getDropdownList(),
            'categories' => GroceryCategory::getDropdownList(),
            'first_date' => GroceryOrder::getFirstDate(),
            'total_price' => GroceryProduct::getTotalPrice($filters),
            'sort_dir_name' => $this->getSortDir($request, SortDirection::desc),
            'sort_dir_sum_price' => $this->getSortDir($request, SortDirection::asc),
        ]);
    }

    public function get(int $id)
    {
        return response()->json(['item' => GroceryProduct::getOne($id)]);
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
            'id' => ['integer', 'exists:' . GroceryProduct::class],
            'pretty_name' => ['nullable', 'max:255'],
            'grocery_category_id' => ['exists:' . GroceryCategory::class . ',id'],
            'description' => ['nullable', 'max:255'],
        ]);

        $groc_product = GroceryProduct::find($data['id']);
        $groc_product->pretty_name = !empty($data['pretty_name']) ? trim($data['pretty_name']) : null;
        $groc_product->grocery_category_id = $data['grocery_category_id'];
        $groc_product->description = !empty($data['description']) ? trim($data['description']) : null;
        $groc_product->save();

        return response()->json(['updated' => $groc_product->id]);
    }

    public function getCategory(int $id)
    {
        return response()->json(['item' => GroceryCategory::getOne($id)]);
    }

    /**
     * store
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function storeCategory(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['integer', 'exists:' . GroceryCategory::class],
            'pretty_name' => ['nullable', 'max:255'],
            'description' => ['nullable', 'max:255'],
        ]);

        $groc_product = GroceryCategory::find($data['id']);
        $groc_product->pretty_name = !empty($data['pretty_name']) ? trim($data['pretty_name']) : null;
        $groc_product->description = !empty($data['description']) ? trim($data['description']) : null;
        $groc_product->save();

        return response()->json(['updated' => $groc_product->id]);
    }

    /**
     * bulkStore
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function bulkStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'item_ids.*' => Rule::forEach(function ($value, string $attribute) {
                return [
                    Rule::exists(Transaction::class, 'id'),
                ];
            }),
            'pretty_name' => ['nullable', 'max:255'],
            'grocery_category_id' => ['exists:' . GroceryCategory::class . ',id'],
            'description' => ['nullable', 'max:255'],
        ]);

        $nb_updated = 0;

        if (!empty($data['type'])) {
            $update_data['type'] = $data['type'];
        }

        if (!empty($data['category_id'])) {
            $update_data['category_id'] = $data['category_id'];
        }

        if (!empty($data['beneficiary_id'])) {
            $update_data['beneficiary_id'] = $data['beneficiary_id'];
        }

        if (!empty($update_data)) {
            $nb_updated = Transaction::whereIn('id', $data['item_ids'])
                ->update($update_data);
        }

        if (!empty($data['labels'])) {
            $labels = Label::findMany($data['labels']);

            foreach ($labels as $label) {
                $nb_updated ++;
                $label->transactions()->attach($data['item_ids']);
                $label->save();
            }
        }

        if (empty($nb_updated)) {
            return response()->json(['message' => 'Rien à mettre à jour'], 426);
        }

        return response()->json(['updated' => $nb_updated]);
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
