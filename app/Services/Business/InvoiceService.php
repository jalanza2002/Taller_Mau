<?php

namespace App\Services\Business;

use App\Models\Invoice;
use App\Repositories\Business\InvoiceRepository;
use App\Services\Business\MailService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use App\Enums\DocumentFormat;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;

class InvoiceService
{
    public function __construct(
        protected InvoiceRepository $invoiceRepository,
        protected InvoiceDetailService $invoiceDetailService,
        protected MailService $mailService
    ) {}


    /**
     * This method is to create a word document
     */

    /**
     * This method is to create a Word document.
     */
    private function generateDocx(Invoice $invoice): string
    {
        $phpWord = new PhpWord();

        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(11);

        $section = $phpWord->addSection();

        // Calculate invoice amounts
        $subtotal = $invoice->details->sum('subtotal');
        $taxAmount = round($subtotal * 0.13, 2);
        $total = $invoice->amount;

        // Document title
        $section->addText(
            'TALLER MAU',
            ['bold' => true, 'size' => 20],
            ['alignment' => Jc::CENTER]
        );

        $section->addText(
            'FACTURA DE SERVICIO',
            ['bold' => true, 'size' => 14],
            ['alignment' => Jc::CENTER]
        );

        $section->addTextBreak(1);

        // Invoice information
        $section->addText('Número de factura: ' . $invoice->invoice_id);
        $section->addText(
            'Fecha: ' . $invoice->invoice_date->format('d/m/Y')
        );

        $section->addTextBreak(1);

        // Client information
        $section->addText('INFORMACIÓN DEL CLIENTE', ['bold' => true]);

        $section->addText('Nombre: ' . $invoice->client->name);
        $section->addText('Identificación: ' . $invoice->client->ID_number);
        $section->addText('Correo: ' . $invoice->client->email);
        $section->addText('Teléfono: ' . ($invoice->client->phone ?? 'No registrado'));

        $section->addTextBreak(1);

        // Vehicle information
        $section->addText('INFORMACIÓN DEL VEHÍCULO', ['bold' => true]);

        $section->addText(
            'Vehículo: ' . $invoice->vehicle->brand . ' ' .
                $invoice->vehicle->model
        );

        $section->addText('Año: ' . $invoice->vehicle->year);
        $section->addText('Placa: ' . $invoice->vehicle->license_plate);

        $section->addTextBreak(1);

        // Description
        $section->addText('DESCRIPCIÓN DEL SERVICIO', ['bold' => true]);
        $section->addText($invoice->description);

        $section->addTextBreak(1);

        // Invoice details table
        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        $table->addRow();

        $table->addCell(5000)->addText('Descripción', ['bold' => true]);
        $table->addCell(1500)->addText('Cantidad', ['bold' => true]);
        $table->addCell(2000)->addText('Precio unitario', ['bold' => true]);
        $table->addCell(2000)->addText('Subtotal', ['bold' => true]);

        foreach ($invoice->details as $detail) {
            $table->addRow();

            $table->addCell(5000)->addText($detail->description);
            $table->addCell(1500)->addText((string) $detail->quantity);

            $table->addCell(2000)->addText(
                '₡' . number_format((float) $detail->unit_price, 2)
            );

            $table->addCell(2000)->addText(
                '₡' . number_format((float) $detail->subtotal, 2)
            );
        }

        $section->addTextBreak(1);

        // Invoice totals
        $section->addText(
            'Subtotal: ₡' . number_format((float) $subtotal, 2),
            [],
            ['alignment' => Jc::END]
        );

        $section->addText(
            'IVA (13%): ₡' . number_format((float) $taxAmount, 2),
            [],
            ['alignment' => Jc::END]
        );

        $section->addText(
            'TOTAL: ₡' . number_format((float) $total, 2),
            ['bold' => true, 'size' => 14],
            ['alignment' => Jc::END]
        );

        // Save document
        $filePath = 'invoices/' . $invoice->invoice_id . '.docx';

        $directory = storage_path('app/public/invoices');

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'invoice_');

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);

        Storage::disk('public')->put(
            $filePath,
            file_get_contents($tempFile)
        );

        unlink($tempFile);

        return $filePath;
    }


    /**
     * Create an invoice query using LEFT JOIN.
     */
    private function invoiceQuery(): Builder
    {
        return $this->invoiceRepository->query()
            ->leftJoin('client', 'invoices.client_id', '=', 'client.client_id')
            ->leftJoin('users', 'invoices.user_id', '=', 'users.user_id')
            ->select(
                'invoices.*',
                'client.name as client_name',
                'users.name as user_name'
            );
    }

    /**
     * Get all invoices.
     */
    public function getAll(): Collection
    {
        return $this->invoiceQuery()->get();
    }

    /**
     * Get an invoice by its ID.
     */
    public function findById(string $id): Invoice
    {
        return $this->invoiceRepository->findById($id, ['client', 'vehicle', 'user', 'details']);
    }

    /**
     * Create an invoice with its details.
     * Create the docuemnt pdf or docx.
     * Create and send the email.
     */

    public function create(array $data): Invoice
    {
        // 1. Create invoice and save its details
        $invoice = DB::transaction(function () use ($data) {

            $details = $data['details'] ?? [];
            unset($data['details']);

            $subtotal = collect($details)->sum(function ($detail) {
                return $detail['quantity'] * $detail['unit_price'];
            });

            $taxRate = 0.13; // 13% tax rate
            $taxAmount = round($subtotal * $taxRate, 2);

            $data['amount'] = round($subtotal + $taxAmount, 2);

            $invoice = $this->invoiceRepository->create($data);

            foreach ($details as $detail) {
                $detail['invoice_id'] = $invoice->invoice_id;

                $this->invoiceDetailService->create($detail);
            }

            return $invoice;
        });

        // 2. Load invoice relationships
        $invoice->load([
            'client',
            'vehicle',
            'user',
            'details'
        ]);

        // 3. Generate invoice document
        if ($invoice->document_format === DocumentFormat::PDF) {

            $pdf = Pdf::loadView('business.invoices.pdf', [
                'invoice' => $invoice
            ]);

            $filePath = 'invoices/' . $invoice->invoice_id . '.pdf';

            Storage::disk('public')->put(
                $filePath,
                $pdf->output()
            );

            $invoice->file_path = $filePath;
            $invoice->save();
        } elseif ($invoice->document_format === DocumentFormat::DOCX) {

            $filePath = $this->generateDocx($invoice);

            $invoice->file_path = $filePath;
            $invoice->save();
        }

        // 4. Send invoice automatically by email
        try {

            $this->mailService->sendInvoice($invoice->invoice_id);

            $invoice->setAttribute('email_sent', true);
        } catch (\Throwable $exception) {

            report($exception);

            $invoice->setAttribute('email_sent', false);
        }

        // 5. Return invoice
        return $invoice;
    }


    /**
     * Update an invoice.
     */
    public function update(Invoice $invoice, array $data): bool
    {
        return $this->invoiceRepository->update($invoice, $data);
    }

    /**
     * Delete an invoice.
     */
    public function delete(Invoice $invoice): bool
    {
        return $this->invoiceRepository->delete($invoice);
    }
}
