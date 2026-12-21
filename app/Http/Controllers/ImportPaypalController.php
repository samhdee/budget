<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Models\Beneficiary;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Storage;
use Throwable;

class ImportPaypalController extends Controller
{
    private const int COL_PAYPAL_DATE = 0;
    private const int COL_PAYPAL_TIME = 1;
    private const int COL_PAYPAL_DESC = 3;
    private const int COL_PAYPAL_AMOUNT = 5;
    private const int COL_PAYPAL_BENNEF = 11;

    /**
     * @return View
     */
    public function index()
    {
        return view('imports.paypal.index');
    }

    /**
     * @return RedirectResponse
     * @throws Throwable
     * @throws Throwable
     */
    public function store(Request $request)
    {
        $request->validate([
            // @TODO: ajouter le mime
            'files' => 'required|max:2048',
        ]);

        $request_file = $request->file('files');
        Storage::disk('paypal')->putFileAs('/', $request_file, $request_file->getClientOriginalName());
        $all_files = Storage::disk('paypal')->files('/');

        // @TODO: Collecter les benefs créés pour permettre de les éditer ensuite
        foreach ($all_files as $file) {
            if (!preg_match('/\.CSV$/', $file)) {
                continue;
            }

            // Récupère le fichier à importer
            if ($handle = fopen(storage_path("paypal/$file"), "r")) {
                // @FIXME : Ajouter un try/catch
                DB::beginTransaction();

                $i = 1;
                $lines = 0;
                $errors = [];

                while ($line = fgetcsv($handle)) {
                    if ($i < 1 || !in_array(
                        $line[self::COL_PAYPAL_DESC],
                        [
                            'Paiement sur site',
                            'Paiement préapprouvé d\'un utilisateur de facture de paiement',
                            'Remboursement de paiement',
                            'Paiement d\'abonnement',
                        ]
                    )) {
                        $i++;
                        continue;
                    }

                    $benef_raw = $line[self::COL_PAYPAL_BENNEF];

                    if (!mb_check_encoding($benef_raw, 'UTF-8')) {
                        $benef_raw = mb_convert_encoding($benef_raw, 'UTF-8', 'auto');
                    }

                    $benef_result = null;

                    if (!empty($benef_raw)) {
                        $benef_result = Beneficiary::query()
                            ->select(['id'])
                            ->where('raw_name', $benef_raw)
                            ->where('is_paypal', true)
                            ->first();

                        if (empty($benef_result)) {
                            $benef_result = Beneficiary::create([
                                'raw_name' => $benef_raw,
                                'is_paypal' => true,
                            ]);
                        }
                    }

                    if (empty($benef_result)) {
                        $errors[] = $i;
                        continue;
                    }

                    $transac_result = Transaction::query()
                        ->select(['id', 'occurred_at_time', 'amount'])
                        ->where('amount', str_replace(',', '.', $line[self::COL_PAYPAL_AMOUNT]))
                        ->whereDate('occurred_at', parseDateMultiFormat($line[self::COL_PAYPAL_DATE])->format('Y-m-d'))
                        ->whereTime('occurred_at_time', $line[self::COL_PAYPAL_TIME])
                        ->where('beneficiary_id', $benef_result->id)
                        ->where('type', TransactionType::paypal->name)
                        ->first();

                    if (!empty($transac_result)) {
                        continue;
                    }

                    $transaction = Transaction::create([
                        'amount' => str_replace(',', '.', $line[self::COL_PAYPAL_AMOUNT]),
                        'occurred_at' => parseDateMultiFormat($line[self::COL_PAYPAL_DATE])->format('Y-m-d'),
                        'occurred_at_time' => $line[self::COL_PAYPAL_TIME],
                        'beneficiary_id' => $benef_result->id,
                        'type' => TransactionType::paypal->name,
                        'category_id' => !empty($benef_result->category_id) ? $benef_result->category_id : null,
                        'line' => $i,
                        'file' => $file,
                    ]);

                    if (!empty($benef_result->labels) && $benef_result->labels->isNotEmpty()) {
                        $transaction->labels()->attach($benef_result->labels);
                    }

                    $similar_transacs = Transaction::getSimilar($transaction, true, TransactionType::paypal->name);

                    if ($similar_transacs->isNotEmpty() && empty($benef_result->non_recurring)) {
                        $transaction->recurring_pattern_id = $similar_transacs->first()->recurring_pattern_id;
                    }

                    $transaction->save();
                    $i++;
                    $lines++;
                }

                DB::commit();
                Storage::disk('paypal')->move("/{$file}", "/parsed/{$file}");
            }
        }

        if (!empty($errors) || empty($lines)) {
            if (!empty($errors)) {
                $message_bag['error'] = 'Des erreurs ont eu lieu. Lignes en erreur : <pre>' . print_r($errors, true) . '</pre>';
            } else {
                $message_bag['warning'] = 'Aucune ligne trouvée.';
            }

            return redirect(route('import_paypal_index'))->with($message_bag);
        }

        return redirect(route('import_paypal_transactions'))
            ->with(['message' => "{$lines} lignes importées avec succès !"]);
    }

    public function transactions()
    {
        $transactions_paypal = Transaction::query()
            ->select(['id', 'amount', 'occurred_at', 'beneficiary_id'])
            ->with([
                'beneficiary:id,raw_name,pretty_name',
                'category:id,appellation,goal',
                'labels' => function ($query) {
                    $query->orderBy('appellation');
                }
            ])
            ->where('type', TransactionType::paypal->name)
            ->whereDate('created_at', '>=', Carbon::now()->startOfDay())
            ->oldest('occurred_at')
            ->get();

        $transactions_lcl = [];

        foreach ($transactions_paypal as $transaction_paypal) {
            $results = Transaction::query()
                ->select(['id', 'amount', 'occurred_at'])
                ->whereNot('type', TransactionType::paypal->name)
                ->where('amount', $transaction_paypal->amount)
                ->whereDate('occurred_at', '<=', $transaction_paypal->occurred_at->clone()->addDays(4))
                ->whereDate('occurred_at', '>=', $transaction_paypal->occurred_at)
                ->whereHas('beneficiary', function ($query) {
                    $query->whereLike('beneficiaries.raw_name', '%paypal%');
                })
                ->get();

            if ($results->isNotEmpty()) {
                $transactions_lcl[$transaction_paypal->id] = $results;
            }
        }

        return view('imports.paypal.transactions', [
            'transactions_paypal' => $transactions_paypal,
            'transactions_lcl' => $transactions_lcl,
        ]);
    }

    /**
     * @throws Throwable
     */
    public function transactionsStore(Request $request)
    {
        $data = $request->validate([
            '*.paypal_id' => [
                'required',
                'integer',
                Rule::exists(Transaction::class, 'id')
                    ->where('type', TransactionType::paypal->name),
            ],
            '*.lcl_id' => [
                'required',
                'integer',
                Rule::exists(Transaction::class, 'id')
                    ->whereNot('type', TransactionType::paypal->name),
            ],
        ]);

        DB::beginTransaction();
        $errors = [];

        foreach ($data as $datum) {
            $transaction_lcl = Transaction::find($datum['lcl_id']);
            $transaction_lcl->paypal_transaction_id = $datum['paypal_id'];

            if (!$transaction_lcl->save()) {
                $errors[] = $datum['paypal_id'];
            }
        }

        if (!empty($errors)) {
            DB::rollBack();
            return response()->json(['errors' => $errors], 406);
        }

        DB::commit();
        return response()->json(['status' => 'ok']);
    }
}
