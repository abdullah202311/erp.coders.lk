<x-layouts.app :title="'Trash'" :heading="'Trash & Restore'" :subheading="'Recover archived records across clients, projects, and finance modules.'">
    <div class="surface mb-4">
        <div class="row g-3">
            @foreach ($types as $key => $config)
                <div class="col-md-4 col-xl-2">
                    <a href="{{ route('trash.index', ['type' => $key]) }}" class="text-decoration-none">
                        <div class="mini-panel h-100 {{ $type === $key ? 'border-dark' : '' }}">
                            <div class="mini-label">{{ $config['label'] }}</div>
                            <div class="h3 mt-2 mb-0">{{ number_format($counts[$key] ?? 0) }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <div class="surface">
        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-4">
            <div>
                <h3 class="h5 mb-1">{{ $types[$type]['label'] }} Trash</h3>
                <p class="text-secondary mb-0">Restore archived {{ strtolower($types[$type]['label']) }} back into the system.</p>
            </div>
            <form id="bulk-restore-form" method="POST" action="{{ route('trash.bulk-restore', ['type' => $type]) }}" onsubmit="return confirm('Restore all selected records?');">
                @csrf
                <button class="btn btn-outline-dark" id="bulk-restore-submit" disabled>Restore Selected</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th style="width: 42px;">
                            <input type="checkbox" class="form-check-input" id="select-all-trash">
                        </th>
                        <th>Record</th>
                        <th>Meta</th>
                        <th>Deleted At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        @php($display = $types[$type]['display']($item))
                        <tr>
                            <td>
                                <input type="checkbox" class="form-check-input bulk-trash-checkbox" form="bulk-restore-form" name="ids[]" value="{{ $item->id }}">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $display['title'] }}</div>
                                <div class="text-secondary small">{{ $display['subtitle'] }}</div>
                            </td>
                            <td>{{ $display['meta'] }}</td>
                            <td>{{ optional($item->deleted_at)->format('d M Y h:i A') ?: '-' }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('trash.restore', ['type' => $type, 'id' => $item->id]) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-primary">Restore</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">No archived {{ strtolower($types[$type]['label']) }} found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-3">
            {{ $items->links() }}
        </div>
    </div>

    @push('scripts')
        <script>
            (() => {
                const selectAll = document.getElementById('select-all-trash');
                const checkboxes = Array.from(document.querySelectorAll('.bulk-trash-checkbox'));
                const submit = document.getElementById('bulk-restore-submit');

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
</x-layouts.app>
