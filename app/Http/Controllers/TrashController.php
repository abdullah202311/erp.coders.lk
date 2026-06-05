<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Quotation;
use App\Services\Finance\ExpenseWorkflowService;
use App\Services\Finance\PaymentWorkflowService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class TrashController extends Controller
{
    public function __construct(
        private readonly PaymentWorkflowService $paymentWorkflow,
        private readonly ExpenseWorkflowService $expenseWorkflow,
    ) {
    }

    public function index(Request $request): View
    {
        abort_unless($request->user()?->hasRole('Super Admin'), 403);

        $type = (string) $request->string('type', 'clients');
        $types = $this->types();

        if (! array_key_exists($type, $types)) {
            $type = 'clients';
        }

        $definition = $types[$type];
        $query = ($definition['query'])();

        $items = $query
            ->onlyTrashed()
            ->latest('deleted_at')
            ->paginate(10)
            ->withQueryString();

        $counts = [];
        foreach ($types as $key => $config) {
            $counts[$key] = ($config['query'])()->onlyTrashed()->count();
        }

        return view('trash.index', [
            'type' => $type,
            'types' => $types,
            'counts' => $counts,
            'items' => $items,
        ]);
    }

    public function restore(Request $request, string $type, int $id): RedirectResponse
    {
        abort_unless($request->user()?->hasRole('Super Admin'), 403);

        $item = $this->findTrashed($type, $id);
        $this->restoreItem($type, $item);

        return redirect()->route('trash.index', ['type' => $type])->with('success', 'Record restored successfully.');
    }

    public function bulkRestore(Request $request, string $type): RedirectResponse
    {
        abort_unless($request->user()?->hasRole('Super Admin'), 403);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $count = 0;
        foreach ($validated['ids'] as $id) {
            $item = $this->findTrashed($type, (int) $id);
            $this->restoreItem($type, $item);
            $count++;
        }

        return redirect()->route('trash.index', ['type' => $type])->with('success', "{$count} record(s) restored successfully.");
    }

    /**
     * @return array<string, array{label:string, query: callable(): Builder, display: callable(Model): array<string, string>}>
     */
    private function types(): array
    {
        return [
            'clients' => [
                'label' => 'Clients',
                'query' => fn (): Builder => Client::query(),
                'display' => fn (Model $model): array => [
                    'title' => $model->name,
                    'subtitle' => $model->company_name ?: 'Client record',
                    'meta' => $model->email ?: ($model->phone ?: '-'),
                ],
            ],
            'projects' => [
                'label' => 'Projects',
                'query' => fn (): Builder => Project::query()->with('client'),
                'display' => fn (Model $model): array => [
                    'title' => $model->title,
                    'subtitle' => $model->project_code,
                    'meta' => $model->client?->name ?: '-',
                ],
            ],
            'invoices' => [
                'label' => 'Invoices',
                'query' => fn (): Builder => Invoice::query()->with('client'),
                'display' => fn (Model $model): array => [
                    'title' => $model->invoice_number,
                    'subtitle' => optional($model->invoice_date)->format('d M Y') ?: 'Invoice',
                    'meta' => $model->client?->name ?: '-',
                ],
            ],
            'quotations' => [
                'label' => 'Quotations',
                'query' => fn (): Builder => Quotation::query()->with('client'),
                'display' => fn (Model $model): array => [
                    'title' => $model->quotation_number,
                    'subtitle' => optional($model->quotation_date)->format('d M Y') ?: 'Quotation',
                    'meta' => $model->client?->name ?: '-',
                ],
            ],
            'payments' => [
                'label' => 'Payments',
                'query' => fn (): Builder => Payment::query()->with(['client', 'project', 'invoice']),
                'display' => fn (Model $model): array => [
                    'title' => $model->client?->name ?: 'Payment',
                    'subtitle' => optional($model->payment_date)->format('d M Y') ?: 'Payment record',
                    'meta' => $model->project?->title ?: ($model->invoice?->invoice_number ?: $model->payment_method),
                ],
            ],
            'expenses' => [
                'label' => 'Expenses',
                'query' => fn (): Builder => Expense::query()->with('project'),
                'display' => fn (Model $model): array => [
                    'title' => $model->title,
                    'subtitle' => $model->category,
                    'meta' => $model->project?->title ?: 'General Expense',
                ],
            ],
        ];
    }

    private function findTrashed(string $type, int $id): Model
    {
        $types = $this->types();

        if (! array_key_exists($type, $types)) {
            throw new InvalidArgumentException('Invalid trash type.');
        }

        return ($types[$type]['query'])()
            ->onlyTrashed()
            ->findOrFail($id);
    }

    private function restoreItem(string $type, Model $item): void
    {
        match ($type) {
            'payments' => $this->paymentWorkflow->restore($item),
            'expenses' => $this->expenseWorkflow->restore($item),
            default => $item->restore(),
        };
    }
}
