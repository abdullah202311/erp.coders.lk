<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Finance\StoreInvoiceRequest;
use App\Http\Requests\Finance\UpdateInvoiceRequest;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Setting;
use App\Services\Finance\InvoiceWorkflowService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(private readonly InvoiceWorkflowService $workflow)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $invoices = Invoice::query()
            ->with(['client', 'project'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('client', fn ($clientQuery) => $clientQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('project', fn ($projectQuery) => $projectQuery->where('title', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('invoices.index', compact('invoices', 'search'));
    }

    public function create(): View
    {
        return view('invoices.form', [
            'invoice' => new Invoice(),
            'mode' => 'create',
            'clients' => Client::orderBy('name')->get(),
            'projects' => Project::orderBy('title')->get(),
            'statuses' => ['Draft', 'Pending', 'Partially Paid', 'Paid', 'Cancelled'],
        ]);
    }

    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $this->workflow->create($request->validated(), $request->user());

        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['client', 'project', 'payments']);

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice): View
    {
        return view('invoices.form', [
            'invoice' => $invoice,
            'mode' => 'edit',
            'clients' => Client::orderBy('name')->get(),
            'projects' => Project::orderBy('title')->get(),
            'statuses' => ['Draft', 'Pending', 'Partially Paid', 'Paid', 'Cancelled'],
        ]);
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        $this->workflow->update($invoice, $request->validated());

        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        abort_unless(request()->user()?->hasRole('Super Admin'), 403);

        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Invoice archived successfully.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->hasRole('Super Admin'), 403);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:invoices,id'],
        ]);

        $count = Invoice::query()->whereKey($validated['ids'])->delete();

        return redirect()->route('invoices.index')->with('success', "{$count} invoice(s) archived successfully.");
    }

    public function download(Invoice $invoice): Response
    {
        $invoice->load(['client', 'project', 'payments']);

        $settings = Setting::query()
            ->whereIn('key', ['company_name', 'company_email', 'company_phone', 'invoice_terms', 'currency'])
            ->pluck('value', 'key');

        $pdf = Pdf::loadView('invoices.pdf', [
            'invoice' => $invoice,
            'settings' => $settings,
        ])->setPaper('a4');

        return $pdf->download($invoice->invoice_number . '.pdf');
    }
}
