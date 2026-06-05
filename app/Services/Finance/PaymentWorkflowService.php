<?php

namespace App\Services\Finance;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentWorkflowService
{
    public function create(array $data, ?User $actor = null): Payment
    {
        return DB::transaction(function () use ($data, $actor): Payment {
            $payment = Payment::create($this->buildPayload($data, null, $actor));
            $this->syncInvoice($payment->invoice);

            return $payment->fresh(['client', 'project', 'invoice']);
        });
    }

    public function update(Payment $payment, array $data, ?User $actor = null): Payment
    {
        return DB::transaction(function () use ($payment, $data, $actor): Payment {
            $previousInvoice = $payment->invoice;
            $payment->update($this->buildPayload($data, $payment, $actor));

            if ($previousInvoice && $previousInvoice->isNot($payment->invoice)) {
                $this->syncInvoice($previousInvoice->fresh());
            }

            $this->syncInvoice($payment->invoice);

            return $payment->fresh(['client', 'project', 'invoice']);
        });
    }

    public function delete(Payment $payment): void
    {
        DB::transaction(function () use ($payment): void {
            $invoice = $payment->invoice;
            $payment->delete();
            $this->syncInvoice($invoice?->fresh());
        });
    }

    public function restore(Payment $payment): void
    {
        DB::transaction(function () use ($payment): void {
            $payment->restore();
            $this->syncInvoice($payment->invoice?->fresh());
        });
    }

    private function buildPayload(array $data, ?Payment $payment = null, ?User $actor = null): array
    {
        $amount = (float) ($data['amount'] ?? 0);
        $paidAmount = (float) ($data['paid_amount'] ?? 0);
        $discountAmount = (float) ($data['discount_amount'] ?? 0);
        $refundAmount = (float) ($data['refund_amount'] ?? 0);
        $balanceAmount = max($amount - $paidAmount - $discountAmount + $refundAmount, 0);

        return [
            'project_id' => $data['project_id'],
            'client_id' => $data['client_id'],
            'invoice_id' => $data['invoice_id'] ?: null,
            'promotion_id' => $data['promotion_id'] ?? null,
            'amount' => $amount,
            'paid_amount' => $paidAmount,
            'balance_amount' => $balanceAmount,
            'discount_amount' => $discountAmount,
            'refund_amount' => $refundAmount,
            'payment_method' => $data['payment_method'],
            'payment_date' => $data['payment_date'],
            'due_date' => $data['due_date'] ?? null,
            'status' => $refundAmount > 0 ? 'Refunded' : ($balanceAmount <= 0 ? 'Paid' : ($paidAmount > 0 ? 'Partially Paid' : ($data['status'] ?? 'Pending'))),
            'promotion_note' => $data['promotion_note'] ?? null,
            'notes' => $data['notes'] ?? null,
            'recorded_by' => $actor?->id ?? $payment?->recorded_by,
        ];
    }

    private function syncInvoice(?Invoice $invoice): void
    {
        if (! $invoice) {
            return;
        }

        $aggregates = $invoice->payments()
            ->selectRaw('COALESCE(SUM(paid_amount), 0) as total_paid')
            ->first();

        $paidAmount = (float) ($aggregates->total_paid ?? 0);
        $balanceDue = max((float) $invoice->total_amount - $paidAmount, 0);

        $invoice->update([
            'paid_amount' => $paidAmount,
            'balance_due' => $balanceDue,
            'status' => $balanceDue <= 0 ? 'Paid' : ($paidAmount > 0 ? 'Partially Paid' : 'Pending'),
        ]);
    }
}
