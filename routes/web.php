<?php

use App\Http\Controllers\BeneficiariesController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ComparisonsController;
use App\Http\Controllers\GoalsController;
use App\Http\Controllers\ImportPaypalController;
use App\Http\Controllers\OutingsController;
use App\Http\Controllers\GraphsController;
use App\Http\Controllers\GroceriesController;
use App\Http\Controllers\ImportBankStatementController;
use App\Http\Controllers\ImportCarrefourStatement;
use App\Http\Controllers\ImportPicardStatement;
use App\Http\Controllers\LabelsController;
use App\Http\Controllers\RecurrencesController;
use App\Http\Controllers\TransactionsController;
use Illuminate\Support\Facades\Route;

Auth::routes(['register' => false]);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', function () {
        return to_route('goals_index');
    });

    // Désactive l’uri /
    Route::controller(GoalsController::class)
        ->prefix('goals')
        ->group(function () {
            Route::get('/', 'index')->name('goals_index');
            Route::post('/filter', 'filter')->name('goals_filter');
        });

    // Désactive l’uri /
    Route::controller(GraphsController::class)
        ->prefix('graphs')
        ->group(function () {
            Route::get('/', 'index')->name('graphs_index');
            Route::post('/filter', 'filter')->name('gaphs_filter');
        });

    // Désactive l’uri /
    Route::controller(ComparisonsController::class)
        ->prefix('comparisons')
        ->group(function () {
            Route::get('/', 'index')->name('comparisons_index');
            Route::post('/filter', 'filter')->name('comparisons_filter');
        });

    Route::controller(TransactionsController::class)
        ->prefix('transactions')
        ->group(function () {
            Route::get('/', 'index')->name('transac_index');
            Route::post('/filter', 'filter')->name('transac_filter');
            Route::get('/get/{id}', 'get')->name('transac_get');
            Route::post('/bulk-store', 'bulkStore')->name('transac_bulk_store');
            Route::post('/bulk-delete', 'bulkDelete')->name('transac_bulk_delete');
            Route::post('/store', 'store')->name('transac_store');
            Route::get('/delete/{id}', 'delete')->name('transac_delete');
        });

    Route::controller(GroceriesController::class)
        ->prefix('groceries')
        ->group(function () {
            Route::get('/', 'index')->name('groceries_index');
            Route::post('/filter', 'filter')->name('groceries_filter');
            Route::get('/get/{id}', 'get')->name('groceries_product_get');
            Route::get('/category/get/{id}', 'getCategory')->name('groceries_category_get');
            Route::post('/bulk-store', 'bulkStore')->name('groceries_bulk_store');
            Route::post('/store', 'store')->name('groceries_store');
            Route::post('/category/store', 'storeCategory')->name('groceries_category_store');
        });

    Route::controller(RecurrencesController::class)
        ->prefix('recurrences')
        ->group(function () {
            Route::get('/', 'index')->name('recurrences_index');
            Route::post('/list', 'list')->name('recurrences_list');
            Route::get('/get/{id}', 'get')->name('recurrences_get');
            Route::get('/{id}/transacs/get', 'getTransacs')->name('recurrences_get_transacs');
            Route::get('/{id}/transacs/search', 'searchTransacs')->name('recurrences_search_transacs');
            Route::get('/{recurrence_id}/transac/add/{transaction_id}', 'addTransac')->name('recurrences_add_transac');
            Route::get('/{recurrence_id}/transac/remove/{transaction_id}', 'removeTransac')->name('recurrences_remove_transac');
            Route::post('/store', 'store')->name('recurrences_store');
            Route::get('/toggle-active/{recurrence_id}', 'toggleActive')->name('recurrences_toggle_active');
            Route::post('/bulk-toggle-active', 'toggleActive')->name('recurrences_bulk_toggle_active');
            Route::get('/detect', 'detectRecurrences')->name('recurrences_detect');
        });

    Route::controller(BeneficiariesController::class)
        ->prefix('beneficiaries')
        ->group(function () {
            Route::get('/', 'index')->name('benef_index');
            Route::get('/get/{id}', 'get')->name('benef_get');
            Route::post('/filter', 'filter')->name('benef_filter');
            Route::post('/store', 'store')->name('benef_store');
            Route::post('/bulk-store', 'storeInBulk')->name('benef_bulk_store');
            Route::get('/sync/categories/{benef_id}', 'syncCategories')->name('benef_categ_sync');
            Route::post('/sync/categories', 'syncCategories')->name('benef_categ_bulk_sync');
            Route::get('/sync/labels/{benef_id}', 'syncLabels')->name('benef_label_sync');
            Route::post('/sync/labels', 'syncLabels')->name('benef_label_bulk_sync');
            Route::get('/delete/{benef_id}', 'delete')->name('benef_delete');
        });

    Route::controller(CategoriesController::class)
        ->prefix('categories')
        ->group(function () {
            Route::get('/', 'index')->name('categ_index');
            Route::get('/get/{id}', 'get')->name('categ_get');
            Route::post('/store', 'store')->name('categ_store');
            Route::post('/delete', 'delete')->name('categ_delete');
        });

    Route::controller(LabelsController::class)
        ->prefix('labels')
        ->group(function () {
            Route::get('/', 'index')->name('labels_index');
            Route::get('/get/{id}', 'get')->name('label_get');
            Route::post('/store', 'store')->name('label_store');
            Route::post('/delete', 'delete')->name('label_delete');
        });

    Route::controller(OutingsController::class)
        ->prefix('outings')
        ->group(function () {
            Route::get('/', 'index')->name('outings_index');
            Route::post('/filter', 'filterItems')->name('outings_filter');
            Route::get('/get/{id}', 'getOuting')->name('outings_get');
            Route::get('/get-all', 'getAllOutings')->name('outings_get_all');
            Route::post('/store', 'storeOuting')->name('outings_store');
            Route::get('/delete/{id}', 'deleteOuting')->name('outings_delete');
            Route::post('/bulk-store', 'bulkStoreOutings')->name('outings_bulk_store');
            Route::post('/bulk-delete', 'bulkDeleteOutings')->name('outings_bulk_delete');
            Route::post('/search-transac', 'getTransactions')->name('outings_item_transac_search');
            Route::get('/item/get/{id}', 'getItem')->name('outings_item_get');
            Route::post('/item/store', 'storeItem')->name('outings_item_store');
            Route::get('/item/delete/{id}', 'deleteItem')->name('outings_item_delete');
        });

    Route::controller(ImportBankStatementController::class)
        ->prefix('import')
        ->group(function () {
            Route::get('/', 'index')->name('import_index');
            Route::post('/store', 'store')->name('import_store');
        });

    Route::controller(ImportPaypalController::class)
        ->prefix('import_paypal')
        ->group(function () {
            Route::get('/', 'index')->name('import_paypal_index');
            Route::post('/store', 'store')->name('import_paypal_store');
            Route::get('/transactions', 'transactions')->name('import_paypal_transactions');
            Route::post('/transactions/store', 'transactionsStore')->name('import_paypal_transactions_store');
        });

    Route::controller(ImportCarrefourStatement::class)
        ->prefix('import_carrefour')
        ->group(function () {
            Route::get('/', 'index')->name('import_carrefour_index');
            Route::post('/store', 'store')->name('import_carrefour_store');
        });

    Route::controller(ImportPicardStatement::class)
        ->prefix('import_picard')
        ->group(function () {
            Route::get('/', 'index')->name('import_picard_index');
            Route::post('/store', 'store')->name('import_picard_store');
        });
});
