<?php

namespace App\Mail;

use App\Models\Shop;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ShopSuspended extends Mailable
{
    use Queueable, SerializesModels;

    public $shop; // Variabel untuk menyimpan data toko

    // 1. Terima data toko saat class ini dipanggil
    public function __construct(Shop $shop)
    {
        $this->shop = $shop;
    }

    // 2. Judul Email
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'PERINGATAN: Toko Anda Telah Dibekukan - YunaPay',
        );
    }

    // 3. Tampilan Isi Email (View)
    public function content(): Content
    {
        return new Content(
            view: 'emails.shop_suspended', // Nanti kita buat file ini
        );
    }
}
