<x-layouts.app :title="'Expense Details'" :heading="'Expense Details'" :subheading="'Review operational cost and linked project impact.'">
    <div class="surface">
        <div class="d-flex justify-content-end mb-4">
            @role('Super Admin')
                <form method="POST" action="{{ route('expenses.destroy', $expense) }}" onsubmit="return confirm('Delete this expense?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">Delete Expense</button>
                </form>
            @endrole
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="mini-panel h-100">
                    <div class="mini-label">Expense Record</div>
                    <div>Title: {{ $expense->title }}</div>
                    <div>Category: {{ $expense->category }}</div>
                    <div>Date: {{ optional($expense->expense_date)->format('d M Y') }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mini-panel h-100">
                    <div class="mini-label">Impact</div>
                    <div>Amount: LKR {{ number_format((float) $expense->amount, 2) }}</div>
                    <div>Project: {{ $expense->project?->title ?? 'General Expense' }}</div>
                    <div>Receipt: {{ $expense->receipt_path ?: 'Not attached' }}</div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
