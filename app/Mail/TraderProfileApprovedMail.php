<?php

namespace App\Mail;

use App\Models\Trader;
use App\Models\AdminUser;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TraderProfileApprovedMail extends BaseMail
{
    public function __construct(
        public Trader $trader,
        public ?AdminUser $admin = null
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Profile Approved - Welcome to FarmTradeX',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.trader.profile-approved',
            with: [
                'trader' => $this->trader,
                'admin' => $this->admin,
                'loginUrl' => route('trader.dashboard'),
            ],
        );
    }
}
