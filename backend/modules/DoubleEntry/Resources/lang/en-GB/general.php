<?php

return [

    'name' => 'Double-Entry',
    'description' => 'Chart of Accounts, Manual Journal, General Ledger, and more',

    'accounting' => 'Accounting',
    'chart_of_accounts' => 'Chart of Account|Chart of Accounts',
    'coa' => 'COA',
    'journal_entry' => 'Manual Journal',
    'general_ledger' => 'General Ledger',
    'balance_sheet' => 'Balance Sheet',
    'trial_balance' => 'Trial Balance & Nets',
    'journal_report' => 'Manual Journal',
    'account' => 'Account',
    'debit' => 'Debit',
    'credit' => 'Credit',
    'total_type' => 'Total :type',
    'totals_balance' => 'Totals and Closing Balance',
    'balance_change' => 'Balance Change',
    'bank_cash' => 'Bank and Cash',
    'default_type' => 'Default :type',
    'current_year_earnings' => 'Current Year Earnings',
    'liabilities_equities' => 'Liabilities & Equities',
    'ledgers' => 'Ledger|Ledgers',
    'bank_accounts' => 'Account|Accounts',
    'tax_rates' => 'Tax Rate|Tax Rates',
    'edit_account' => 'Edit :type Account',
    'issued' => 'Issued',
    'sub' => 'Sub',
    'parents' => 'Parent|Parents',
    'journals' => 'Journal|Journals',
    'entries' => 'Entry|Entries',
    'search_keywords' => 'Default Chart of Accounts, Manual Journal Entry',
    'journals_description' => 'Journals are created with debit and credit entries to reflect in General Ledger.',

    'accounts' => [
        'receivable' => 'Accounts Receivable',
        'payable' => 'Accounts Payable',
        'sales' => 'Sales',
        'expenses' => 'General Expenses',
        'sales_discount' => 'Sales Discount',
        'purchase_discount' => 'Purchase Discount',
        'owners_contribution' => 'Owners Contribution',
    ],

    'document' => [
        'detail' => 'An :class account is used for proper bookkeeping of your :type and to keep your reports accurate.',
    ],

    'empty' => [
        'manual_journal' => 'A journal entry is the act of keeping or making records of any transactions. The journal entry can consist of several recordings, each of which is either a debit or a credit.',
    ],

    'form_description' => [
        'manual_journal' => [
            'general' => 'Here you can enter the general information of manual journal such as date, number, currency, description, etc.',
            'items' => 'Here you can enter the items of manual journal such as account, debit, credit, etc.',
        ],
        'chart_of_accounts' => [
            'general' => 'Here you can enter all information related to a chart of account.',
        ],
    ],
    'openingDebit' => 'Opening Debit',
    'openingCredit' => 'Opening Credit',
    'transactionCredit' => 'Transaction Credit',
    'transactionDebit' => 'Transaction Debit',
    'closingDebit' => 'Closing Debit',
    'closingCredit' => 'Closing Credit',
    'openingBalance' => 'Opening',
    'closingBalance' => 'Closing',
    'transactionBalance' => 'Transactions',
    'trial_nets' => 'Trial Nets',
    'default_customer_vendor_acccounts' => 'Default Customer & Vendor Accounts',
    'customer_account' => 'Customer Account',
    "create_chart_of_account" => "Create Chart of Account",
    "partial" => "partial",
    'vendor_account' => "Vendor Account",

    'settings' => [
        'types_settings' => 'COA Types Settings',
        'name' => 'COA Type|COA Types',
        'type_name' => 'COA Type Name',
        'main_group' => 'Main Group',
        'type' => 'Type',
    ],

];
