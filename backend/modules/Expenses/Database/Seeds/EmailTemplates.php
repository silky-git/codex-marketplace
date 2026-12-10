<?php

namespace Modules\Expenses\Database\Seeds;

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
                'alias' => 'pending_expense_claim_notice_approver',
                'class' => 'Modules\Expenses\Notifications\PendingExpenseClaimNotice',
                'name'  => 'expenses::settings.email.templates.pending_expense_claim_notice_approver',
            ],
        ];

        foreach ($templates as $template) {
            EmailTemplate::firstOrCreate(
                [
                    'company_id' => $company_id,
                    'alias'      => $template['alias'],
                    'class'      => $template['class'],
                    'name'       => $template['name'],
                    'subject'    => trans('expenses::email_templates.' . $template['alias'] . '.subject'),
                    'body'       => trans('expenses::email_templates.' . $template['alias'] . '.body'),
                ]
            );
        }
    }
}
