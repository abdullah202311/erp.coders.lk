<?php

namespace App\Services\Projects;

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ProjectLifecycleService
{
    public function create(array $data, array $employeeIds = [], ?User $actor = null): Project
    {
        $payload = $this->buildPayload($data);
        $payload['project_code'] = $payload['project_code'] ?: 'PRJ-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5));

        $project = Project::create($payload);
        $this->syncEmployees($project, $employeeIds, $actor);

        return $project->fresh(['client', 'employees']);
    }

    public function update(Project $project, array $data, array $employeeIds = [], ?User $actor = null): Project
    {
        $project->update($this->buildPayload($data, $project));
        $this->syncEmployees($project, $employeeIds, $actor);

        return $project->fresh(['client', 'employees']);
    }

    private function buildPayload(array $data, ?Project $project = null): array
    {
        $projectValue = (float) ($data['project_value'] ?? 0);
        $expensesTotal = (float) ($data['expenses_total'] ?? $project?->expenses_total ?? 0);

        return [
            'project_code' => $data['project_code'] ?? $project?->project_code,
            'client_id' => $data['client_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'technologies_summary' => $data['technologies_summary'] ?? null,
            'start_date' => $data['start_date'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'completed_date' => $data['completed_date'] ?? null,
            'status' => $data['status'],
            'priority' => $data['priority'],
            'project_value' => $projectValue,
            'expenses_total' => $expensesTotal,
            'profit_total' => max($projectValue - $expensesTotal, 0),
        ];
    }

    private function syncEmployees(Project $project, array $employeeIds, ?User $actor = null): void
    {
        $syncPayload = Collection::make($employeeIds)
            ->filter()
            ->mapWithKeys(fn (mixed $employeeId): array => [
                (int) $employeeId => ['assigned_by' => $actor?->id],
            ])
            ->all();

        $project->employees()->sync($syncPayload);
    }
}
