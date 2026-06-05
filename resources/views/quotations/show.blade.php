<x-layouts.app :title="'Quotation Details'" :heading="'Quotation Details'" :subheading="'Review quotation scope, commercial terms, and client-facing printable output.'">
    <div class="surface">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-4 flex-wrap">
            <div>
                <h3 class="h5 mb-1">{{ $quotation->quotation_number }}</h3>
                <p class="text-secondary mb-0">{{ $quotation->client?->name }}{{ $quotation->project_title ? ' • ' . $quotation->project_title : '' }}</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="status-pill status-{{ str($quotation->status)->slug() }}">{{ $quotation->status }}</span>
                <a href="{{ route('quotations.download', $quotation) }}" class="btn btn-outline-dark btn-sm">Download PDF</a>
                <a href="{{ route('quotations.print', $quotation) }}" class="btn btn-outline-dark btn-sm" target="_blank">Print</a>
                @can('quotations.update')
                    <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-dark btn-sm">Edit</a>
                @endcan
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="mini-panel h-100">
                    <div class="mini-label mb-2">Quotation Summary</div>
                    <div class="mb-1">Quotation Date: {{ optional($quotation->quotation_date)->format('d M Y') }}</div>
                    <div class="mb-1">Valid Until: {{ optional($quotation->valid_until)->format('d M Y') ?: '-' }}</div>
                    <div class="mb-1">Created By: {{ $quotation->createdBy?->name ?? 'System' }}</div>
                    <div>Linked Project: {{ $quotation->project?->title ?? 'Not linked' }}</div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mini-panel h-100">
                    <div class="mini-label mb-2">Commercial Values</div>
                    <div class="mb-1">Price: LKR {{ number_format((float) $quotation->subtotal, 2) }}</div>
                    <div class="mb-1">Discount: LKR {{ number_format((float) $quotation->discount_amount, 2) }}</div>
                    <div class="fw-semibold">Total: LKR {{ number_format((float) $quotation->total_amount, 2) }}</div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="mini-panel h-100">
                    <div class="mini-label mb-2">Client Details</div>
                    <div class="mb-1">Name: {{ $quotation->client?->name ?? '-' }}</div>
                    <div class="mb-1">Company: {{ $quotation->client?->company_name ?? '-' }}</div>
                    <div class="mb-1">Email: {{ $quotation->client?->email ?? '-' }}</div>
                    <div class="mb-1">Phone: {{ $quotation->client?->phone ?? '-' }}</div>
                    <div>Address: {{ $quotation->client?->address ?? '-' }}</div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="mini-panel h-100">
                    <div class="mini-label mb-2">Project Details</div>
                    <div class="fw-semibold mb-2">{{ $quotation->project_title ?: ($quotation->project?->title ?? 'Project scope not specified') }}</div>
                    <div class="text-secondary" style="white-space: pre-line;">{{ $quotation->project_description ?: ($quotation->project?->description ?? 'No project description captured.') }}</div>
                </div>
            </div>

            <div class="col-12">
                <div class="mini-panel">
                    <div class="mini-label mb-2">Technologies</div>
                    <div style="white-space: pre-line;">{{ $quotation->technologies_summary ?: ($quotation->project?->technologies_summary ?? 'No technologies listed.') }}</div>
                </div>
            </div>

            <div class="col-12">
                <div class="mini-panel">
                    <div class="mini-label mb-2">Notes</div>
                    <div style="white-space: pre-line;">{{ $quotation->notes ?: 'No notes added.' }}</div>
                </div>
            </div>

            <div class="col-12">
                <div class="mini-panel">
                    <div class="mini-label mb-2">Terms and Conditions</div>
                    <div style="white-space: pre-line;">{{ $quotation->terms_and_conditions ?: 'No terms and conditions added.' }}</div>
                </div>
            </div>
        </div>

        @role('Super Admin')
            <div class="mt-4 pt-3 border-top">
                <form method="POST" action="{{ route('quotations.destroy', $quotation) }}" onsubmit="return confirm('Archive this quotation?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger">Delete Quotation</button>
                </form>
            </div>
        @endrole
    </div>
</x-layouts.app>
