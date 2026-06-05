<x-layouts.app :title="$title" :heading="$heading" :subheading="$subheading">
    <div class="surface hero-panel mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
            <div>
                <div class="eyebrow text-white-50">Finance</div>
                <h2 class="h3 mb-2">Income, expenses, collections, and client balances.</h2>
                <p class="mb-0 text-white-50">A finance-only view for invoices, quotations, payments, and expense control.</p>
            </div>
            <div class="badge text-bg-light px-3 py-2 rounded-pill">LKR Workspace</div>
        </div>
        @include('dashboard.partials.stats', ['stats' => $stats])
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="surface h-100">
                <h3 class="h5 mb-1">Cash Flow Trend</h3>
                <p class="text-secondary mb-3">Payments received versus expenses recorded this year.</p>
                <canvas id="accountantFinanceChart" height="110"></canvas>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="surface h-100">
                <h3 class="h5 mb-1">Expense Categories</h3>
                <p class="text-secondary mb-3">Year-to-date distribution of expense categories.</p>
                <canvas id="accountantExpenseChart" height="220"></canvas>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Due Payments</h3>
                <div class="list-stack">
                    @forelse ($duePayments as $payment)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $payment->client?->name ?? 'No client' }}</div>
                                <div class="text-secondary small">{{ $payment->project?->title ?? 'No project' }}</div>
                            </div>
                            <div class="text-end small">
                                <div>{{ $payment->due_date?->format('d M Y') ?? 'No due date' }}</div>
                                <div class="fw-semibold">LKR {{ number_format($payment->balance_amount, 2) }}</div>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No due payments', 'message' => 'Outstanding payment follow-ups will appear here.'])
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Client Balances</h3>
                <div class="list-stack">
                    @forelse ($clientBalances as $invoice)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $invoice->client?->name ?? 'No client' }}</div>
                                <div class="text-secondary small">{{ $invoice->invoice_number }}</div>
                            </div>
                            <div class="text-end small">
                                <div>{{ $invoice->due_date?->format('d M Y') ?? 'No due date' }}</div>
                                <div class="fw-semibold">LKR {{ number_format($invoice->balance_due, 2) }}</div>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'Balances are clear', 'message' => 'Invoices with outstanding balances will be shown here.'])
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Recent Invoices</h3>
                <div class="list-stack">
                    @forelse ($recentInvoices as $invoice)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $invoice->invoice_number }}</div>
                                <div class="text-secondary small">{{ $invoice->client?->name ?? 'No client' }}</div>
                            </div>
                            <div class="text-end small">
                                <div>LKR {{ number_format($invoice->total_amount, 2) }}</div>
                                <span class="status-pill status-{{ str($invoice->status)->slug() }}">{{ $invoice->status }}</span>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No invoices posted', 'message' => 'Invoice activity will appear here once documents are created.'])
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Quotation Tracking</h3>
                <div class="list-stack">
                    @forelse ($recentQuotations as $quotation)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $quotation->quotation_number }}</div>
                                <div class="text-secondary small">{{ $quotation->client?->name ?? 'No client' }}</div>
                            </div>
                            <div class="text-end small">
                                <div>LKR {{ number_format($quotation->total_amount, 2) }}</div>
                                <span class="status-pill status-{{ str($quotation->status)->slug() }}">{{ $quotation->status }}</span>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No quotations tracked', 'message' => 'Quotation flow will be listed here for finance follow-up.'])
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            new Chart(document.getElementById('accountantFinanceChart'), {
                type: 'line',
                data: {
                    labels: @json($financeLabels),
                    datasets: [
                        { label: 'Income', data: @json($incomeSeries), borderColor: '#2f7d55', backgroundColor: 'rgba(47, 125, 85, 0.10)', fill: true, tension: 0.35 },
                        { label: 'Expenses', data: @json($expenseSeries), borderColor: '#b44848', backgroundColor: 'rgba(180, 72, 72, 0.10)', fill: true, tension: 0.35 }
                    ]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
            });

            new Chart(document.getElementById('accountantExpenseChart'), {
                type: 'doughnut',
                data: {
                    labels: @json($expenseCategoryLabels),
                    datasets: [{ data: @json($expenseCategoryValues), backgroundColor: ['#0f5d73', '#d8842f', '#2f7d55', '#355070', '#e56b6f', '#4c6ef5', '#adb5bd'] }]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
            });
        </script>
    @endpush
</x-layouts.app>
