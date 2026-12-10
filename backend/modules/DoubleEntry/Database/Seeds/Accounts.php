<?php

namespace Modules\DoubleEntry\Database\Seeds;

use App\Abstracts\Model;
use Illuminate\Database\Seeder;
use Modules\DoubleEntry\Models\Account;

class Accounts extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->create();

        Model::reguard();
    }

    /**
     * Creates pre-defined accounts for the chart of accounts.
     *
     * @return void
     */
    private function create()
    {
        $company_id = $this->command->argument('company');

        $rows = [
            [
                'company_id' => $company_id,
                'type_id' => '1',
                'code' => '120',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.120', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.120', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.120', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '3',
                'code' => '140',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.140', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.140', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.140', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '2',
                'code' => '150',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.150', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.150', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.150', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '2',
                'code' => '160',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.160', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.160', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.160', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '10',
                'code' => '170',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.170', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.170', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.170', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '7',
                'code' => '200',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.200', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.200', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.200', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '7',
                'code' => '205',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.205', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.205', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.205', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '7',
                'code' => '210',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.210', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.210', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.210', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '7',
                'code' => '215',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.215', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.215', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.215', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '7',
                'code' => '216',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.216', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.216', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.216', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '7',
                'code' => '235',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.235', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.235', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.235', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '7',
                'code' => '236',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.236', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.236', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.236', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '7',
                'code' => '250',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.250', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.250', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.250', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '7',
                'code' => '255',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.255', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.255', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.255', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '7',
                'code' => '260',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.260', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.260', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.260', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '7',
                'code' => '835',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.835', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.835', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.835', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '7',
                'code' => '855',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.855', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.855', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.855', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '9',
                'code' => '290',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.290', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.290', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.290', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '11',
                'code' => '500',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.500', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.500', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.500', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '600',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.600', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.600', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.600', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '605',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.605', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.605', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.605', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '610',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.610', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.610', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.610', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '615',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.615', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.615', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.615', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '620',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.620', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.620', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.620', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '624',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.624', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.624', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.624', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '628',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.628', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.628', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.628', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '632',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.632', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.632', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.632', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '636',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.636', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.636', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.636', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '640',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.640', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.640', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.640', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '644',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.644', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.644', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.644', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '648',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.648', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.648', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.648', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '652',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.652', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.652', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.652', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '656',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.656', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.656', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.656', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '660',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.660', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.660', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.660', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '664',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.664', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.664', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.664', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '672',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.672', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.672', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.672', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '676',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.676', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.676', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.676', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '680',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.680', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.680', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.680', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '684',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.684', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.684', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.684', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '700',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.700', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.700', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.700', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '715',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.715', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.715', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.715', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '800',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.800', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.800', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.800', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '810',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.810', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.810', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.810', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '815',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.815', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.815', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.815', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '820',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.820', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.820', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.820', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '12',
                'code' => '825',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.825', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.825', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.825', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '13',
                'code' => '400',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.400', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.400', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.400', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '13',
                'code' => '460',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.460', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.460', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.460', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '13',
                'code' => '470',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.470', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.470', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.470', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '13',
                'code' => '475',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.475', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.475', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.475', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '16',
                'code' => '300',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.300', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.300', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.300', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '16',
                'code' => '310',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.310', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.310', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.310', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '16',
                'code' => '320',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.320', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.320', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.320', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '16',
                'code' => '330',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.330', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.330', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.330', 1, [], "ko-KR"),
                ],
            ],
            [
                'company_id' => $company_id,
                'type_id' => '7',
                'code' => '5000',
                'name' => [
                    "ar-SA" => trans_choice('double-entry::accounts.5000', 1, [], "ar-SA"),
                    "en-GB" => trans_choice('double-entry::accounts.5000', 1, [], "en-GB"),
                    "ko-KR" => trans_choice('double-entry::accounts.5000', 1, [], "ko-KR"),
                ],
            ],
        ];

        foreach ($rows as $row) {
            Account::firstOrCreate($row);
        }
    }
}
