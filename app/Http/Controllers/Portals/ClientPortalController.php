<?php

namespace App\Http\Controllers\Portals;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class ClientPortalController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }

    public function downloadInvoice(Invoice $invoice): Response
    {
        abort_unless(request()->user()?->client_id === $invoice->client_id, 403);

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

    public function downloadQuotation(Quotation $quotation): Response
    {
        abort_unless(request()->user()?->client_id === $quotation->client_id, 403);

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
}
