<?php

namespace Modules\CustomerVendorBalances\Reports;

use App\Models\Common\Contact;

class CustomerBalances extends BaseReport
{
    public $reportType = 'customers';

    public $docType = 'invoices';

    public $notesType = 'credit-note';

    public $default_name = 'customer-vendor-balances::general.customer-balances';

    public $icon = 'balance';

    protected function contacts()
    {
        return Contact::customer();
    }
}
