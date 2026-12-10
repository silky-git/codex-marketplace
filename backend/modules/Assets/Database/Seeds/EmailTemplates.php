<?php

namespace Modules\Assets\Database\Seeds;

use App\Abstracts\Model;
use App\Models\Setting\EmailTemplate;
use Illuminate\Database\Seeder;

class EmailTemplates extends Seeder
{
    public function run()
    {
        Model::unguard();

        $this->create();

        Model::reguard();
    }

    private function create()
    {
        $company_id = $this->command->argument('company');

        $templates = [
            [
                'alias' => 'allotment_notice_employee',
                'class' => 'Modules\Assets\Notifications\AllotmentNotice',
                'name'  => 'assets::settings.email.templates.allotment_notice_employee',
            ],
        ];

        foreach ($templates as $template) {
            EmailTemplate::firstOrCreate(
                [
                    'company_id' => $company_id,
                    'alias'      => $template['alias'],
                    'class'      => $template['class'],
                    'name'       => $template['name'],
                    'subject'    => trans('assets::email_templates.' . $template['alias'] . '.subject'),
                    'body'       => trans('assets::email_templates.' . $template['alias'] . '.body'),
                ]
            );
        }
    }
}
