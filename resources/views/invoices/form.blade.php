<x-layouts.app :title="$mode === 'create' ? 'Create Invoice' : 'Edit Invoice'" :heading="$mode === 'create' ? 'Create Invoice' : 'Edit Invoice'" :subheading="'Finance workflow scaffold for invoice creation and receivable tracking.'">
    <div class="surface">
        <form method="POST" action="{{ $mode === 'create' ? route('invoices.store') : route('invoices.update', $invoice) }}" class="row g-3">
            @csrf
            @if ($mode === 'edit')
                @method('PUT')
            @endif
            <div class="col-md-6">
                <label class="form-label">Invoice Number</label>
                <input type="text" class="form-control" name="invoice_number" value="{{ old('invoice_number', $invoice->invoice_number) }}" placeholder="Auto-generated if empty">
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $invoice->status ?: 'Pending') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Client</label>
                <select class="form-select" name="client_id" required>
                    <option value="">Select client</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected((string) old('client_id', $invoice->client_id) === (string) $client->id)>{{ $client->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Project</label>
                <select class="form-select" name="project_id">
                    <option value="">General Billing</option>
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}" @selected((string) old('project_id', $invoice->project_id) === (string) $project->id)>{{ $project->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Invoice Date</label>
                <input type="date" class="form-control" name="invoice_date" value="{{ old('invoice_date', optional($invoice->invoice_date)->format('Y-m-d') ?? now()->toDateString()) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Due Date</label>
                <input type="date" class="form-control" name="due_date" value="{{ old('due_date', optional($invoice->due_date)->format('Y-m-d')) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Subtotal</label>
                <input type="number" step="0.01" min="0" class="form-control" name="subtotal" value="{{ old('subtotal', $invoice->subtotal ?? 0) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Discount</label>
                <input type="number" step="0.01" min="0" class="form-control" name="discount_amount" value="{{ old('discount_amount', $invoice->discount_amount ?? 0) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Paid Amount</label>
                <input type="number" step="0.01" min="0" class="form-control" name="paid_amount" value="{{ old('paid_amount', $invoice->paid_amount ?? 0) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Total Amount</label>
                <input type="number" step="0.01" min="0" class="form-control" name="total_amount" value="{{ old('total_amount', $invoice->total_amount ?? 0) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Terms</label>
                <textarea class="form-control" name="terms_and_conditions" rows="3">{{ old('terms_and_conditions', $invoice->terms_and_conditions) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea class="form-control" name="notes" rows="3">{{ old('notes', $invoice->notes) }}</textarea>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-dark">{{ $mode === 'create' ? 'Save Invoice' : 'Update Invoice' }}</button>
                <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
