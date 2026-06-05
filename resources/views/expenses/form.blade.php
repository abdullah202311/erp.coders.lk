<x-layouts.app :title="$mode === 'create' ? 'Record Expense' : 'Edit Expense'" :heading="$mode === 'create' ? 'Record Expense' : 'Edit Expense'" :subheading="'Finance scaffold for cost capture and project profitability updates.'">
    <div class="surface">
        <form method="POST" action="{{ $mode === 'create' ? route('expenses.store') : route('expenses.update', $expense) }}" class="row g-3">
            @csrf
            @if ($mode === 'edit')
                @method('PUT')
            @endif
            <div class="col-md-6">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" name="title" value="{{ old('title', $expense->title) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select class="form-select" name="category" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(old('category', $expense->category ?: 'Other') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Project</label>
                <select class="form-select" name="project_id">
                    <option value="">General Expense</option>
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}" @selected((string) old('project_id', $expense->project_id) === (string) $project->id)>{{ $project->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Expense Date</label>
                <input type="date" class="form-control" name="expense_date" value="{{ old('expense_date', optional($expense->expense_date)->format('Y-m-d') ?? now()->toDateString()) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Amount</label>
                <input type="number" step="0.01" min="0.01" class="form-control" name="amount" value="{{ old('amount', $expense->amount ?? 0) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Receipt Path</label>
                <input type="text" class="form-control" name="receipt_path" value="{{ old('receipt_path', $expense->receipt_path) }}" placeholder="storage/app/public/...">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="4">{{ old('description', $expense->description) }}</textarea>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-dark">{{ $mode === 'create' ? 'Save Expense' : 'Update Expense' }}</button>
                <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
