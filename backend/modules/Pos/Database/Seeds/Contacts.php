<?php

namespace Modules\Pos\Database\Seeds;

use App\Abstracts\Model;
use App\Models\Common\Contact;
use Illuminate\Database\Seeder;

class Contacts extends Seeder
{
    public function run()
    {
        Model::unguard();

        $this->create();

        Model::reguard();
    }

    private function create()
    {
        Contact::firstOrCreate([
            'company_id'    => $this->command->argument('company'),
            'type'          => 'customer',
            'name'          => [
                'en-GB' => trans('pos::settings.general.guest_customer', [], 'en-GB'),
                'ar-SA' => trans('pos::settings.general.guest_customer', [], 'ar-SA'),
                'ko-KR' => trans('pos::settings.general.guest_customer', [], 'ko-KR')
            ],
            'currency_code' => setting('default.currency'),
            'enabled'       => true,
        ]);
    }
}
