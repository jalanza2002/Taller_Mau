<?php

namespace App\Http\Controllers\Business;

use Illuminate\Routing\Controller;
use App\Services\Business\MailService;
use Illuminate\Http\RedirectResponse;
use Throwable;

class MailController extends Controller
{
    public function __construct(
        protected MailService $mailService
    ) {}

    public function sendInvoice(string $invoiceId): RedirectResponse
    {
        try {
            $this->mailService->sendInvoice($invoiceId);

            return redirect()
                ->back()
                ->with('success', 'La factura se envió correctamente al correo del cliente.');
        } catch (Throwable $exception) {

            report($exception);

            return redirect()
                ->back()
                ->with('error', 'No fue posible enviar la factura. Verifique la configuración del correo.');
        }
    }
}
