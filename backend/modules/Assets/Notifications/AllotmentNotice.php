<?php

namespace Modules\Assets\Notifications;

use App\Abstracts\Notification;
use App\Models\Setting\EmailTemplate;
use Illuminate\Notifications\Messages\MailMessage;

class AllotmentNotice extends Notification
{
    /**
     * The allotment model.
     *
     * @var object
     */
    public $allotment;

    /**
     * The asset model.
     *
     * @var object
     */
    public $asset;

    /**
     * The email template.
     *
     * @var string
     */
    public $template;

    public function __construct($allotment = null, array $custom_mail = [])
    {
        parent::__construct();

        $this->allotment = $allotment;
        $this->custom_mail = $custom_mail;
        $this->asset = $allotment ? $allotment->asset : null;
        $this->template = EmailTemplate::alias('allotment_notice_employee')->first();
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        if (!empty($this->custom_mail['to'])) {
            $notifiable->email = $this->custom_mail['to'];
        }

        return $this->initMailMessage();
    }

    public function getTags(): array
    {
        return [
            '{asset_name}',
            '{asset_serial_number}',
            '{asset_description}',
            '{asset_category}',
            '{asset_link}',
            '{employee_name}',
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
            $this->asset->name,
            $this->asset->serial_number,
            $this->asset->description,
            $this->asset->category->name,
            route('assets.assets.show', $this->asset->id),
            $this->allotment->employee_name,
            $this->asset->company->name,
            $this->asset->company->email,
            $this->asset->company->tax_number,
            $this->asset->company->phone,
            nl2br(trim($this->asset->company->address)),
        ];
    }
}
