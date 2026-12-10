<?php

use Illuminate\Support\Facades\Route;

/**
 * 'admin' middleware and 'expenses' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */

Route::admin('expenses', function () {
    Route::get('employees', 'Employees@index')->name('employees.index');
    Route::get('approvers', 'Approvers@index')->name('approvers.index');

    Route::resource('expense-claims', 'ExpenseClaims')->middleware(['date.format', 'money', 'dropzone']);
    Route::group(['prefix' => 'expense-claims', 'as' => 'expense-claims.'], function () {
        Route::get('{expense_claim}/pending', 'ExpenseClaims@markPending')->name('pending');
        Route::get('{expense_claim}/approved', 'ExpenseClaims@markApproved')->name('approved');
        Route::get('{expense_claim}/cancelled', 'ExpenseClaims@markCancelled')->name('cancelled');
        Route::get('{expense_claim}/paid', 'ExpenseClaims@markPaid')->name('paid');
        Route::get('{expense_claim}/print', 'ExpenseClaims@printExpenseClaim')->name('print');
        Route::get('{expense_claim}/pdf', 'ExpenseClaims@pdfExpenseClaim')->name('pdf');
        Route::get('{expense_claim}/duplicate', 'ExpenseClaims@duplicate')->name('duplicate');
    });

    Route::group(['as' => 'modals.', 'prefix' => 'modals'], function () {
        Route::resource('documents/{document}/transactions', 'Modals\DocumentTransactions', ['names' => 'documents.document.transactions', 'middleware' => ['date.format', 'money', 'dropzone']]);
        Route::resource('documents/{document}/refusals', 'Modals\ExpenseClaimRefusals')->names('documents.document.refusals');
    });

    Route::group([
        'prefix'    => 'settings',
        'as'        => 'settings.',
    ], function () {
        Route::get('/', 'Settings@edit')->name('edit');
        Route::patch('/', 'Settings@update')->name('update');
    });
});
