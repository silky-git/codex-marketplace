<?php

namespace Modules\CustomerVendorBalances\Reports;

use App\Models\Common\Contact;

class VendorBalances extends BaseReport
{
    public $reportType = 'vendors';

    public $docType = 'bills';

    public $notesType = 'debit-note';

    public $default_name = 'customer-vendor-balances::general.vendor-balances';

    public $icon = 'library_books';

    protected function contacts()
    {
        return Contact::vendor();
    }
}
