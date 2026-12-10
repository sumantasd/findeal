<?php

namespace App\Mail;

use App\Models\PartnerFranchiseApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FranchiseSubmissionConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PartnerFranchiseApplication $application) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "FINDEAL Franchise Application Submitted - {$this->application->application_no}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.franchise-submission',
        );
    }
}
