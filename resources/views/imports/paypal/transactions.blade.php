@extends('includes.layout')

@section('title')
    Éditer les transactions
@endsection

@section('vite_imports')
    @vite(['resources/js/import_paypal.js'])
@endsection

@section('content')
    <div id="import-wrapper">
        <h1>Éditer les transactions</h1>

        <div class="mt-5 w-75 mx-auto">
            <form id="transactions-form" action="{{ route('import_paypal_transactions_store') }}">
                <table id="transactions-table" class="table table-hover table-bordered align-middle">
                    <thead>
                        <tr>
                            <th colspan="3" class="text-center">Paypal</th>
                            <th rowspan="2" class="text-center">LCL</th>
                        </tr>

                        <tr>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Bénéficiaire</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transactions_paypal as $transaction_paypal)
                            <tr data-id="{{ $transaction_paypal->id }}">
                                <td>{{ $transaction_paypal->occurred_at->format('d/m/Y') }}</td>
                                <td>{{ formatAmount($transaction_paypal->amount) }}€</td>
                                <td>{{ $transaction_paypal->beneficiary->getName() }}</td>

                                @if (!empty($transactions_lcl[$transaction_paypal->id]))
                                    <td>
                                        <select style="width: 100%;">
                                            <option value=""></option>

                                            @foreach ($transactions_lcl[$transaction_paypal->id] as $transaction_lcl)
                                                <option
                                                    value="{{ $transaction_lcl->id }}"
                                                    @if (sizeof($transactions_lcl[$transaction_paypal->id]) === 1)
                                                        selected="selected"
                                                    @endif
                                                >
                                                    {{ $transaction_lcl->occurred_at->format('d/m/Y') }}
                                                    :
                                                    {{ formatAmount($transaction_lcl->amount) }}€
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                @else
                                    <td colspan="2" class="text-center">–</td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center fst-italic">
                                    <i class="fas fa-ban"></i> Aucun résultat
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="d-flex justify-content-end">
                    <button id="transactions-submit" class="btn btn-success">
                        Valider
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
