<?php

namespace App\Mail\Business;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class CustomMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Invoice $invoice
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Factura de Taller MAU - ' . $this->invoice->invoice_id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoices.send',
        );
    }

    public function attachments(): array
    {
        $extension = $this->invoice->document_format->value;

        $mimeType = $extension === 'pdf'
            ? 'application/pdf'
            : 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';

        return [
            Attachment::fromStorageDisk(
                'public',
                $this->invoice->file_path
            )
                ->as('Factura-' . $this->invoice->invoice_id . '.' . $extension)
                ->withMime($mimeType),
        ];
    }
}
