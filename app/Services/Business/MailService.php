<?php

namespace App\Services\Business;

use App\Mail\Business\CustomMail;
use App\Models\Invoice;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class MailService
{
    public function sendInvoice(string $invoiceId): void
    {
        $invoice = Invoice::with([
            'client',
            'vehicle',
            'user',
            'details',
        ])->findOrFail($invoiceId);

        if (!$invoice->client || !$invoice->client->email) {
            throw new RuntimeException(
                'El cliente no tiene un correo electrónico registrado.'
            );
        }

        if (
            !$invoice->file_path ||
            !Storage::disk('public')->exists($invoice->file_path)
        ) {
            throw new RuntimeException(
                'El documento de la factura no está disponible.'
            );
        }

        Mail::to($invoice->client->email)
            ->send(new CustomMail($invoice));
    }
}
