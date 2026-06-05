<x-layouts.app :title="'Invoice Details'" :heading="'Invoice Details'" :subheading="'Review billing record, linked project, and collected payments.'">
    <div class="surface">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-4 flex-wrap">
            <div>
                <h3 class="h5 mb-1">{{ $invoice->invoice_number }}</h3>
                <p class="text-secondary mb-0">{{ $invoice->client?->name }}{{ $invoice->project?->title ? ' - ' . $invoice->project->title : '' }}</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="status-pill status-{{ str($invoice->status)->slug() }}">{{ $invoice->status }}</span>
                <a href="{{ route('invoices.download', $invoice) }}" class="btn btn-outline-dark btn-sm">Download PDF</a>
                @can('invoices.update')
                    <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-dark btn-sm">Edit</a>
                @endcan
                @role('Super Admin')
                    <form method="POST" action="{{ route('invoices.destroy', $invoice) }}" onsubmit="return confirm('Delete this invoice?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm">Delete</button>
                    </form>
                @endrole
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="mini-panel h-100">
                    <div class="mini-label">Dates</div>
                    <div>Issued: {{ optional($invoice->invoice_date)->format('d M Y') }}</div>
                    <div>Due: {{ optional($invoice->due_date)->format('d M Y') ?: '-' }}</div>
                    <div>Project: {{ $invoice->project?->title ?? 'General Billing' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mini-panel h-100">
                    <div class="mini-label">Amounts</div>
                    <div>Total: LKR {{ number_format((float) $invoice->total_amount, 2) }}</div>
                    <div>Paid: LKR {{ number_format((float) $invoice->paid_amount, 2) }}</div>
                    <div>Balance: LKR {{ number_format((float) $invoice->balance_due, 2) }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mini-panel h-100">
                    <div class="mini-label">Client Details</div>
                    <div>Name: {{ $invoice->client?->name ?? '-' }}</div>
                    <div>Company: {{ $invoice->client?->company_name ?? '-' }}</div>
                    <div>Email: {{ $invoice->client?->email ?? '-' }}</div>
                    <div>Phone: {{ $invoice->client?->phone ?? '-' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mini-panel h-100">
                    <div class="mini-label">Commercial Notes</div>
                    <div class="mb-2" style="white-space: pre-line;">{{ $invoice->notes ?: 'No notes added.' }}</div>
                    <div class="mini-label">Terms</div>
                    <div style="white-space: pre-line;">{{ $invoice->terms_and_conditions ?: 'No terms and conditions added.' }}</div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
