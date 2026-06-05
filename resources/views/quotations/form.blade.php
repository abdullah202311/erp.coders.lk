<x-layouts.app :title="$mode === 'create' ? 'Create Quotation' : 'Edit Quotation'" :heading="$mode === 'create' ? 'Create Quotation' : 'Edit Quotation'" :subheading="'Prepare a printable quotation with project scope, commercial terms, and validity date.'">
    <div class="surface">
        <form method="POST" action="{{ $mode === 'create' ? route('quotations.store') : route('quotations.update', $quotation) }}" class="row g-3" id="quotation-form">
            @csrf
            @if ($mode === 'edit')
                @method('PUT')
            @endif

            <div class="col-md-6">
                <label class="form-label">Quotation Number</label>
                <input type="text" class="form-control" name="quotation_number" value="{{ old('quotation_number', $quotation->quotation_number) }}" placeholder="Auto-generated if empty">
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select class="form-select" name="status" required>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $quotation->status ?: 'Draft') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Client</label>
                <select class="form-select" name="client_id" required>
                    <option value="">Select client</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected((string) old('client_id', $quotation->client_id) === (string) $client->id)>
                            {{ $client->name }}{{ $client->company_name ? ' - ' . $client->company_name : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Project</label>
                <select class="form-select" name="project_id" id="project_id">
                    <option value="">No linked project</option>
                    @foreach ($projects as $project)
                        <option
                            value="{{ $project->id }}"
                            data-title="{{ $project->title }}"
                            data-description="{{ $project->description }}"
                            data-technologies="{{ $project->technologies_summary }}"
                            @selected((string) old('project_id', $quotation->project_id) === (string) $project->id)
                        >
                            {{ $project->title }}{{ $project->client?->name ? ' - ' . $project->client->name : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Quotation Date</label>
                <input type="date" class="form-control" name="quotation_date" value="{{ old('quotation_date', optional($quotation->quotation_date)->format('Y-m-d') ?? now()->toDateString()) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Valid Until</label>
                <input type="date" class="form-control" name="valid_until" value="{{ old('valid_until', optional($quotation->valid_until)->format('Y-m-d')) }}">
            </div>

            <div class="col-12">
                <label class="form-label">Project Title</label>
                <input type="text" class="form-control" name="project_title" id="project_title" value="{{ old('project_title', $quotation->project_title) }}" placeholder="Website redesign and hosting package">
            </div>

            <div class="col-12">
                <label class="form-label">Project Details</label>
                <textarea class="form-control" name="project_description" id="project_description" rows="4" placeholder="Describe deliverables, scope, and milestones">{{ old('project_description', $quotation->project_description) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Technologies</label>
                <textarea class="form-control" name="technologies_summary" id="technologies_summary" rows="3" placeholder="Laravel, React, Bootstrap, MySQL">{{ old('technologies_summary', $quotation->technologies_summary) }}</textarea>
            </div>

            <div class="col-md-4">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" min="0" class="form-control" name="subtotal" id="subtotal" value="{{ old('subtotal', $quotation->subtotal ?? 0) }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Discount</label>
                <input type="number" step="0.01" min="0" class="form-control" name="discount_amount" id="discount_amount" value="{{ old('discount_amount', $quotation->discount_amount ?? 0) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Total Amount</label>
                <input type="number" step="0.01" min="0" class="form-control" name="total_amount" id="total_amount" value="{{ old('total_amount', $quotation->total_amount ?? 0) }}">
            </div>

            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea class="form-control" name="notes" rows="3" placeholder="Commercial notes, revision expectations, payment milestones, or exclusions">{{ old('notes', $quotation->notes) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Terms and Conditions</label>
                <textarea class="form-control" name="terms_and_conditions" rows="5" placeholder="Validity period, payment schedule, content responsibility, delivery assumptions">{{ old('terms_and_conditions', $quotation->terms_and_conditions) }}</textarea>
            </div>

            <div class="col-12 d-flex gap-2 flex-wrap">
                <button class="btn btn-dark">{{ $mode === 'create' ? 'Save Quotation' : 'Update Quotation' }}</button>
                <a href="{{ route('quotations.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            (() => {
                const projectSelect = document.getElementById('project_id');
                const projectTitle = document.getElementById('project_title');
                const projectDescription = document.getElementById('project_description');
                const technologiesSummary = document.getElementById('technologies_summary');
                const subtotal = document.getElementById('subtotal');
                const discountAmount = document.getElementById('discount_amount');
                const totalAmount = document.getElementById('total_amount');

                const syncProjectSnapshot = () => {
                    const option = projectSelect?.selectedOptions?.[0];
                    if (!option || !option.value) {
                        return;
                    }

                    if (projectTitle.value.trim() === '') {
                        projectTitle.value = option.dataset.title || '';
                    }

                    if (projectDescription.value.trim() === '') {
                        projectDescription.value = option.dataset.description || '';
                    }

                    if (technologiesSummary.value.trim() === '') {
                        technologiesSummary.value = option.dataset.technologies || '';
                    }
                };

                const syncTotals = () => {
                    const subtotalValue = parseFloat(subtotal.value || '0');
                    const discountValue = parseFloat(discountAmount.value || '0');
                    const computed = Math.max(subtotalValue - discountValue, 0);

                    if (document.activeElement !== totalAmount || totalAmount.value === '' || totalAmount.dataset.autoCalculated === 'true') {
                        totalAmount.value = computed.toFixed(2);
                        totalAmount.dataset.autoCalculated = 'true';
                    }
                };

                projectSelect?.addEventListener('change', syncProjectSnapshot);
                subtotal?.addEventListener('input', syncTotals);
                discountAmount?.addEventListener('input', syncTotals);
                totalAmount?.addEventListener('input', () => {
                    totalAmount.dataset.autoCalculated = 'false';
                });

                syncProjectSnapshot();
                syncTotals();
            })();
        </script>
    @endpush
</x-layouts.app>
