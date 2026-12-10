<?php

use Illuminate\Support\Facades\Route;

/**
 * 'admin' middleware and 'credit-debit-notes' prefix applied to all routes (including names)
 *
 * @see \App\Providers\Route::register
 */

 Route::admin(
    'credit-debit-notes',
    function () {
        Route::group(
            ['prefix' => 'credit-notes'],
            function () {
                Route::group(
                    ['as' => 'credit-notes.'],
                    function () {
                        Route::get('{credit_note}/sent', 'CreditNotes@markSent')->name('sent');
                        Route::get('{credit_note}/cancelled', 'CreditNotes@markCancelled')->name('cancelled');
                        Route::get('{credit_note}/email', 'CreditNotes@emailCreditNote')->name('email');
                        Route::get('{credit_note}/print', 'CreditNotes@printCreditNote')->name('print');
                        Route::get('{credit_note}/pdf', 'CreditNotes@pdfCreditNote')->name('pdf');
                        Route::get('{credit_note}/duplicate', 'CreditNotes@duplicate')->name('duplicate');

                        Route::get('export', 'CreditNotes@export')->name('export');
                        Route::post('import', 'CreditNotes@import')->name('import');
                    }
                );
            }
        );

        Route::group(
            ['prefix' => 'debit-notes'],
            function () {
                Route::group(
                    ['as' => 'debit-notes.'],
                    function () {
                        Route::get('{debit_note}/sent', 'DebitNotes@markSent')->name('sent');
                        Route::get('{debit_note}/cancelled', 'DebitNotes@markCancelled')->name('cancelled');
                        Route::get('{debit_note}/print', 'DebitNotes@printDebitNote')->name('print');
                        Route::get('{debit_note}/pdf', 'DebitNotes@pdfDebitNote')->name('pdf');
                        Route::get('{debit_note}/duplicate', 'DebitNotes@duplicate')->name('duplicate');

                        Route::get('export', 'DebitNotes@export')->name('export');
                        Route::post('import', 'DebitNotes@import')->name('import');
                    }
                );
            }
        );

        //create routes group for sales debit notes
        Route::group(
            ['prefix' => 'sales-debit-notes'],
            function () {
                Route::group(
                    ['as' => 'sales-debit-notes.'],
                    function () {
                        Route::get('{sales_debit_note}/sent', 'SalesDebitNotes@markSent')->name('sent');
                        Route::get('{sales_debit_note}/cancelled', 'SalesDebitNotes@markCancelled')->name('cancelled');
                        Route::get('{sales_debit_note}/email', 'SalesDebitNotes@emailSalesDebitNote')->name('email');
                        Route::get('{sales_debit_note}/print', 'SalesDebitNotes@printSalesDebitNote')->name('print');
                        Route::get('{sales_debit_note}/pdf', 'SalesDebitNotes@pdfSalesDebitNote')->name('pdf');
                        Route::get('{sales_debit_note}/duplicate', 'SalesDebitNotes@duplicate')->name('duplicate');

                        Route::get('export', 'SalesDebitNotes@export')->name('export');
                        Route::post('import', 'SalesDebitNotes@import')->name('import');
                    }
                );
            }
        );





        Route::resource('credit-notes', 'CreditNotes')->middleware(['date.format', 'money', 'dropzone']);
        Route::resource('debit-notes', 'DebitNotes')->middleware(['date.format', 'money', 'dropzone']);

        //create resource route for sales debit notes
        Route::resource('sales-debit-notes', 'SalesDebitNotes')->middleware(['date.format', 'money', 'dropzone']);

        Route::get('customers/{customer}/invoices', 'Customers@invoices')->name('customers.invoices');
        Route::get('invoice/{invoice}/items', 'Customers@items')->name('invoice.items');
        Route::get('vendors/{vendor}/bills', 'Vendors@bills')->name('vendors.bills');
        Route::get('purchases/bills/{bill}/items', 'Vendors@billItems')->name('purchases.bill.items');
        Route::group([
            'prefix'    => 'settings',
            'as'        => 'settings.',
            'namespace' => 'Settings'
        ], function () {
            Route::group(['prefix' => 'credit-note', 'as' => 'credit-note.'], function () {
                Route::get('/', 'CreditNote@edit')->name('edit');
                Route::patch('/', 'CreditNote@update')->name('update');
            });
            Route::group(['prefix' => 'debit-note', 'as' => 'debit-note.'], function () {
                Route::get('/', 'DebitNote@edit')->name('edit');
                Route::patch('/', 'DebitNote@update')->name('update');
            });
        });

        Route::group(['prefix' => 'modals', 'as' => 'modals.'], function () {
            Route::resource('invoices/{invoice}/credits-transactions', 'Modals\InvoiceCreditsTransactions', ['names' => 'invoices.invoice.credits-transactions', 'middleware' => ['dropzone']]);
            Route::resource('credit-notes/{credit_note}/refund-transactions', 'Modals\CreditNoteRefundTransactions', ['names' => 'credit-notes.credit-note.refund-transactions', 'middleware' => ['date.format', 'money', 'dropzone']]);
            Route::resource('debit-notes/{debit_note}/refund-transactions', 'Modals\DebitNoteRefundTransactions', ['names' => 'debit-notes.debit-note.refund-transactions', 'middleware' => ['date.format', 'money', 'dropzone']]);
        });

        Route::resource('credits-transactions', 'CreditsTransactions')->middleware(['money']);
    }
);
