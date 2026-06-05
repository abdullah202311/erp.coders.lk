<x-layouts.app :title="'Quotations'" :heading="'Quotation Management'" :subheading="'Create, send, and track client quotations before invoice conversion.'">
    <div class="surface">
        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-4">
            <div>
                <h3 class="h5 mb-1">Quotations</h3>
                <p class="text-secondary mb-0">Printable commercial proposals for projects, retainers, and custom development work.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @role('Super Admin')
                    <form id="bulk-quotations-form" method="POST" action="{{ route('quotations.bulk-destroy') }}" onsubmit="return confirm('Delete all selected quotations?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" id="bulk-quotations-submit" disabled>Delete Selected</button>
                    </form>
                @endrole
                @can('quotations.create')
                    <a href="{{ route('quotations.create') }}" class="btn btn-dark">Create Quotation</a>
                @endcan
            </div>
        </div>

        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-9">
                <input type="text" class="form-control" name="search" value="{{ $search }}" placeholder="Search by quotation number, client, or project">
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
                                <input type="checkbox" class="form-check-input" id="select-all-quotations">
                            </th>
                        @endrole
                        <th>Quotation</th>
                        <th>Client</th>
                        <th>Project</th>
                        <th>Valid Until</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($quotations as $quotation)
                        <tr>
                            @role('Super Admin')
                                <td>
                                    <input type="checkbox" class="form-check-input bulk-quotation-checkbox" form="bulk-quotations-form" name="ids[]" value="{{ $quotation->id }}">
                                </td>
                            @endrole
                            <td>
                                <div class="fw-semibold">{{ $quotation->quotation_number }}</div>
                                <div class="small text-secondary">{{ optional($quotation->quotation_date)->format('d M Y') }}</div>
                            </td>
                            <td>{{ $quotation->client?->name }}</td>
                            <td>{{ $quotation->project_title ?: ($quotation->project?->title ?? 'Custom Proposal') }}</td>
                            <td>{{ optional($quotation->valid_until)->format('d M Y') ?: '-' }}</td>
                            <td><span class="status-pill status-{{ str($quotation->status)->slug() }}">{{ $quotation->status }}</span></td>
                            <td>LKR {{ number_format((float) $quotation->total_amount, 2) }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                                    <a href="{{ route('quotations.show', $quotation) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                    <a href="{{ route('quotations.download', $quotation) }}" class="btn btn-sm btn-outline-secondary">Download</a>
                                    <a href="{{ route('quotations.print', $quotation) }}" class="btn btn-sm btn-outline-secondary" target="_blank">Print</a>
                                    @can('quotations.update')
                                        <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                    @endcan
                                    @role('Super Admin')
                                        <form method="POST" action="{{ route('quotations.destroy', $quotation) }}" onsubmit="return confirm('Delete this quotation?');">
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
                            <td colspan="{{ auth()->user()->hasRole('Super Admin') ? 8 : 7 }}" class="text-center text-secondary py-4">No quotations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $quotations->links() }}
    </div>

    @role('Super Admin')
        @push('scripts')
            <script>
                (() => {
                    const selectAll = document.getElementById('select-all-quotations');
                    const checkboxes = Array.from(document.querySelectorAll('.bulk-quotation-checkbox'));
                    const submit = document.getElementById('bulk-quotations-submit');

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
