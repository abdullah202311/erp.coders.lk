<?php

namespace App\Services\Finance;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Support\Str;

class InvoiceWorkflowService
{
    public function create(array $data, ?User $actor = null): Invoice
    {
        $payload = $this->buildPayload($data);
        $payload['invoice_number'] = $payload['invoice_number'] ?: $this->generateInvoiceNumber();
        $payload['created_by'] = $actor?->id;

        return Invoice::create($payload)->fresh(['client', 'project']);
    }

    public function update(Invoice $invoice, array $data): Invoice
    {
        $invoice->update($this->buildPayload($data, $invoice));

        return $invoice->fresh(['client', 'project']);
    }

    private function buildPayload(array $data, ?Invoice $invoice = null): array
    {
        $subtotal = (float) ($data['subtotal'] ?? 0);
        $discountAmount = (float) ($data['discount_amount'] ?? 0);
        $paidAmount = (float) ($data['paid_amount'] ?? $invoice?->paid_amount ?? 0);
        $totalAmount = (float) ($data['total_amount'] ?? max($subtotal - $discountAmount, 0));
        $balanceDue = max($totalAmount - $paidAmount, 0);

        return [
            'invoice_number' => $data['invoice_number'] ?? $invoice?->invoice_number,
            'client_id' => $data['client_id'],
            'project_id' => $data['project_id'] ?: null,
            'invoice_date' => $data['invoice_date'],
            'due_date' => $data['due_date'] ?? null,
            'status' => $balanceDue <= 0 ? 'Paid' : ($paidAmount > 0 ? 'Partially Paid' : ($data['status'] ?? 'Pending')),
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'paid_amount' => $paidAmount,
            'balance_due' => $balanceDue,
            'total_amount' => $totalAmount,
            'terms_and_conditions' => $data['terms_and_conditions'] ?? null,
            'notes' => $data['notes'] ?? null,
        ];
    }

    private function generateInvoiceNumber(): string
    {
        return 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5));
    }
}
