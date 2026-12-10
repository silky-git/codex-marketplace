<?php
namespace Modules\PayTabs\Services;

use Paytabscom\Laravel_paytabs\paypage as Paytabs;


class PayPage extends Paytabs
{
    public function __construct()
    {
        config()->set('paytabs.profile_id', setting('pay-tabs.profile_id'));
        config()->set('paytabs.server_key', setting('pay-tabs.server_key'));
        config()->set('pay-tabs.currency', setting('pay-tabs.currency'));

        parent::__construct();
    }
}


