<x-layouts.app :title="'Expenses'" :heading="'Expense Management'" :subheading="'Track operational cost, project spend, and profitability impact.'">
    <div class="surface">
        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-4">
            <div>
                <h3 class="h5 mb-1">Expenses</h3>
                <p class="text-secondary mb-0">Operational and project-level outgoing cost records.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @role('Super Admin')
                    <form id="bulk-expenses-form" method="POST" action="{{ route('expenses.bulk-destroy') }}" onsubmit="return confirm('Delete all selected expenses?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" id="bulk-expenses-submit" disabled>Delete Selected</button>
                    </form>
                @endrole
                @can('expenses.create')
                    <a href="{{ route('expenses.create') }}" class="btn btn-dark">Record Expense</a>
                @endcan
            </div>
        </div>

        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-9">
                <input type="text" class="form-control" name="search" value="{{ $search }}" placeholder="Search by title, category, or project">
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
                                <input type="checkbox" class="form-check-input" id="select-all-expenses">
                            </th>
                        @endrole
                        <th>Date</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Project</th>
                        <th>Amount</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($expenses as $expense)
                        <tr>
                            @role('Super Admin')
                                <td>
                                    <input type="checkbox" class="form-check-input bulk-expense-checkbox" form="bulk-expenses-form" name="ids[]" value="{{ $expense->id }}">
                                </td>
                            @endrole
                            <td>{{ optional($expense->expense_date)->format('d M Y') }}</td>
                            <td>{{ $expense->title }}</td>
                            <td>{{ $expense->category }}</td>
                            <td>{{ $expense->project?->title ?? 'General Expense' }}</td>
                            <td>LKR {{ number_format((float) $expense->amount, 2) }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                                    <a href="{{ route('expenses.show', $expense) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                    @can('expenses.update')
                                        <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                    @endcan
                                    @role('Super Admin')
                                        <form method="POST" action="{{ route('expenses.destroy', $expense) }}" onsubmit="return confirm('Delete this expense?');">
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
                            <td colspan="{{ auth()->user()->hasRole('Super Admin') ? 7 : 6 }}" class="text-center text-secondary py-4">No expenses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $expenses->links() }}
    </div>

    @role('Super Admin')
        @push('scripts')
            <script>
                (() => {
                    const selectAll = document.getElementById('select-all-expenses');
                    const checkboxes = Array.from(document.querySelectorAll('.bulk-expense-checkbox'));
                    const submit = document.getElementById('bulk-expenses-submit');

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
