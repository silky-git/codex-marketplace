<?php

namespace Modules\VendorStatement\Notifications;

use App\Abstracts\Notification;
use App\Models\Setting\EmailTemplate;
use App\Traits\Documents;
use Modules\VendorStatement\Helpers\StatementData;

class SendStatement extends Notification
{

    use Documents;

    /**
     * The statement collection.
     *
     * @var object
     */
    public $statement;

    /**
     * The email template.
     *
     * @var string
     */
    public $template;

    /**
     * Should attach pdf or not.
     *
     * @var bool
     */
    public $attach_pdf;

    /**
     * Should attach pdf or not.
     *
     * @var bool
     */
    public $summary;
    private $vendor;
    private $dateFrom;
    private $dateUntil;

    /**
     * Create a notification instance.
     *
     * @param object $invoice
     * @param object $attach_pdf
     */
    public function __construct($vendor, $dateFrom, $dateUntil, $attach_pdf = false)
    {
        parent::__construct();
        $this->template = EmailTemplate::alias('statement_remind_vendor')->first();
        $this->vendor = $vendor;
        $this->dateFrom = $dateFrom;
        $this->dateUntil = $dateUntil;
        $this->attach_pdf = $attach_pdf;
        $this->summary = StatementData::getStatementSummary($vendor, $dateFrom, $dateUntil);
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $message = $this->initMailMessage();


        // Attach the PDF file
        if ($this->attach_pdf) {
            $files = app('Modules\VendorStatement\Http\Controllers\Statement')->pdfStatement($this->vendor->id);
            $message->attachData($files->content(), $this->vendor->name . ' ' . 'Statement.pdf', ['mime' => 'application/pdf']);
        }

        return $message;
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return array
     */
    public function toArray($notifiable): array
    {
        return [
            'statement_vendor' => $this->vendor->name,
            'statement_closing_balance' => $this->summary['closing_balance'],
        ];
    }

    public function getTags(): array
    {
        return [
            '{statement_closing_balance}',
            '{statement_opening_balance}',
            '{statement_value_total}',
            '{statement_total_paid}',
            '{from_date}',
            '{to_date}',
            '{vendor_name}',
            '{vendor_address}',
            '{vendor_phone}',
            '{vendor_email}',
            '{company_name}',
            '{company_phone}',
            '{company_adress}',
            '{company_email}',
        ];
    }

    public function getTagsReplacement(): array
    {
        return [
            money($this->summary['closing_balance'], setting('default.currency'), true),
            money($this->summary['opening_balance'], setting('default.currency'), true),
            money($this->summary['total_value'], setting('default.currency'), true),
            money($this->summary['total_paid'], setting('default.currency'), true),
            $this->dateFrom,
            $this->dateUntil,
            $this->vendor->name,
            $this->vendor->address,
            $this->vendor->phone,
            $this->vendor->email,
            setting('company.name'),
            setting('company.address'),
            setting('company.phone'),
            setting('company.email'),
        ];
    }
}
