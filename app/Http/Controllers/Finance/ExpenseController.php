<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Finance\StoreExpenseRequest;
use App\Http\Requests\Finance\UpdateExpenseRequest;
use App\Models\Expense;
use App\Models\Project;
use App\Services\Finance\ExpenseWorkflowService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function __construct(private readonly ExpenseWorkflowService $workflow)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $expenses = Expense::query()
            ->with('project')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhereHas('project', fn ($projectQuery) => $projectQuery->where('title', 'like', "%{$search}%"));
                });
            })
            ->latest('expense_date')
            ->paginate(10)
            ->withQueryString();

        return view('expenses.index', compact('expenses', 'search'));
    }

    public function create(): View
    {
        return view('expenses.form', [
            'expense' => new Expense(),
            'mode' => 'create',
            'projects' => Project::orderBy('title')->get(),
            'categories' => ['Salary', 'Hosting', 'Domain', 'Marketing', 'Office', 'Software', 'Other'],
        ]);
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $this->workflow->create($request->validated(), $request->user());

        return redirect()->route('expenses.index')->with('success', 'Expense recorded successfully.');
    }

    public function show(Expense $expense): View
    {
        $expense->load('project');

        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense): View
    {
        return view('expenses.form', [
            'expense' => $expense,
            'mode' => 'edit',
            'projects' => Project::orderBy('title')->get(),
            'categories' => ['Salary', 'Hosting', 'Domain', 'Marketing', 'Office', 'Software', 'Other'],
        ]);
    }

    public function update(UpdateExpenseRequest $request, Expense $expense): RedirectResponse
    {
        $this->workflow->update($expense, $request->validated(), $request->user());

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        abort_unless(request()->user()?->hasRole('Super Admin'), 403);

        $this->workflow->delete($expense);

        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->hasRole('Super Admin'), 403);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:expenses,id'],
        ]);

        $expenses = Expense::query()->whereKey($validated['ids'])->get();

        foreach ($expenses as $expense) {
            $this->workflow->delete($expense);
        }

        return redirect()->route('expenses.index')->with('success', $expenses->count() . ' expense(s) deleted successfully.');
    }
}
