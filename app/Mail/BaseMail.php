<?php

namespace App\Mail;

use App\Helpers\EmailHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

abstract class BaseMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Get the message envelope.
     */
    abstract public function envelope(): Envelope;

    /**
     * Get the message content definition.
     */
    abstract public function content(): Content;

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    /**
     * Format currency for email display
     *
     * @param float|int $amount
     * @return string
     */
    protected function formatCurrency($amount): string
    {
        return EmailHelper::formatCurrency($amount);
    }

    /**
     * Format date for email display
     *
     * @param string|\DateTime $date
     * @return string
     */
    protected function formatDate($date): string
    {
        return EmailHelper::formatDate($date);
    }

    /**
     * Format datetime for email display
     *
     * @param string|\DateTime $datetime
     * @return string
     */
    protected function formatDateTime($datetime): string
    {
        return EmailHelper::formatDateTime($datetime);
    }
}
