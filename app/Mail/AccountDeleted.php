<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountDeleted extends Mailable
{
    use Queueable, SerializesModels;

    public $reason;
    public $userName;

    public function __construct($userName, $reason)
    {
        $this->userName = $userName;
        $this->reason = $reason;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'PEMBERITAHUAN: Akun YunaPay Anda Telah Dihapus',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.account_deleted',
        );
    }
}
