<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Finance\StoreQuotationRequest;
use App\Http\Requests\Finance\UpdateQuotationRequest;
use App\Models\Client;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\Setting;
use App\Services\Finance\QuotationWorkflowService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class QuotationController extends Controller
{
    public function __construct(private readonly QuotationWorkflowService $workflow)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $quotations = Quotation::query()
            ->with(['client', 'project'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('quotation_number', 'like', "%{$search}%")
                        ->orWhere('project_title', 'like', "%{$search}%")
                        ->orWhereHas('client', fn ($clientQuery) => $clientQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('project', fn ($projectQuery) => $projectQuery->where('title', 'like', "%{$search}%"));
                });
            })
            ->latest('quotation_date')
            ->paginate(10)
            ->withQueryString();

        return view('quotations.index', compact('quotations', 'search'));
    }

    public function create(): View
    {
        return view('quotations.form', [
            'quotation' => new Quotation(),
            'mode' => 'create',
            'clients' => Client::query()->orderBy('name')->get(),
            'projects' => Project::query()->with('client')->orderBy('title')->get(),
            'statuses' => ['Draft', 'Sent', 'Accepted', 'Rejected', 'Expired'],
        ]);
    }

    public function store(StoreQuotationRequest $request): RedirectResponse
    {
        $quotation = $this->workflow->create($request->validated(), $request->user());

        return redirect()->route('quotations.show', $quotation)->with('success', 'Quotation created successfully.');
    }

    public function show(Quotation $quotation): View
    {
        $quotation->load(['client', 'project', 'createdBy']);

        return view('quotations.show', compact('quotation'));
    }

    public function edit(Quotation $quotation): View
    {
        return view('quotations.form', [
            'quotation' => $quotation,
            'mode' => 'edit',
            'clients' => Client::query()->orderBy('name')->get(),
            'projects' => Project::query()->with('client')->orderBy('title')->get(),
            'statuses' => ['Draft', 'Sent', 'Accepted', 'Rejected', 'Expired'],
        ]);
    }

    public function update(UpdateQuotationRequest $request, Quotation $quotation): RedirectResponse
    {
        $quotation = $this->workflow->update($quotation, $request->validated());

        return redirect()->route('quotations.show', $quotation)->with('success', 'Quotation updated successfully.');
    }

    public function destroy(Quotation $quotation): RedirectResponse
    {
        abort_unless(request()->user()?->hasRole('Super Admin'), 403);

        $quotation->delete();

        return redirect()->route('quotations.index')->with('success', 'Quotation archived successfully.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->hasRole('Super Admin'), 403);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:quotations,id'],
        ]);

        $count = Quotation::query()->whereKey($validated['ids'])->delete();

        return redirect()->route('quotations.index')->with('success', "{$count} quotation(s) archived successfully.");
    }

    public function download(Quotation $quotation): Response
    {
        $quotation->load(['client', 'project', 'createdBy']);

        $settings = Setting::query()
            ->whereIn('key', ['company_name', 'company_email', 'company_phone', 'quotation_terms', 'currency'])
            ->pluck('value', 'key');

        $pdf = Pdf::loadView('quotations.pdf', [
            'quotation' => $quotation,
            'settings' => $settings,
        ])->setPaper('a4');

        return $pdf->download($quotation->quotation_number . '.pdf');
    }

    public function print(Quotation $quotation): View
    {
        $quotation->load(['client', 'project', 'createdBy']);

        return view('quotations.print', compact('quotation'));
    }
}
