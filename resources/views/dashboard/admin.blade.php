<x-layouts.app :title="$title" :heading="$heading" :subheading="$subheading">
    <div class="surface hero-panel mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
            <div>
                <div class="eyebrow text-white-50">Full Access</div>
                <h2 class="h3 mb-2">Clients, projects, finance, operations, and system oversight.</h2>
                <p class="mb-0 text-white-50">This workspace is designed for admin and super admin users who need a complete operating picture.</p>
            </div>
            <div class="dashboard-brand-lockup">
                <img src="{{ asset('images/coderslk-logo-transparent.png') }}" alt="Coders.lk logo" class="dashboard-brand-logo">
                <div class="badge text-bg-light px-3 py-2 rounded-pill">{{ now()->format('F Y') }}</div>
            </div>
        </div>
        @include('dashboard.partials.stats', ['stats' => $stats])
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="surface h-100">
                <h3 class="h5 mb-1">Revenue and Expense Trend</h3>
                <p class="text-secondary mb-3">Monthly financial movement for the current year.</p>
                <canvas id="adminFinanceChart" height="110"></canvas>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="surface h-100">
                <h3 class="h5 mb-1">Project Status Mix</h3>
                <p class="text-secondary mb-3">Current distribution of projects by delivery stage.</p>
                <canvas id="adminProjectStatusChart" height="220"></canvas>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Due Projects</h3>
                <div class="list-stack">
                    @forelse ($dueProjects as $project)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $project->title }}</div>
                                <div class="text-secondary small">{{ $project->client?->name ?? 'No client linked' }}</div>
                            </div>
                            <div class="text-end small">
                                <div>{{ optional($project->due_date)->format('d M Y') ?? 'No due date' }}</div>
                                <span class="status-pill status-{{ str($project->status)->slug() }}">{{ $project->status }}</span>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No project pressure', 'message' => 'No active project deadlines are scheduled yet.'])
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Expiring Services</h3>
                <div class="list-stack">
                    @forelse ($expiringServices as $reminder)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $reminder->title }}</div>
                                <div class="text-secondary small">{{ $reminder->type }}</div>
                            </div>
                            <div class="text-end small">
                                <div>{{ $reminder->remind_at->format('d M Y') }}</div>
                                <span class="status-pill status-pending">{{ strtoupper($reminder->status) }}</span>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'Nothing expiring', 'message' => 'Domain, hosting, and SSL reminders will appear here.'])
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Upcoming Meetings</h3>
                <div class="list-stack">
                    @forelse ($upcomingMeetings as $meeting)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $meeting->title }}</div>
                                <div class="text-secondary small">{{ $meeting->client?->name ?? $meeting->project?->title ?? 'Internal meeting' }}</div>
                            </div>
                            <div class="text-end small">
                                <div>{{ $meeting->event_date->format('d M Y') }}</div>
                                <div class="text-secondary">{{ $meeting->event_time ? substr((string) $meeting->event_time, 0, 5) : 'TBD' }}</div>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No meetings booked', 'message' => 'Upcoming client and internal meetings will be listed here.'])
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Recent Activities</h3>
                <div class="list-stack">
                    @forelse ($recentActivities as $activity)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $activity->action }}</div>
                                <div class="text-secondary small">{{ $activity->description ?: ($activity->user?->name ?? 'System event') }}</div>
                            </div>
                            <div class="text-end small text-secondary">{{ $activity->created_at->diffForHumans() }}</div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'Activity logs are empty', 'message' => 'System and user actions will surface here once logging is active.'])
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            new Chart(document.getElementById('adminFinanceChart'), {
                type: 'line',
                data: {
                    labels: @json($financeLabels),
                    datasets: [
                        { label: 'Income', data: @json($incomeSeries), borderColor: '#0f5d73', backgroundColor: 'rgba(15, 93, 115, 0.12)', fill: true, tension: 0.35 },
                        { label: 'Expenses', data: @json($expenseSeries), borderColor: '#d8842f', backgroundColor: 'rgba(216, 132, 47, 0.10)', fill: true, tension: 0.35 }
                    ]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
            });

            new Chart(document.getElementById('adminProjectStatusChart'), {
                type: 'doughnut',
                data: {
                    labels: @json($projectStatusLabels),
                    datasets: [{ data: @json($projectStatusValues), backgroundColor: ['#0f5d73', '#d8842f', '#2f7d55', '#355070', '#e56b6f', '#4c6ef5', '#f4a261', '#6c757d'] }]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
            });
        </script>
    @endpush
</x-layouts.app>
