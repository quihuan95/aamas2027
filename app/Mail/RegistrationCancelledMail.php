<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationCancelledMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Registration $registration,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'ICDSAIA 2026 Registration - Payment Cancelled - '.$this->registration->displayName().' - '.$this->registration->registration_id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.registration-cancelled',
        );
    }
}
