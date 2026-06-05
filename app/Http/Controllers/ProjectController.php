<?php

namespace App\Http\Controllers;

use App\Http\Requests\Projects\StoreProjectRequest;
use App\Http\Requests\Projects\UpdateProjectRequest;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Project;
use App\Services\Projects\ProjectLifecycleService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(private readonly ProjectLifecycleService $workflow)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $projects = Project::query()
            ->with(['client', 'employees'])
            ->tap(fn (Builder $query) => $this->applyVisibilityScope($request, $query))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('project_code', 'like', "%{$search}%")
                        ->orWhereHas('client', fn ($clientQuery) => $clientQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('projects.index', compact('projects', 'search'));
    }

    public function create(): View
    {
        return view('projects.form', [
            'project' => new Project(),
            'mode' => 'create',
            'clients' => Client::orderBy('name')->get(),
            'employees' => Employee::where('status', 'active')->orderBy('name')->get(),
            'selectedEmployees' => [],
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $this->workflow->create(
            $request->validated(),
            $request->validated('employee_ids', []),
            $request->user()
        );

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project): View
    {
        $this->authorizeProjectAccess(request(), $project);

        $project->load(['client', 'employees', 'tasks', 'payments', 'invoices']);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project): View
    {
        $project->load('employees');

        return view('projects.form', [
            'project' => $project,
            'mode' => 'edit',
            'clients' => Client::orderBy('name')->get(),
            'employees' => Employee::where('status', 'active')->orderBy('name')->get(),
            'selectedEmployees' => $project->employees->pluck('id')->all(),
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $this->workflow->update(
            $project,
            $request->validated(),
            $request->validated('employee_ids', []),
            $request->user()
        );

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        abort_unless(request()->user()?->hasRole('Super Admin'), 403);

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project archived successfully.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->hasRole('Super Admin'), 403);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:projects,id'],
        ]);

        $count = Project::query()->whereKey($validated['ids'])->delete();

        return redirect()->route('projects.index')->with('success', "{$count} project(s) archived successfully.");
    }

    private function applyVisibilityScope(Request $request, Builder $query): void
    {
        $user = $request->user();

        if ($user?->hasRole('Developer / Employee') && $user->employee_id) {
            $query->whereHas('employees', fn (Builder $employees) => $employees->where('employees.id', $user->employee_id));
        }

        if ($user?->hasRole('Client') && $user->client_id) {
            $query->where('client_id', $user->client_id);
        }
    }

    private function authorizeProjectAccess(Request $request, Project $project): void
    {
        $user = $request->user();

        if ($user?->hasRole('Developer / Employee')) {
            abort_unless(
                $user->employee_id && $project->employees()->where('employees.id', $user->employee_id)->exists(),
                403
            );
        }

        if ($user?->hasRole('Client')) {
            abort_unless($user->client_id === $project->client_id, 403);
        }
    }
}
