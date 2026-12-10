<?php

return [

    'bank_card_payment_method' => [
        'name'        => 'Bank Card',
        'description' => 'Payment by a bank card. This payment method is used in the PoS app.',
    ],

    'categories' => [
        'pos_sale'   => 'PoS Sale',
        'pos_change' => 'PoS Change',
    ],

    'accounts' => [
        'cash' => 'Cash',
        'bank' => 'Bank',
    ],

    'order' => [
        'prefix' => 'Number Prefix',
        'digit'  => 'Number Digit',
        'next'   => 'Next Number',
    ],

    'cash' => [
        'payments_by_cash' => 'Payments By Cash',
    ],

    'card' => [
        'payments_by_card' => 'Payments By Card',
    ],

    'general' => [
        'other'                        => 'Other',
        'inventory_integration'        => 'Inventory Integration',
        'guest_customer'               => 'Walk-in Customer',
        'sale_category'                => 'Sale Category',
        'change_category'              => 'Change Category',
        'printer_paper_size'           => 'Printer Paper Size',
        'use_paper_cutter'             => 'Use Paper Cutter',
        'show_logo_in_receipt'         => 'Show Company Logo In Receipt',
        'use_barcode_scanner'          => 'Use Barcode Scanner',
        'validate_managers_access'     => 'Validate Managers Access',
        'enable_inventory_integration' => 'Enable Inventory Integration',
        "enable_soft_pos" => "Enable Soft Pos",
        "display_customer_name" => "Display Customer Name",
        "display_customer_tax_number" => "Display Customer Tax Number",
        "display_customer_address" => "Display Customer Address",
        "display_sales_orders" => "List Sales Orders In Tax Invoices",
        "allow_cashier_to_override_sale_price_in_pos" => "Allow Cashier To Override Sale Price In Pos",
    ],

    'inventory' => [
        'assign_warehouses_to_salesclerks' => 'Assign Warehouses To Salesclerks',
    ],

    'email' => [
        'templates' => [
            'order_receipt_customer' => 'Order Receipt Template (sent to customer)',
        ],
    ],

    'form_description' => [
        'general'               => 'Set the defaults for formatting your order numbers.',
        'payments_by_cash'      => 'Selecting defaults for transactions done in cash.',
        'payments_by_card'      => 'Selecting defaults for transactions done by a card.',
        'other'                 => 'Other point of sale defaults.',
        'inventory_integration' => 'Settings available when the Inventory app is installed and enabled.',
    ],

    'deliverect' => [
        'client_id' => 'Client ID',
        'client_secret' => 'Client Secret',
        'deliverect' => 'Deliverect',
        'deliverect_settings' => 'Deliverect Settings',
        'deliverect_sync_products_webhook_url' => 'Deliverect Sync Products Webhook URL',
        'deliverect_create_order_webhook_url' => 'Deliverect Create Order Webhook URL',
        'account_id' => 'Account ID',
        'location_id' => 'Location ID',
        'external_location_id' => 'External Location ID',
        'deliverect_register_pos_url' => 'Deliverect Register POS URL',
    ],
    'stcpay' => [
        'clientcode' => 'StcPay client code'
    ],

    "shift" => [
        "title" => "Shift Periods",
        "description" => "Manage your shift periods",

        "start" => "Starting Time",
        "end" => "Ending Time",

        "morning" => "Morning",
        "evening" => "Evening",
    ],


    "contact_us" => "Contact Us",
    "send_the_ticket_us" => "Send the ticket to us regarding the feedback, suggestions, or bugs.",


    "exhibition_integration" => [
        "title" => "Exhibitions Dispatches",
        "description" => "Exhibition Dispatches Integration: This feature is only for expos. If not, please ignore this feature.",
        "exhibition_client_secret" => "Exhibition Client Secret",
        "exhibition_client_id" => "Exhibition Client ID",
        "exhibition_port_code" => "Exhibition Port Code",
        "exhibition_declaration_number" => "Exhibition Declaration Number",
        "exhibition_declaration_date" => "Exhibition Declaration Date",
    ],


    "pos_serial_number" => "Pos Serial Number",

    "nami" => [
        "title" => "Nami Terminal Configuration",
        "description" => "If you have subscribed to the NamiPay terminal using NamiPay, please configure the required settings. Otherwise, leave them as they are. To check the connection, ensure that the terminal and PC are connected to the same network. Open the Mada application for further steps.",
        "enable_nami" => "Enable Nami",
        "terminal_ip_address" => "Terminal IP Address",
        "terminal_port" => "Terminal Port",
        "cash_register_no" => "Cash Register No:",
        "ecr_reference_no" => "ECR Reference No:",
    ],
    "bank_transfer" => [
        "name" => "Bank Transfer",
        "description" => "Payment by a bank transfer. This payment method is used in the PoS app.",
    ],
    "pos_invoice_footer" => "POS Invoice Footer",
    'warehouse' => [
        'title' => 'Warehouse',
        'tacking_login' => 'Tacking Login',
        'description' => 'Warehouse Description',
        'out_of_range' => 'You are out of warehouse range',
        'no_location' => 'Please open gps to get your location',
    ]
];
