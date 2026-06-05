<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Finance\StorePaymentRequest;
use App\Http\Requests\Finance\UpdatePaymentRequest;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Services\Finance\PaymentWorkflowService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentWorkflowService $workflow)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $payments = Payment::query()
            ->with(['client', 'project', 'invoice'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('payment_method', 'like', "%{$search}%")
                        ->orWhereHas('client', fn ($clientQuery) => $clientQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('project', fn ($projectQuery) => $projectQuery->where('title', 'like', "%{$search}%"));
                });
            })
            ->latest('payment_date')
            ->paginate(10)
            ->withQueryString();

        return view('payments.index', compact('payments', 'search'));
    }

    public function create(): View
    {
        return view('payments.form', [
            'payment' => new Payment(),
            'mode' => 'create',
            'clients' => Client::orderBy('name')->get(),
            'projects' => Project::orderBy('title')->get(),
            'invoices' => Invoice::orderByDesc('invoice_date')->get(),
            'statuses' => ['Pending', 'Partially Paid', 'Paid', 'Refunded'],
            'methods' => ['Cash', 'Bank Transfer', 'Card', 'Online Payment'],
        ]);
    }

    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $this->workflow->create($request->validated(), $request->user());

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment): View
    {
        $payment->load(['client', 'project', 'invoice']);

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment): View
    {
        return view('payments.form', [
            'payment' => $payment,
            'mode' => 'edit',
            'clients' => Client::orderBy('name')->get(),
            'projects' => Project::orderBy('title')->get(),
            'invoices' => Invoice::orderByDesc('invoice_date')->get(),
            'statuses' => ['Pending', 'Partially Paid', 'Paid', 'Refunded'],
            'methods' => ['Cash', 'Bank Transfer', 'Card', 'Online Payment'],
        ]);
    }

    public function update(UpdatePaymentRequest $request, Payment $payment): RedirectResponse
    {
        $this->workflow->update($payment, $request->validated(), $request->user());

        return redirect()->route('payments.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        abort_unless(request()->user()?->hasRole('Super Admin'), 403);

        $this->workflow->delete($payment);

        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->hasRole('Super Admin'), 403);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:payments,id'],
        ]);

        $payments = Payment::query()->whereKey($validated['ids'])->get();

        foreach ($payments as $payment) {
            $this->workflow->delete($payment);
        }

        return redirect()->route('payments.index')->with('success', $payments->count() . ' payment(s) deleted successfully.');
    }
}
