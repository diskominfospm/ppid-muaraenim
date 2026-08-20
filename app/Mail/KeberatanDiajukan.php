<?php

namespace App\Mail;

use App\Models\Keberatan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class KeberatanDiajukan extends Mailable
{
    use Queueable;

    public function __construct(public Keberatan $keberatan) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Keberatan Baru — ' . $this->keberatan->nomor_keberatan);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.keberatan-diajukan');
    }
}
