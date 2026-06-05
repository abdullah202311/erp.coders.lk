<x-layouts.app :title="'Payments'" :heading="'Payment Management'" :subheading="'Track collections, payment methods, and invoice settlement.'">
    <div class="surface">
        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-4">
            <div>
                <h3 class="h5 mb-1">Payments</h3>
                <p class="text-secondary mb-0">Recorded cash flow against projects and invoices.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @role('Super Admin')
                    <form id="bulk-payments-form" method="POST" action="{{ route('payments.bulk-destroy') }}" onsubmit="return confirm('Delete all selected payments?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" id="bulk-payments-submit" disabled>Delete Selected</button>
                    </form>
                @endrole
                @can('payments.create')
                    <a href="{{ route('payments.create') }}" class="btn btn-dark">Record Payment</a>
                @endcan
            </div>
        </div>

        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-9">
                <input type="text" class="form-control" name="search" value="{{ $search }}" placeholder="Search by client, project, or method">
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
                                <input type="checkbox" class="form-check-input" id="select-all-payments">
                            </th>
                        @endrole
                        <th>Date</th>
                        <th>Client</th>
                        <th>Project</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Paid</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            @role('Super Admin')
                                <td>
                                    <input type="checkbox" class="form-check-input bulk-payment-checkbox" form="bulk-payments-form" name="ids[]" value="{{ $payment->id }}">
                                </td>
                            @endrole
                            <td>{{ optional($payment->payment_date)->format('d M Y') }}</td>
                            <td>{{ $payment->client?->name }}</td>
                            <td>{{ $payment->project?->title }}</td>
                            <td>{{ $payment->payment_method }}</td>
                            <td><span class="status-pill status-{{ str($payment->status)->slug() }}">{{ $payment->status }}</span></td>
                            <td>LKR {{ number_format((float) $payment->paid_amount, 2) }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                                    <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                    @can('payments.update')
                                        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                    @endcan
                                    @role('Super Admin')
                                        <form method="POST" action="{{ route('payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment?');">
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
                            <td colspan="{{ auth()->user()->hasRole('Super Admin') ? 8 : 7 }}" class="text-center text-secondary py-4">No payments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $payments->links() }}
    </div>

    @role('Super Admin')
        @push('scripts')
            <script>
                (() => {
                    const selectAll = document.getElementById('select-all-payments');
                    const checkboxes = Array.from(document.querySelectorAll('.bulk-payment-checkbox'));
                    const submit = document.getElementById('bulk-payments-submit');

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
