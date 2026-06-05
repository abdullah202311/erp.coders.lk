<x-layouts.app :title="'Invoices'" :heading="'Invoice Management'" :subheading="'Track client billing, due dates, and receivable balances.'">
    <div class="surface">
        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-4">
            <div>
                <h3 class="h5 mb-1">Invoices</h3>
                <p class="text-secondary mb-0">Manage billing records for CRM and project delivery.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @role('Super Admin')
                    <form id="bulk-invoices-form" method="POST" action="{{ route('invoices.bulk-destroy') }}" onsubmit="return confirm('Delete all selected invoices?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" id="bulk-invoices-submit" disabled>Delete Selected</button>
                    </form>
                @endrole
                @can('invoices.create')
                    <a href="{{ route('invoices.create') }}" class="btn btn-dark">Create Invoice</a>
                @endcan
            </div>
        </div>

        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-9">
                <input type="text" class="form-control" name="search" value="{{ $search }}" placeholder="Search by invoice number, client, or project">
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-outline-dark">Search</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        @role('Super Admin')
                            <th style="width: 42px;">
                                <input type="checkbox" class="form-check-input" id="select-all-invoices">
                            </th>
                        @endrole
                        <th>Invoice</th>
                        <th>Client</th>
                        <th>Project</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Balance</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                        <tr>
                            @role('Super Admin')
                                <td>
                                    <input type="checkbox" class="form-check-input bulk-invoice-checkbox" form="bulk-invoices-form" name="ids[]" value="{{ $invoice->id }}">
                                </td>
                            @endrole
                            <td>
                                <div class="fw-semibold">{{ $invoice->invoice_number }}</div>
                                <div class="small text-secondary">{{ optional($invoice->invoice_date)->format('d M Y') }}</div>
                            </td>
                            <td>{{ $invoice->client?->name }}</td>
                            <td>{{ $invoice->project?->title ?? 'General Billing' }}</td>
                            <td><span class="status-pill status-{{ str($invoice->status)->slug() }}">{{ $invoice->status }}</span></td>
                            <td>LKR {{ number_format((float) $invoice->total_amount, 2) }}</td>
                            <td>LKR {{ number_format((float) $invoice->balance_due, 2) }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                    <a href="{{ route('invoices.download', $invoice) }}" class="btn btn-sm btn-outline-secondary">Download</a>
                                    @can('invoices.update')
                                        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                    @endcan
                                    @role('Super Admin')
                                        <form method="POST" action="{{ route('invoices.destroy', $invoice) }}" onsubmit="return confirm('Delete this invoice?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    @endrole
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole('Super Admin') ? 8 : 7 }}" class="text-center text-secondary py-4">No invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $invoices->links() }}
    </div>

    @role('Super Admin')
        @push('scripts')
            <script>
                (() => {
                    const selectAll = document.getElementById('select-all-invoices');
                    const checkboxes = Array.from(document.querySelectorAll('.bulk-invoice-checkbox'));
                    const submit = document.getElementById('bulk-invoices-submit');

                    const sync = () => {
                        const checked = checkboxes.filter((checkbox) => checkbox.checked).length;
                        submit.disabled = checked === 0;
                        if (selectAll) {
                            selectAll.checked = checked > 0 && checked === checkboxes.length;
                            selectAll.indeterminate = checked > 0 && checked < checkboxes.length;
                        }
                    };

                    selectAll?.addEventListener('change', () => {
                        checkboxes.forEach((checkbox) => checkbox.checked = selectAll.checked);
                        sync();
                    });

                    checkboxes.forEach((checkbox) => checkbox.addEventListener('change', sync));
                    sync();
                })();
            </script>
        @endpush
    @endrole
</x-layouts.app>
