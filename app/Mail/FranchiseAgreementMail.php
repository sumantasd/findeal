<?php

namespace App\Mail;

use App\Models\PartnerFranchiseApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FranchiseAgreementMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public PartnerFranchiseApplication $application,
        public string $agreementContent
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "FINDEAL Franchise Agreement Copy - {$this->application->application_no}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.franchise-agreement',
        );
    }

    public function attachments(): array
    {
        $html = view('public.partner-franchise-agreement-download', [
            'application' => $this->application,
            'content'     => $this->agreementContent,
        ])->render();

        return [
            Attachment::fromData(fn () => $html, "FINDEAL_Franchise_Agreement_{$this->application->application_no}.html")
                ->withMime('text/html'),
        ];
    }
}
