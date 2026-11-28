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

class GoalsController extends Controller
{

    public function index()
    {
        return view('goals.index', $this->getIndexData());
    }

    public function filter(Request $request)
    {
        return view('goals.tabs', $this->getIndexData($request->input('filters')));
    }

    private function getIndexData(array $filters = [])
    {
        $date_start = !empty($filters['date_start'])
            ? $filters['date_start'] . '-01'
            : Carbon::now()->startOfMonth()->format('Y-m-d');

        $date_end = !empty($filters['date_start'])
            ? Carbon::parse($date_start)->endOfMonth()->format('Y-m-d')
            : Carbon::now()->endOfMonth()->format('Y-m-d');

        return [
            'expanses' => Transaction::getList(
                [
                    'sign' => AmountSign::negative->value,
                    'date_start' => $date_start,
                    'date_end' => $date_end,
                ],
                false
            ),
            'revenus' => Transaction::getList(
                [
                    'sign' => AmountSign::positive->value,
                    'date_start' => $date_start,
                    'date_end' => $date_end,
                ],
                false
            ),
            'categories' => Category::getDropdownList(),
            'labels' => Label::getList(),
            'first_date' => Transaction::getFirstDate(),
            'current_month' => !empty($filters['date_start'])
                ? Carbon::createFromFormat('Y-m-d', $filters['date_start'] . '-01')
                : Carbon::now()
        ];
    }
}
