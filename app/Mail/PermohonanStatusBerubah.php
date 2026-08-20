<?php

namespace App\Mail;

use App\Models\Permohonan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PermohonanStatusBerubah extends Mailable
{
    use Queueable;

    public function __construct(public Permohonan $permohonan, public string $statusBaru) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Update Status Permohonan — ' . $this->permohonan->nomor_registrasi);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.permohonan-status-berubah');
    }
}
