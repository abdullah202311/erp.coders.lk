<x-layouts.app :title="'Payment Details'" :heading="'Payment Details'" :subheading="'Review payment capture, linked invoice, and settlement status.'">
    <div class="surface">
        <div class="d-flex justify-content-end mb-4">
            @role('Super Admin')
                <form method="POST" action="{{ route('payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">Delete Payment</button>
                </form>
            @endrole
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="mini-panel h-100">
                    <div class="mini-label">Linked Records</div>
                    <div>Client: {{ $payment->client?->name }}</div>
                    <div>Project: {{ $payment->project?->title }}</div>
                    <div>Invoice: {{ $payment->invoice?->invoice_number ?? 'Not linked' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mini-panel h-100">
                    <div class="mini-label">Amounts</div>
                    <div>Amount: LKR {{ number_format((float) $payment->amount, 2) }}</div>
                    <div>Paid: LKR {{ number_format((float) $payment->paid_amount, 2) }}</div>
                    <div>Balance: LKR {{ number_format((float) $payment->balance_amount, 2) }}</div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
