<x-layouts.app :title="$title" :heading="$heading" :subheading="$subheading">
    <div class="surface hero-panel mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
            <div>
                <div class="eyebrow text-white-50">Operations</div>
                <h2 class="h3 mb-2">Revenue, delivery risk, team output, and payment pressure.</h2>
                <p class="mb-0 text-white-50">Managers stay focused on execution rather than system administration.</p>
            </div>
            <div class="badge text-bg-light px-3 py-2 rounded-pill">{{ now()->format('l, d M Y') }}</div>
        </div>
        @include('dashboard.partials.stats', ['stats' => $stats])
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-7">
            <div class="surface h-100">
                <h3 class="h5 mb-1">Project Status Overview</h3>
                <p class="text-secondary mb-3">Live distribution of projects by stage.</p>
                <canvas id="managerProjectStatusChart" height="120"></canvas>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="surface h-100">
                <h3 class="h5 mb-1">Attendance Today</h3>
                <p class="text-secondary mb-3">Team presence across attendance states.</p>
                <canvas id="managerAttendanceChart" height="220"></canvas>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Employee Productivity</h3>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Projects</th>
                            <th>Open Tasks</th>
                            <th>Completed</th>
                            <th>Week Hours</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($employeeScoreboard as $employee)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $employee->name }}</div>
                                    <div class="text-secondary small">{{ $employee->role_title }}</div>
                                </td>
                                <td>{{ $employee->projects_count }}</td>
                                <td>{{ $employee->active_tasks_count }}</td>
                                <td>{{ $employee->completed_tasks_count }}</td>
                                <td>{{ number_format(($employee->week_minutes ?? 0) / 60, 1) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">No employee productivity data available.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Due Projects</h3>
                <div class="list-stack">
                    @forelse ($dueProjects as $project)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $project->title }}</div>
                                <div class="text-secondary small">{{ $project->client?->name ?? 'No client' }} · {{ $project->employees->count() }} team member(s)</div>
                            </div>
                            <div class="text-end small">
                                <div>{{ optional($project->due_date)->format('d M Y') ?? 'No due date' }}</div>
                                <span class="status-pill status-{{ str($project->status)->slug() }}">{{ $project->status }}</span>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No deadlines yet', 'message' => 'Projects with upcoming due dates will appear here.'])
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Payment Reminders</h3>
                <div class="list-stack">
                    @forelse ($paymentReminders as $reminder)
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
                        @include('dashboard.partials.empty-state', ['title' => 'No payment reminders', 'message' => 'Scheduled payment follow-ups will show here.'])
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
                        @include('dashboard.partials.empty-state', ['title' => 'Meeting calendar is clear', 'message' => 'Client meetings and delivery syncs will be listed here.'])
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            new Chart(document.getElementById('managerProjectStatusChart'), {
                type: 'bar',
                data: {
                    labels: @json($projectStatusLabels),
                    datasets: [{ label: 'Projects', data: @json($projectStatusValues), backgroundColor: '#0f5d73', borderRadius: 12 }]
                },
                options: { responsive: true, plugins: { legend: { display: false } } }
            });

            new Chart(document.getElementById('managerAttendanceChart'), {
                type: 'pie',
                data: {
                    labels: @json($attendanceLabels),
                    datasets: [{ data: @json($attendanceValues), backgroundColor: ['#2f7d55', '#d8842f', '#b44848', '#355070'] }]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
            });
        </script>
    @endpush
</x-layouts.app>
