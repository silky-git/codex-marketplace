<?php

namespace App\Mail;

use App\Models\Common\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendEmailToNotfyUserItemReorderLevel extends Mailable
{
    use Queueable, SerializesModels;

    public $file_path;
    public $company_id;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($file_path,$company_id)
    {
        $this->file_path=$file_path;
        $this->company_id=$company_id;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Send Email To Notfy User Item Reorder Level',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'test-mail',
            with: ['company'=>Company::withoutGlobalScope('App\Scopes\Company')->where('id',$this->company_id)->first()]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [
            Attachment::fromStorageDisk('public',$this->file_path),
        ];
    }
}
