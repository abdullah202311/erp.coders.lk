<x-layouts.app :title="$title" :heading="$heading" :subheading="$subheading">
    <div class="surface client-hero mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
            <div>
                <div class="eyebrow">Client Access</div>
                <h2 class="h3 mb-2">Project progress, invoices, quotations, payments, and meetings.</h2>
                <p class="text-secondary mb-0">Everything here is restricted to your own client account.</p>
            </div>
            <div class="text-end">
                <div class="fw-semibold">{{ $client?->company_name ?: $client?->name ?: 'Client account' }}</div>
                <div class="text-secondary small">{{ $client?->email ?: 'No linked client record' }}</div>
            </div>
        </div>
        @include('dashboard.partials.stats', ['stats' => $stats])
    </div>

    @if ($linkageWarning)
        <div class="alert alert-warning">{{ $linkageWarning }}</div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Projects</h3>
                <div class="project-card-stack">
                    @forelse ($projectCards as $card)
                        <div class="project-card">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                <div>
                                    <div class="fw-semibold">{{ $card['project']->title }}</div>
                                    <div class="text-secondary small">{{ $card['project']->employees->count() }} assigned team member(s)</div>
                                </div>
                                <span class="status-pill status-{{ str($card['project']->status)->slug() }}">{{ $card['project']->status }}</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-bar-fill progress-brand" style="width: {{ $card['progress'] }}%"></div>
                            </div>
                            <div class="d-flex justify-content-between small mt-2 text-secondary">
                                <span>{{ $card['progress'] }}% delivery progress</span>
                                <span>{{ $card['project']->due_date?->format('d M Y') ?? 'No due date' }}</span>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No projects found', 'message' => 'Projects linked to your client account will appear here.'])
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Communication</h3>
                <div class="list-stack">
                    @forelse ($upcomingMeetings as $meeting)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $meeting->title }}</div>
                                <div class="text-secondary small">{{ $meeting->project?->title ?? 'General meeting' }}</div>
                            </div>
                            <div class="text-end small">
                                <div>{{ $meeting->event_date->format('d M Y') }}</div>
                                <div class="text-secondary">{{ $meeting->event_time ? substr((string) $meeting->event_time, 0, 5) : 'TBD' }}</div>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No meetings scheduled', 'message' => 'Client meetings and reminders will appear here when they are added.'])
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Payments</h3>
                <div class="list-stack">
                    @forelse ($paymentHistory as $payment)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $payment->project?->title ?? 'Project payment' }}</div>
                                <div class="text-secondary small">{{ $payment->invoice?->invoice_number ?? 'No invoice linked' }}</div>
                            </div>
                            <div class="text-end small">
                                <div>LKR {{ number_format($payment->paid_amount, 2) }}</div>
                                <span class="status-pill status-{{ str($payment->status)->slug() }}">{{ $payment->status }}</span>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No payments yet', 'message' => 'Your payment history will show here once transactions are recorded.'])
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Milestones</h3>
                <div class="list-stack">
                    @forelse ($paymentMilestones as $milestone)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $milestone->title }}</div>
                                <div class="text-secondary small">{{ $milestone->payment?->project?->title ?? 'Payment milestone' }}</div>
                            </div>
                            <div class="text-end small">
                                <div>{{ $milestone->due_date?->format('d M Y') ?? 'No due date' }}</div>
                                <span class="status-pill status-{{ str($milestone->status)->slug() }}">{{ $milestone->status }}</span>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No milestones scheduled', 'message' => 'Upcoming payment milestones tied to your projects will be listed here.'])
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-6">
            <div class="surface h-100">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h3 class="h5 mb-1">Invoices</h3>
                        <p class="text-secondary mb-0">Latest invoices available for download.</p>
                    </div>
                </div>
                <div class="list-stack">
                    @forelse ($latestInvoices as $invoice)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $invoice->invoice_number }}</div>
                                <div class="text-secondary small">{{ $invoice->project?->title ?? 'No project linked' }}</div>
                            </div>
                            <div class="text-end small">
                                <div>LKR {{ number_format($invoice->total_amount, 2) }}</div>
                                <a href="{{ route('portals.client.invoices.download', $invoice) }}" class="btn btn-sm btn-outline-dark mt-2">Download</a>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No invoices generated', 'message' => 'Invoices created for your account will appear here.'])
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="surface h-100">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h3 class="h5 mb-1">Quotations</h3>
                        <p class="text-secondary mb-0">Approved, draft, and sent quotations for your records.</p>
                    </div>
                </div>
                <div class="list-stack">
                    @forelse ($latestQuotations as $quotation)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $quotation->quotation_number }}</div>
                                <div class="text-secondary small">{{ $quotation->project?->title ?? 'No project linked' }}</div>
                            </div>
                            <div class="text-end small">
                                <div>LKR {{ number_format($quotation->total_amount, 2) }}</div>
                                <a href="{{ route('portals.client.quotations.download', $quotation) }}" class="btn btn-sm btn-outline-dark mt-2">Download</a>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No quotations available', 'message' => 'Quotations shared with your account will appear here.'])
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Files</h3>
                @include('dashboard.partials.empty-state', ['title' => 'Document module pending', 'message' => 'Client-side uploads, agreements, and project file downloads need a dedicated file module. The dashboard now reserves the correct space for that feature without exposing unrelated data.'])
            </div>
        </div>
    </div>
</x-layouts.app>
