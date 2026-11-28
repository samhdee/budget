<?php

namespace App\Http\Controllers;

use App\Enums\AmountSign;
use App\Models\Beneficiary;
use App\Models\Category;
use App\Models\Label;
use App\Models\TransacRecurringPattern;
use App\Models\Transaction;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class ComparisonsController extends Controller
{
    public function index()
    {
        return view('comparisons.index', $this->getIndexData());
    }

    public function filter(Request $request)
    {
        return view('comparisons.comparisons', $this->getIndexData($request->input('filters')));
    }

    private function getIndexData(array $filters = [])
    {
        $now = Carbon::now();
        $date_start = $now->clone()->startOfMonth()->format('Y-m-d');
        $date_end = $now->clone()->endOfMonth()->format('Y-m-d');

        $previous_month = !empty($filters['date_compare'])
            ? Carbon::parse($filters['date_compare'])
            : $now->clone()->subMonth();
        $previous_month_start = $previous_month->clone()->startOfMonth()->format('Y-m-d');
        $previous_month_end = $previous_month->clone()->endOfMonth()->format('Y-m-d');

        return [
            'expanses' => Transaction::getList(
                [
                    'sign' => AmountSign::negative->value,
                    'date_start' => $date_start,
                    'date_end' => $date_end,
                ],
                false
            ),
            'previous_month_expanses' => Transaction::getList(
                [
                    'sign' => AmountSign::negative->value,
                    'date_start' => $previous_month_start,
                    'date_end' => $previous_month_end,
                ],
                false
            ),
            'categories' => Category::getDropdownList(),
            'labels' => Label::getList(),
            'first_date' => Transaction::getFirstDate(),
            'date_compare' => !empty($filters['date_compare']) ? $filters['date_compare'] : $previous_month->format('Y-m'),
        ];
    }
}
