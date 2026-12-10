<?php

namespace Modules\VendorStatement\Database\Seeds;

use App\Abstracts\Model;
use App\Models\Setting\EmailTemplate;
use Illuminate\Database\Seeder;
use Modules\VendorStatement\Notifications\SendStatement;

class EmailTemplates extends Seeder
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

    private function create()
    {
        $company_id = company_id();

        $templates = [
            [
                'alias' => 'statement_remind_vendor',
                'class' => SendStatement::class,
                'name'  => 'vendor-statement::settings.statement.remind_vendor',
            ],
        ];

        foreach ($templates as $template) {
            EmailTemplate::create(
                [
                    'company_id' => $company_id,
                    'alias'      => $template['alias'],
                    'class'      => $template['class'],
                    'name'       => $template['name'],
                    'subject'    => trans('vendor-statement::email_templates.' . $template['alias'] . '.subject'),
                    'body'       => trans('vendor-statement::email_templates.' . $template['alias'] . '.body'),
                ]
            );
        }
    }
}
