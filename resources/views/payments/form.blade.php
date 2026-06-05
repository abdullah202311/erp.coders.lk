<x-layouts.app :title="$mode === 'create' ? 'Record Payment' : 'Edit Payment'" :heading="$mode === 'create' ? 'Record Payment' : 'Edit Payment'" :subheading="'Finance workflow scaffold for payment capture and invoice reconciliation.'">
    <div class="surface">
        <form method="POST" action="{{ $mode === 'create' ? route('payments.store') : route('payments.update', $payment) }}" class="row g-3">
            @csrf
            @if ($mode === 'edit')
                @method('PUT')
            @endif
            <div class="col-md-6">
                <label class="form-label">Client</label>
                <select class="form-select" name="client_id" required>
                    <option value="">Select client</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected((string) old('client_id', $payment->client_id) === (string) $client->id)>{{ $client->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Project</label>
                <select class="form-select" name="project_id" required>
                    <option value="">Select project</option>
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}" @selected((string) old('project_id', $payment->project_id) === (string) $project->id)>{{ $project->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Linked Invoice</label>
                <select class="form-select" name="invoice_id">
                    <option value="">No linked invoice</option>
                    @foreach ($invoices as $invoice)
                        <option value="{{ $invoice->id }}" @selected((string) old('invoice_id', $payment->invoice_id) === (string) $invoice->id)>{{ $invoice->invoice_number }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Payment Method</label>
                <select class="form-select" name="payment_method" required>
                    @foreach ($methods as $method)
                        <option value="{{ $method }}" @selected(old('payment_method', $payment->payment_method ?: 'Cash') === $method)>{{ $method }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Amount</label>
                <input type="number" step="0.01" min="0" class="form-control" name="amount" value="{{ old('amount', $payment->amount ?? 0) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Paid Amount</label>
                <input type="number" step="0.01" min="0" class="form-control" name="paid_amount" value="{{ old('paid_amount', $payment->paid_amount ?? 0) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Discount</label>
                <input type="number" step="0.01" min="0" class="form-control" name="discount_amount" value="{{ old('discount_amount', $payment->discount_amount ?? 0) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Refund</label>
                <input type="number" step="0.01" min="0" class="form-control" name="refund_amount" value="{{ old('refund_amount', $payment->refund_amount ?? 0) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Payment Date</label>
                <input type="date" class="form-control" name="payment_date" value="{{ old('payment_date', optional($payment->payment_date)->format('Y-m-d') ?? now()->toDateString()) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Due Date</label>
                <input type="date" class="form-control" name="due_date" value="{{ old('due_date', optional($payment->due_date)->format('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $payment->status ?: 'Pending') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Promotion Note</label>
                <textarea class="form-control" name="promotion_note" rows="2">{{ old('promotion_note', $payment->promotion_note) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea class="form-control" name="notes" rows="3">{{ old('notes', $payment->notes) }}</textarea>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-dark">{{ $mode === 'create' ? 'Save Payment' : 'Update Payment' }}</button>
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
