<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $invoice->invoice_number }} Invoice</title>
    <style>
        @page {
            margin: 26px;
        }

        body {
            margin: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            line-height: 1.55;
            color: #17212b;
            background: #ffffff;
        }

        .document {
            border: 1px solid #d7e0e7;
        }

        .top-strip {
            height: 8px;
            background: #0f5d73;
        }

        .document-inner {
            padding: 22px 24px 18px;
        }

        .header-table,
        .meta-table,
        .summary-table,
        .amount-table,
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table,
        .meta-table,
        .summary-table,
        .amount-table,
        .footer-table,
        .panel,
        .metric-box,
        .meta-card,
        .notice-box {
            page-break-inside: avoid;
        }

        .header-table td,
        .meta-table td,
        .summary-table td,
        .footer-table td {
            vertical-align: top;
        }

        .brand-lockup {
            margin-bottom: 14px;
        }

        .brand-logo {
            width: 64px;
            height: 64px;
            display: block;
            margin-bottom: 10px;
        }

        .company-name {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .eyebrow {
            color: #6a7886;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-size: 9px;
            margin-bottom: 6px;
        }

        .muted {
            color: #667482;
        }

        .doc-type {
            font-size: 28px;
            font-weight: 700;
            color: #102b39;
            margin: 4px 0 6px;
        }

        .status-chip {
            display: inline-block;
            padding: 6px 12px;
            background: #e8f3f7;
            color: #0f5d73;
            border: 1px solid #bdd4de;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .meta-card {
            border: 1px solid #d7e0e7;
            background: #f7fafc;
            padding: 14px 16px;
        }

        .meta-card table {
            width: 100%;
            border-collapse: collapse;
        }

        .meta-card td {
            padding: 5px 0;
            font-size: 10px;
        }

        .meta-card .label {
            color: #6a7886;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            width: 42%;
        }

        .meta-card .value {
            font-weight: 700;
            color: #17212b;
            text-align: right;
        }

        .metric-row td {
            width: 33.33%;
            padding-right: 10px;
        }

        .metric-box {
            border: 1px solid #d7e0e7;
            background: #f7fafc;
            padding: 12px 14px;
        }

        .metric-label {
            color: #6a7886;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: 9px;
            margin-bottom: 6px;
        }

        .metric-value {
            font-size: 17px;
            font-weight: 700;
            color: #102b39;
        }

        .section {
            margin-top: 16px;
        }

        .section-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #6a7886;
            margin-bottom: 8px;
        }

        .panel {
            border: 1px solid #d7e0e7;
            padding: 14px 15px;
        }

        .summary-table td {
            width: 50%;
            padding-right: 10px;
        }

        .recipient-name {
            font-size: 15px;
            font-weight: 700;
            color: #102b39;
            margin-bottom: 6px;
        }

        .project-name {
            font-size: 15px;
            font-weight: 700;
            color: #102b39;
            margin-bottom: 6px;
        }

        .amount-table td {
            border: 1px solid #d7e0e7;
            padding: 11px 12px;
        }

        .amount-table .label {
            color: #5a6875;
        }

        .amount-table .value {
            text-align: right;
            font-weight: 700;
        }

        .amount-table .total-row td {
            background: #102b39;
            color: #ffffff;
            font-size: 13px;
        }

        .copy {
            white-space: pre-line;
            color: #253341;
        }

        .notice-box {
            border: 1px solid #d9e2e9;
            background: #fbfcfd;
            padding: 12px 14px;
        }

        .notice-box strong {
            color: #102b39;
        }

        .footer-table {
            margin-top: 22px;
            border-top: 1px solid #d7e0e7;
        }

        .footer-table td {
            padding-top: 14px;
            font-size: 10px;
            color: #6a7886;
        }

        .footer-right {
            text-align: right;
        }
    </style>
</head>
<body>
    @php
        $logoPath = public_path('images/coderslk-logo-pdf.png');
        $logoData = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;
        $currency = $settings->get('currency', 'LKR');
    @endphp

    <div class="document">
        <div class="top-strip"></div>
        <div class="document-inner">
            <table class="header-table">
                <tr>
                    <td width="58%">
                        <div class="brand-lockup">
                            @if ($logoData)
                                <img src="{{ $logoData }}" alt="Coders.lk logo" class="brand-logo">
                            @endif
                            <div class="company-name">{{ $settings->get('company_name', 'Coders.lk') }}</div>
                            <div class="muted">{{ $settings->get('company_email', '-') }}</div>
                            <div class="muted">{{ $settings->get('company_phone', '-') }}</div>
                        </div>
                    </td>
                    <td width="42%">
                        <div class="eyebrow">Accounts Document</div>
                        <div class="doc-type">INVOICE</div>
                        <div style="margin-bottom: 10px;">
                            <span class="status-chip">{{ $invoice->status }}</span>
                        </div>
                        <div class="meta-card">
                            <table>
                                <tr>
                                    <td class="label">Invoice No</td>
                                    <td class="value">{{ $invoice->invoice_number }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Issued Date</td>
                                    <td class="value">{{ optional($invoice->invoice_date)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Due Date</td>
                                    <td class="value">{{ optional($invoice->due_date)->format('d M Y') ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Currency</td>
                                    <td class="value">{{ $currency }}</td>
                                </tr>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>

            <table class="meta-table section metric-row">
                <tr>
                    <td>
                        <div class="metric-box">
                            <div class="metric-label">Total Amount</div>
                            <div class="metric-value">{{ $currency }} {{ number_format((float) $invoice->total_amount, 2) }}</div>
                        </div>
                    </td>
                    <td>
                        <div class="metric-box">
                            <div class="metric-label">Paid Amount</div>
                            <div class="metric-value">{{ $currency }} {{ number_format((float) $invoice->paid_amount, 2) }}</div>
                        </div>
                    </td>
                    <td style="padding-right: 0;">
                        <div class="metric-box">
                            <div class="metric-label">Balance Due</div>
                            <div class="metric-value">{{ $currency }} {{ number_format((float) $invoice->balance_due, 2) }}</div>
                        </div>
                    </td>
                </tr>
            </table>

            <table class="summary-table section">
                <tr>
                    <td>
                        <div class="section-title">Bill To</div>
                        <div class="panel">
                            <div class="recipient-name">{{ $invoice->client?->name ?? '-' }}</div>
                            <div>{{ $invoice->client?->company_name ?? '-' }}</div>
                            <div>{{ $invoice->client?->email ?? '-' }}</div>
                            <div>{{ $invoice->client?->phone ?? '-' }}</div>
                            <div class="copy">{{ $invoice->client?->address ?? '-' }}</div>
                        </div>
                    </td>
                    <td style="padding-right: 0;">
                        <div class="section-title">Project Summary</div>
                        <div class="panel">
                            <div class="project-name">{{ $invoice->project?->title ?? 'General Billing' }}</div>
                            @if ($invoice->project?->description)
                                <div class="copy" style="margin-top: 8px;">{{ $invoice->project->description }}</div>
                            @endif
                        </div>
                    </td>
                </tr>
            </table>

            <div class="section">
                <div class="section-title">Amount Breakdown</div>
                <table class="amount-table">
                    <tr>
                        <td class="label">Subtotal</td>
                        <td class="value">{{ $currency }} {{ number_format((float) $invoice->subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Discount</td>
                        <td class="value">{{ $currency }} {{ number_format((float) $invoice->discount_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Paid Amount</td>
                        <td class="value">{{ $currency }} {{ number_format((float) $invoice->paid_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Balance Due</td>
                        <td class="value">{{ $currency }} {{ number_format((float) $invoice->balance_due, 2) }}</td>
                    </tr>
                    <tr class="total-row">
                        <td>Total Amount</td>
                        <td class="value">{{ $currency }} {{ number_format((float) $invoice->total_amount, 2) }}</td>
                    </tr>
                </table>
            </div>

            <table class="summary-table section">
                <tr>
                    <td>
                        <div class="section-title">Notes</div>
                        <div class="panel copy">{{ $invoice->notes ?: 'No additional notes provided for this invoice.' }}</div>
                    </td>
                    <td style="padding-right: 0;">
                        <div class="section-title">Terms and Conditions</div>
                        <div class="panel copy">{{ $invoice->terms_and_conditions ?: $settings->get('invoice_terms', 'No terms and conditions added.') }}</div>
                    </td>
                </tr>
            </table>

            <div class="section notice-box">
                <strong>Payment Notice:</strong>
                Please reference <strong>{{ $invoice->invoice_number }}</strong> when making payment. Contact {{ $settings->get('company_email', 'the billing team') }} for clarifications or updated settlement details.
            </div>

            <table class="footer-table">
                <tr>
                    <td>Generated from Coders.lk Commercial ERP</td>
                    <td class="footer-right">Prepared on {{ now()->format('d M Y h:i A') }}</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
