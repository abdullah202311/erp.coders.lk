<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $quotation->quotation_number }} Quotation</title>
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
            background: #d8842f;
        }

        .document-inner {
            padding: 22px 24px 18px;
        }

        .header-table,
        .meta-table,
        .summary-table,
        .amount-table,
        .footer-table,
        .sign-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table,
        .meta-table,
        .summary-table,
        .amount-table,
        .footer-table,
        .sign-table,
        .panel,
        .metric-box,
        .meta-card {
            page-break-inside: avoid;
        }

        .header-table td,
        .meta-table td,
        .summary-table td,
        .footer-table td,
        .sign-table td {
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
            color: #7a6c5d;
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
            background: #fff4e8;
            color: #9a5b17;
            border: 1px solid #efcfaa;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .meta-card {
            border: 1px solid #d7e0e7;
            background: #fdfaf7;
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
            width: 44%;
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
            background: #fdfaf7;
            padding: 12px 14px;
        }

        .metric-label {
            color: #7a6c5d;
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

        .recipient-name,
        .project-name {
            font-size: 15px;
            font-weight: 700;
            color: #102b39;
            margin-bottom: 6px;
        }

        .copy {
            white-space: pre-line;
            color: #253341;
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

        .sign-table td {
            width: 50%;
            padding-top: 28px;
            padding-right: 14px;
        }

        .sign-line {
            border-top: 1px solid #bfc9d2;
            padding-top: 8px;
            color: #667482;
            font-size: 10px;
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
                        <div class="eyebrow">Commercial Proposal</div>
                        <div class="doc-type">QUOTATION</div>
                        <div style="margin-bottom: 10px;">
                            <span class="status-chip">{{ $quotation->status }}</span>
                        </div>
                        <div class="meta-card">
                            <table>
                                <tr>
                                    <td class="label">Quotation No</td>
                                    <td class="value">{{ $quotation->quotation_number }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Issued Date</td>
                                    <td class="value">{{ optional($quotation->quotation_date)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="label">Valid Until</td>
                                    <td class="value">{{ optional($quotation->valid_until)->format('d M Y') ?: '-' }}</td>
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
                            <div class="metric-label">Quoted Price</div>
                            <div class="metric-value">{{ $currency }} {{ number_format((float) $quotation->subtotal, 2) }}</div>
                        </div>
                    </td>
                    <td>
                        <div class="metric-box">
                            <div class="metric-label">Discount</div>
                            <div class="metric-value">{{ $currency }} {{ number_format((float) $quotation->discount_amount, 2) }}</div>
                        </div>
                    </td>
                    <td style="padding-right: 0;">
                        <div class="metric-box">
                            <div class="metric-label">Final Value</div>
                            <div class="metric-value">{{ $currency }} {{ number_format((float) $quotation->total_amount, 2) }}</div>
                        </div>
                    </td>
                </tr>
            </table>

            <table class="summary-table section">
                <tr>
                    <td>
                        <div class="section-title">Client Details</div>
                        <div class="panel">
                            <div class="recipient-name">{{ $quotation->client?->name ?? '-' }}</div>
                            <div>{{ $quotation->client?->company_name ?? '-' }}</div>
                            <div>{{ $quotation->client?->email ?? '-' }}</div>
                            <div>{{ $quotation->client?->phone ?? '-' }}</div>
                            <div class="copy">{{ $quotation->client?->address ?? '-' }}</div>
                        </div>
                    </td>
                    <td style="padding-right: 0;">
                        <div class="section-title">Proposal Summary</div>
                        <div class="panel">
                            <div class="project-name">{{ $quotation->project_title ?: ($quotation->project?->title ?? 'Custom Proposal') }}</div>
                            <div class="muted">Prepared By: {{ $quotation->createdBy?->name ?? 'System' }}</div>
                        </div>
                    </td>
                </tr>
            </table>

            <div class="section">
                <div class="section-title">Project Scope</div>
                <div class="panel copy">{{ $quotation->project_description ?: ($quotation->project?->description ?? 'No project description captured.') }}</div>
            </div>

            <div class="section">
                <div class="section-title">Technologies</div>
                <div class="panel copy">{{ $quotation->technologies_summary ?: ($quotation->project?->technologies_summary ?? 'No technologies listed.') }}</div>
            </div>

            <div class="section">
                <div class="section-title">Commercial Breakdown</div>
                <table class="amount-table">
                    <tr>
                        <td class="label">Price</td>
                        <td class="value">{{ $currency }} {{ number_format((float) $quotation->subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Discount</td>
                        <td class="value">{{ $currency }} {{ number_format((float) $quotation->discount_amount, 2) }}</td>
                    </tr>
                    <tr class="total-row">
                        <td>Total Proposal Value</td>
                        <td class="value">{{ $currency }} {{ number_format((float) $quotation->total_amount, 2) }}</td>
                    </tr>
                </table>
            </div>

            <table class="summary-table section">
                <tr>
                    <td>
                        <div class="section-title">Notes</div>
                        <div class="panel copy">{{ $quotation->notes ?: 'No additional notes provided for this quotation.' }}</div>
                    </td>
                    <td style="padding-right: 0;">
                        <div class="section-title">Terms and Conditions</div>
                        <div class="panel copy">{{ $quotation->terms_and_conditions ?: $settings->get('quotation_terms', 'No terms and conditions added.') }}</div>
                    </td>
                </tr>
            </table>

            <table class="sign-table">
                <tr>
                    <td>
                        <div class="sign-line">Authorized by Coders.lk</div>
                    </td>
                    <td style="padding-right: 0;">
                        <div class="sign-line">Accepted by Client</div>
                    </td>
                </tr>
            </table>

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
