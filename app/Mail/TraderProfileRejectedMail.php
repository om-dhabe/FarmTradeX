<?php

namespace App\Mail;

use App\Models\Trader;
use App\Models\AdminUser;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TraderProfileRejectedMail extends BaseMail
{
    public function __construct(
        public Trader $trader,
        public string $reason,
        public ?AdminUser $admin = null
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Profile Submission - Action Required',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.trader.profile-rejected',
            with: [
                'trader' => $this->trader,
                'reason' => $this->reason,
                'admin' => $this->admin,
                'resubmitUrl' => route('trader.profile.edit'),
            ],
        );
    }
}
