<?php

namespace App\Services\Finance;

use App\Models\Expense;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ExpenseWorkflowService
{
    public function create(array $data, ?User $actor = null): Expense
    {
        return DB::transaction(function () use ($data, $actor): Expense {
            $expense = Expense::create($this->buildPayload($data, $actor));
            $this->syncProject($expense->project);

            return $expense->fresh(['project']);
        });
    }

    public function update(Expense $expense, array $data, ?User $actor = null): Expense
    {
        return DB::transaction(function () use ($expense, $data, $actor): Expense {
            $previousProject = $expense->project;
            $expense->update($this->buildPayload($data, $actor, $expense));

            if ($previousProject && $previousProject->isNot($expense->project)) {
                $this->syncProject($previousProject->fresh());
            }

            $this->syncProject($expense->project);

            return $expense->fresh(['project']);
        });
    }

    public function delete(Expense $expense): void
    {
        DB::transaction(function () use ($expense): void {
            $project = $expense->project;
            $expense->delete();
            $this->syncProject($project?->fresh());
        });
    }

    public function restore(Expense $expense): void
    {
        DB::transaction(function () use ($expense): void {
            $expense->restore();
            $this->syncProject($expense->project?->fresh());
        });
    }

    private function buildPayload(array $data, ?User $actor = null, ?Expense $expense = null): array
    {
        return [
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'amount' => (float) $data['amount'],
            'category' => $data['category'],
            'expense_date' => $data['expense_date'],
            'project_id' => $data['project_id'] ?: null,
            'receipt_path' => $data['receipt_path'] ?? $expense?->receipt_path,
            'created_by' => $actor?->id ?? $expense?->created_by,
        ];
    }

    private function syncProject(?Project $project): void
    {
        if (! $project) {
            return;
        }

        $expensesTotal = (float) $project->expenses()->sum('amount');

        $project->update([
            'expenses_total' => $expensesTotal,
            'profit_total' => max((float) $project->project_value - $expensesTotal, 0),
        ]);
    }
}
