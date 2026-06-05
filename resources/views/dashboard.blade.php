<x-layouts.app :title="'Dashboard'" :heading="'Executive Dashboard'" :subheading="'Commercial operations, delivery, and finance in one view.'">
    <div class="surface hero-panel mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
            <div><div class="eyebrow text-white-50">Month Snapshot</div><h2 class="h3 mb-2">Collections, delivery pressure, and receivables.</h2><p class="mb-0 text-white-50">Built for Coders.lk CRM, project delivery, finance, HR, and reminders.</p></div>
            <div class="dashboard-brand-lockup">
                <img src="{{ asset('images/coderslk-logo-transparent.png') }}" alt="Coders.lk logo" class="dashboard-brand-logo">
                <div class="badge text-bg-light px-3 py-2 rounded-pill">{{ now()->format('F Y') }}</div>
            </div>
        </div>
        <div class="metric-grid">
            <div class="metric-card text-dark"><span>Monthly Income</span><strong>LKR {{ number_format($stats['monthly_income'], 2) }}</strong><div class="mini-label">Collections booked this month</div></div>
            <div class="metric-card text-dark"><span>Monthly Expenses</span><strong>LKR {{ number_format($stats['monthly_expenses'], 2) }}</strong><div class="mini-label">Recorded operational cost</div></div>
            <div class="metric-card text-dark"><span>Net Profit</span><strong>LKR {{ number_format($stats['net_profit'], 2) }}</strong><div class="mini-label">Income minus expenses</div></div>
            <div class="metric-card text-dark"><span>Pending Payments</span><strong>LKR {{ number_format($stats['pending_payments'], 2) }}</strong><div class="mini-label">Open receivable balance</div></div>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-xl-8"><div class="surface h-100"><h3 class="h5 mb-1">Annual Cash Flow</h3><p class="text-secondary mb-3">Income vs expenses for the current financial year.</p><canvas id="cashFlowChart" height="110"></canvas></div></div>
        <div class="col-xl-4"><div class="surface h-100"><h3 class="h5 mb-3">Core Metrics</h3><div class="kpi-grid"><div class="mini-panel"><span class="mini-label">Total Clients</span><div class="h3 mt-2 mb-0">{{ number_format($stats['clients']) }}</div></div><div class="mini-panel"><span class="mini-label">Active Projects</span><div class="h3 mt-2 mb-0">{{ number_format($stats['active_projects']) }}</div></div><div class="mini-panel"><span class="mini-label">Completed</span><div class="h3 mt-2 mb-0">{{ number_format($stats['completed_projects']) }}</div></div><div class="mini-panel"><span class="mini-label">Attendance Today</span><div class="h3 mt-2 mb-0">{{ number_format($stats['attendance_present']) }}</div></div></div></div></div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-xl-4"><div class="surface h-100"><h3 class="h5 mb-3">Project Pipeline</h3><div class="list-stack">@forelse ($pipeline as $status => $count)<div class="list-row"><div><div class="fw-semibold">{{ $status }}</div><div class="text-secondary small">Current project stage</div></div><span class="status-pill status-{{ str($status)->slug() }}">{{ $count }}</span></div>@empty<p class="text-secondary mb-0">No projects tracked yet.</p>@endforelse</div></div></div>
        <div class="col-xl-4"><div class="surface h-100"><h3 class="h5 mb-3">Upcoming Reminders</h3><div class="list-stack">@forelse ($upcomingReminders as $reminder)<div class="list-row"><div><div class="fw-semibold">{{ $reminder->title }}</div><div class="text-secondary small">{{ $reminder->type }}</div></div><div class="text-end small"><div>{{ $reminder->remind_at->format('d M Y') }}</div><span class="status-pill status-pending text-uppercase">{{ $reminder->status }}</span></div></div>@empty<p class="text-secondary mb-0">No reminders scheduled.</p>@endforelse</div></div></div>
        <div class="col-xl-4"><div class="surface h-100"><h3 class="h5 mb-3">Project Deadlines</h3><div class="list-stack">@forelse ($projectDeadlines as $project)<div class="list-row"><div><div class="fw-semibold">{{ $project->title }}</div><div class="text-secondary small">{{ $project->client?->name }}</div></div><div class="text-end small"><div>{{ optional($project->due_date)->format('d M Y') }}</div><span class="status-pill status-{{ str($project->status)->slug() }}">{{ $project->status }}</span></div></div>@empty<p class="text-secondary mb-0">No project deadlines available.</p>@endforelse</div></div></div>
    </div>
    @push('scripts')<script>new Chart(document.getElementById('cashFlowChart'), {type:'line',data:{labels:@json($chartLabels),datasets:[{label:'Income',data:@json($incomeSeries),borderColor:'#0f5d73',backgroundColor:'rgba(15, 93, 115, 0.12)',fill:true,tension:0.35},{label:'Expenses',data:@json($expenseSeries),borderColor:'#d8842f',backgroundColor:'rgba(216, 132, 47, 0.08)',fill:true,tension:0.35}]},options:{responsive:true,plugins:{legend:{position:'bottom'}}}});</script>@endpush
</x-layouts.app>
