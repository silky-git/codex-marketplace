<?php

return [

    'estimates'        => 'Quotation|Quotations',
    'estimate_summary' => 'Quotation Summary',
    'description'      => 'Turn an approved estimate (quote) into an invoice with just one click of a button.',
    'estimate_number'  => 'Quotation Number',
    'estimate_date'    => 'Quotation Date',
    'total_price'      => 'Total Price',
    'expiry_date'      => 'Expiry Date',
    'bill_to'          => 'Bill To',

    'empty' => [
        'estimates' => 'Turn an approved estimate (quote) into an invoice with just one click of a button.',
    ],

    'quantity'  => 'Quantity',
    'price'     => 'Price',
    'sub_total' => 'Subtotal',
    'discount'  => 'Discount',
    'tax_total' => 'Tax Total',
    'total'     => 'Total',

    'item_name' => 'Item Name|Item Names',

    'show_discount' => ':discount% Discount',
    'add_discount'  => 'Add Discount',
    'discount_desc' => 'of subtotal',

    'convert'                  => 'Convert',
    'convert_to_invoice'       => 'Convert to Invoice',
    'converted_to_invoice'     => 'Converted to invoice :document_number',
    'convert_to_sales_order'   => 'Convert to Sales Order',
    'converted_to_sales_order' => 'Converted to sales order :document_number',
    'created_from_estimate'    => 'Created from :type :document_number',
    'histories'                => 'Histories',
    'mark_sent'                => 'Mark Sent',
    'mark_approved_or_refused' => 'Approve or Refuse Quotation',
    'mark_approved'            => 'Mark Approved',
    'mark_refused'             => 'Mark Refused',
    'download_pdf'             => 'Download PDF',
    'send_mail'                => 'Send Email',
    'create_estimate'          => 'Create Quotation',
    'send_estimate'            => 'Send Quotation',
    'approve'                  => 'Approve',
    'refuse'                   => 'Refuse',
    'share'                    => 'Share',
    'all_estimates'            => 'Login to view all quotations',

    'messages' => [
        'marked_sent'      => 'Quotation marked as sent!',
        'marked_approved'  => 'Quotation marked as approved!',
        'marked_refused'   => 'Quotation marked as refused!',
        'email_required'   => 'No email address for this customer!',
        'expired_estimate' => 'Expired Quotation can not be changed!',

        'status' => [
            'created'      => 'Created on :date',
            'viewed'       => 'Viewed',
            'sent'         => [
                'draft' => 'Not sent',
                'sent'  => 'Sent on :date',
            ],
            'invoiced'     => 'Invoiced',
            'not_invoiced' => 'Not invoiced',
            'approved'     => 'Approved',
            'refused'      => 'Refused',
            'await_action' => 'Awaiting contact\'s action',
        ],
    ],
];
