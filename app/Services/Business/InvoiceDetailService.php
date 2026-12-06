<?php

namespace App\Services\Business;

use App\Models\InvoiceDetail;
use App\Repositories\Business\InvoiceDetailRepository;
use Illuminate\Database\Eloquent\Collection;

class InvoiceDetailService
{
    public function __construct(
        protected InvoiceDetailRepository $invoiceDetailRepository
    ) {}

    /**
     * Get all invoice details.
     */
    public function getAll(): Collection
    {
        return $this->invoiceDetailRepository->getAll();
    }

    /**
     * Get invoice details by invoice ID.
     */
    public function getByInvoiceId(string $invoiceId): Collection
    {
        return $this->invoiceDetailRepository
            ->query()
            ->where('invoice_id', $invoiceId)
            ->get();
    }

    /**
     * Find an invoice detail by ID.
     */
    public function findById(string $id): InvoiceDetail
    {
        return $this->invoiceDetailRepository->findById($id);
    }

    /**
     * Create an invoice detail.
     */
    public function create(array $data): InvoiceDetail
    {
        $data['subtotal'] = $data['quantity'] * $data['unit_price'];

        return $this->invoiceDetailRepository->create($data);
    }

    /**
     * Update an invoice detail.
     */
    public function update(string $id, array $data): bool
    {
        $detail = $this->invoiceDetailRepository->findById($id);

        if (isset($data['quantity']) || isset($data['unit_price'])) {
            $quantity = $data['quantity'] ?? $detail->quantity;
            $unitPrice = $data['unit_price'] ?? $detail->unit_price;

            $data['subtotal'] = $quantity * $unitPrice;
        }

        return $this->invoiceDetailRepository->update($detail, $data);
    }

    /**
     * Delete an invoice detail.
     */
    public function delete(string $id): bool
    {
        $detail = $this->invoiceDetailRepository->findById($id);

        return $this->invoiceDetailRepository->delete($detail);
    }
}
