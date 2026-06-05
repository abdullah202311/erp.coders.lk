<x-layouts.app :title="'Projects'" :heading="'Project Management'" :subheading="'Delivery pipeline, assignments, and commercial value.'">
    <div class="surface mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search projects" value="{{ $search }}">
                <button class="btn btn-outline-dark">Search</button>
            </form>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @role('Super Admin')
                    <form id="bulk-projects-form" method="POST" action="{{ route('projects.bulk-destroy') }}" onsubmit="return confirm('Delete all selected projects?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" id="bulk-projects-submit" disabled>Delete Selected</button>
                    </form>
                @endrole
                <a href="{{ route('projects.create') }}" class="btn btn-primary">Add Project</a>
            </div>
        </div>
    </div>

    <div class="surface table-shell">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        @role('Super Admin')
                            <th style="width: 42px;">
                                <input type="checkbox" class="form-check-input" id="select-all-projects">
                            </th>
                        @endrole
                        <th>Project</th>
                        <th>Client</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Assigned Team</th>
                        <th>Due Date</th>
                        <th class="text-end">Value</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr>
                            @role('Super Admin')
                                <td>
                                    <input type="checkbox" class="form-check-input bulk-project-checkbox" form="bulk-projects-form" name="ids[]" value="{{ $project->id }}">
                                </td>
                            @endrole
                            <td>
                                <div class="fw-semibold">{{ $project->title }}</div>
                                <div class="text-secondary small">{{ $project->project_code }}</div>
                            </td>
                            <td>{{ $project->client?->name }}</td>
                            <td><span class="status-pill status-{{ str($project->status)->slug() }}">{{ $project->status }}</span></td>
                            <td><span class="status-pill status-{{ strtolower($project->priority) }}">{{ $project->priority }}</span></td>
                            <td>{{ $project->employees->pluck('name')->join(', ') ?: '-' }}</td>
                            <td>{{ optional($project->due_date)->format('d M Y') ?: '-' }}</td>
                            <td class="text-end">LKR {{ number_format($project->project_value, 2) }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                                    <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-dark">View</a>
                                    @can('projects.update')
                                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    @endcan
                                    @role('Super Admin')
                                        <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    @endrole
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole('Super Admin') ? 9 : 8 }}" class="text-center text-secondary py-4">No projects found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pt-3">{{ $projects->links() }}</div>
    </div>

    @role('Super Admin')
        @push('scripts')
            <script>
                (() => {
                    const selectAll = document.getElementById('select-all-projects');
                    const checkboxes = Array.from(document.querySelectorAll('.bulk-project-checkbox'));
                    const submit = document.getElementById('bulk-projects-submit');

                    const sync = () => {
                        const checked = checkboxes.filter((checkbox) => checkbox.checked).length;
                        submit.disabled = checked === 0;
                        if (selectAll) {
                            selectAll.checked = checked > 0 && checked === checkboxes.length;
                            selectAll.indeterminate = checked > 0 && checked < checkboxes.length;
                        }
                    };

                    selectAll?.addEventListener('change', () => {
                        checkboxes.forEach((checkbox) => checkbox.checked = selectAll.checked);
                        sync();
                    });

                    checkboxes.forEach((checkbox) => checkbox.addEventListener('change', sync));
                    sync();
                })();
            </script>
        @endpush
    @endrole
</x-layouts.app>
