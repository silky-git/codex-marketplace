<?php

namespace Modules\Expenses\Notifications;

use App\Abstracts\Notification;
use App\Models\Setting\EmailTemplate;
use Illuminate\Notifications\Messages\MailMessage;
use Modules\Expenses\Models\ExpenseClaim;

class PendingExpenseClaimNotice extends Notification
{
    private $expense_claim;

    private $notifiable;

    public $template;

    public function __construct(ExpenseClaim $expense_claim)
    {
        parent::__construct();

        $this->expense_claim = $expense_claim;
        $this->template = EmailTemplate::alias('pending_expense_claim_notice_approver')->first();
    }

    public function toMail($notifiable): MailMessage
    {
        $this->notifiable = $notifiable;

        return $this->initMessage();
    }

    public function toArray($notifiable): array
    {
        $this->initArrayMessage();

        return [
            'id'              => $this->expense_claim->id,
            'document_number' => $this->expense_claim->document_number,
            'vendor_name'     => $this->expense_claim->contact_name,
            'amount'          => $this->expense_claim->amount,
            'issued_at'       => company_date($this->expense_claim->issued_at),
            'due_at'          => company_date($this->expense_claim->due_at),
            'status'          => $this->expense_claim->status,
        ];
    }

    public function getTags(): array
    {
        return [
            '{approver_name}',
            '{expense_claim_number}',
            '{expense_claim_total}',
            '{expense_claim_date}',
            '{due_date}',
            '{expense_claim_admin_link}',
            '{vendor_name}',
            '{company_name}',
            '{company_email}',
            '{company_tax_number}',
            '{company_phone}',
            '{company_address}',
        ];
    }

    public function getTagsReplacement(): array
    {
        return [
            $this->notifiable->name,
            $this->expense_claim->document_number,
            money($this->expense_claim->amount, $this->expense_claim->currency_code, true),
            company_date($this->expense_claim->issued_at),
            company_date($this->expense_claim->due_at),
            route('expenses.expense-claims.show', $this->expense_claim->id),
            $this->expense_claim->contact_name,
            $this->expense_claim->company->name,
            $this->expense_claim->company->email,
            $this->expense_claim->company->tax_number,
            $this->expense_claim->company->phone,
            nl2br(trim($this->expense_claim->company->address)),
        ];
    }
}
