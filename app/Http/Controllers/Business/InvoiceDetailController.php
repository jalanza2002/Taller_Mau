<?php

namespace App\Http\Controllers\Business;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Services\Business\InvoiceDetailService;

class InvoiceDetailController extends Controller
{
    public function __construct(
        protected InvoiceDetailService $invoiceDetailService
    ) {}

    /**
     * Get details belonging to an invoice.
     */
    public function index(string $invoiceId)
    {
        $details = $this->invoiceDetailService
            ->getByInvoiceId($invoiceId);

        return response()->json($details);
    }

    /**
     * Store a new invoice detail.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'invoice_id' => ['required', 'uuid', 'exists:invoices,invoice_id'],
            'description' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $detail = $this->invoiceDetailService->create($data);

        return response()->json([
            'message' => 'Detalle agregado correctamente.',
            'detail' => $detail,
        ], 201);
    }

    /**
     * Update an invoice detail.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'description' => ['sometimes', 'required', 'string', 'max:255'],
            'quantity' => ['sometimes', 'required', 'numeric', 'gt:0'],
            'unit_price' => ['sometimes', 'required', 'numeric', 'min:0'],
        ]);

        $this->invoiceDetailService->update($id, $data);

        return response()->json([
            'message' => 'Detalle actualizado correctamente.',
        ]);
    }

    /**
     * Delete an invoice detail.
     */
    public function destroy(string $id)
    {
        $this->invoiceDetailService->delete($id);

        return response()->json([
            'message' => 'Detalle eliminado correctamente.',
        ]);
    }
}
