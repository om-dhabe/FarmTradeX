<?php

namespace App\Mail;

use App\Models\Trader;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AdminNewTraderRegistrationMail extends BaseMail
{
    public function __construct(
        public Trader $trader
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Trader Registration - ' . ($this->trader->company_name ?? $this->trader->name),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin.new-trader-registration',
            with: [
                'trader' => $this->trader,
                'approvalUrl' => route('admin.traders.show', $this->trader->id),
            ],
        );
    }
}
