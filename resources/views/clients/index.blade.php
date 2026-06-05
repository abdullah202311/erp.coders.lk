<x-layouts.app :title="'Clients'" :heading="'Client Management'" :subheading="'CRM records, account status, and commercial history.'">
    <div class="surface mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search clients" value="{{ $search }}">
                <button class="btn btn-outline-dark">Search</button>
            </form>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @role('Super Admin')
                    <form id="bulk-clients-form" method="POST" action="{{ route('clients.bulk-destroy') }}" onsubmit="return confirm('Delete all selected clients?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" id="bulk-clients-submit" disabled>Delete Selected</button>
                    </form>
                @endrole
                <a href="{{ route('clients.create') }}" class="btn btn-primary">Add Client</a>
            </div>
        </div>
    </div>

    <div class="surface table-shell">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        @role('Super Admin')
                            <th style="width: 42px;">
                                <input type="checkbox" class="form-check-input" id="select-all-clients">
                            </th>
                        @endrole
                        <th>Client</th>
                        <th>Status</th>
                        <th>Projects</th>
                        <th>Payments</th>
                        <th>Contact</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clients as $client)
                        <tr>
                            @role('Super Admin')
                                <td>
                                    <input type="checkbox" class="form-check-input bulk-client-checkbox" form="bulk-clients-form" name="ids[]" value="{{ $client->id }}">
                                </td>
                            @endrole
                            <td>
                                <div class="fw-semibold">{{ $client->name }}</div>
                                <div class="text-secondary small">{{ $client->company_name ?: 'No company name' }}</div>
                            </td>
                            <td><span class="status-pill status-{{ $client->status }} text-uppercase">{{ $client->status }}</span></td>
                            <td>{{ $client->projects_count }}</td>
                            <td>{{ $client->payments_count }}</td>
                            <td>
                                <div>{{ $client->email ?: '-' }}</div>
                                <div class="text-secondary small">{{ $client->phone ?: '-' }}</div>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                                    <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-outline-dark">View</a>
                                    @can('clients.update')
                                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    @endcan
                                    @role('Super Admin')
                                        <form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('Delete this client?');">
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
                            <td colspan="{{ auth()->user()->hasRole('Super Admin') ? 7 : 6 }}" class="text-center text-secondary py-4">No client records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pt-3">{{ $clients->links() }}</div>
    </div>

    @role('Super Admin')
        @push('scripts')
            <script>
                (() => {
                    const selectAll = document.getElementById('select-all-clients');
                    const checkboxes = Array.from(document.querySelectorAll('.bulk-client-checkbox'));
                    const submit = document.getElementById('bulk-clients-submit');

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
