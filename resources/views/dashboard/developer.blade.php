<x-layouts.app :title="$title" :heading="$heading" :subheading="$subheading">
    <div class="surface hero-panel developer-hero mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
            <div>
                <div class="eyebrow text-white-50">Execution</div>
                <h2 class="h3 mb-2">Tasks, delivery flow, attendance, and project context.</h2>
                <p class="mb-0 text-white-50">Built for focused work without finance or administrative noise.</p>
            </div>
            <div class="text-end">
                <div class="badge text-bg-light px-3 py-2 rounded-pill">{{ $employee?->employee_code ?? 'Unlinked account' }}</div>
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
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h3 class="h5 mb-1">Task Board</h3>
                        <p class="text-secondary mb-0">A lightweight task flow based on assigned work items.</p>
                    </div>
                </div>
                <div class="kanban-grid">
                    @foreach ($taskBoard as $status => $tasks)
                        <div class="kanban-column">
                            <div class="kanban-heading">
                                <span>{{ $status }}</span>
                                <span class="status-pill status-{{ str($status)->slug() }}">{{ $tasks->count() }}</span>
                            </div>
                            <div class="kanban-stack">
                                @forelse ($tasks as $task)
                                    <div class="kanban-card">
                                        <div class="fw-semibold">{{ $task->title }}</div>
                                        <div class="text-secondary small">{{ $task->project?->title ?? 'No project' }}</div>
                                        <div class="d-flex justify-content-between align-items-center mt-2 small">
                                            <span class="status-pill status-{{ str($task->priority)->slug() }}">{{ $task->priority }}</span>
                                            <span class="text-secondary">{{ $task->due_date?->format('d M') ?? 'No due date' }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="kanban-empty">No tasks in {{ $status }}.</div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Attendance Snapshot</h3>
                <div class="mini-panel mb-3">
                    <span class="mini-label">Today</span>
                    <div class="h3 mt-2 mb-0">{{ number_format($attendanceSummary['today_minutes'] / 60, 1) }} hrs</div>
                </div>
                <div class="mini-panel mb-3">
                    <span class="mini-label">This Week</span>
                    <div class="h3 mt-2 mb-0">{{ number_format($attendanceSummary['week_minutes'] / 60, 1) }} hrs</div>
                </div>
                <div class="mini-panel">
                    <span class="mini-label">Present Days</span>
                    <div class="h3 mt-2 mb-0">{{ $attendanceSummary['present_days'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Assigned Projects</h3>
                <div class="project-card-stack">
                    @forelse ($projectCards as $card)
                        <div class="project-card">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                <div>
                                    <div class="fw-semibold">{{ $card['project']->title }}</div>
                                    <div class="text-secondary small">{{ $card['project']->client?->name ?? 'No client linked' }}</div>
                                </div>
                                <span class="status-pill status-{{ str($card['project']->status)->slug() }}">{{ $card['project']->status }}</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-bar-fill" style="width: {{ $card['progress'] }}%"></div>
                            </div>
                            <div class="d-flex justify-content-between small mt-2 text-secondary">
                                <span>{{ $card['progress'] }}% flow completion</span>
                                <span>{{ $card['project']->due_date?->format('d M Y') ?? 'No due date' }}</span>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No assigned projects', 'message' => 'Projects assigned to this employee profile will appear here.'])
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Files and Notes</h3>
                <div class="list-stack">
                    @forelse ($latestComments as $comment)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $comment->task?->title ?? 'Task comment' }}</div>
                                <div class="text-secondary small">{{ $comment->comment }}</div>
                            </div>
                            <div class="text-end small text-secondary">{{ $comment->user?->name ?? 'System' }}</div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No internal notes yet', 'message' => 'Task comments and internal notes for your work items will show here.'])
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Meeting Reminders and Team Events</h3>
                <div class="list-stack">
                    @forelse ($upcomingEvents as $event)
                        <div class="list-row">
                            <div>
                                <div class="fw-semibold">{{ $event->title }}</div>
                                <div class="text-secondary small">{{ $event->project?->title ?? $event->event_type }}</div>
                            </div>
                            <div class="text-end small">
                                <div>{{ $event->event_date->format('d M Y') }}</div>
                                <div class="text-secondary">{{ $event->event_time ? substr((string) $event->event_time, 0, 5) : 'TBD' }}</div>
                            </div>
                        </div>
                    @empty
                        @include('dashboard.partials.empty-state', ['title' => 'No reminders scheduled', 'message' => 'Team meetings, internal tasks, and project events tied to your assignments will appear here.'])
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
