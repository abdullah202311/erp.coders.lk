<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $quotation->quotation_number }} - Quotation</title>
    <style>
        :root {
            --ink: #17212b;
            --muted: #5c6877;
            --line: #d6dde5;
            --soft: #f4f7fa;
            --brand: #0f5d73;
        }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; font-family: Arial, sans-serif; color: var(--ink); background: #eef2f6; }
        .sheet { max-width: 920px; margin: 0 auto; background: #fff; border: 1px solid var(--line); padding: 40px; }
        .topbar { display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; margin-bottom: 32px; }
        .brand-header { display: flex; align-items: center; gap: 18px; }
        .brand-logo { width: 78px; height: 78px; border-radius: 20px; object-fit: cover; display: block; }
        .brand h1 { margin: 0 0 8px; font-size: 28px; }
        .brand p, .muted { margin: 0; color: var(--muted); }
        .status { display: inline-block; padding: 8px 12px; border: 1px solid var(--line); background: var(--soft); font-weight: 700; }
        .meta-grid, .amount-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
        .panel { border: 1px solid var(--line); padding: 18px; background: #fff; }
        .label { font-size: 12px; text-transform: uppercase; letter-spacing: 0.08em; color: var(--muted); margin-bottom: 8px; }
        .section { margin-bottom: 24px; }
        .section h2 { margin: 0 0 12px; font-size: 18px; }
        .section-body { white-space: pre-line; line-height: 1.6; }
        .amounts { width: 100%; border-collapse: collapse; }
        .amounts td { padding: 10px 12px; border: 1px solid var(--line); }
        .amounts tr:last-child td { font-weight: 700; background: var(--soft); }
        .actions { max-width: 920px; margin: 0 auto 16px; display: flex; justify-content: flex-end; }
        .actions button { border: 0; background: var(--brand); color: #fff; padding: 12px 18px; cursor: pointer; }
        .signatures { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; margin-top: 40px; }
        .signature-line { border-top: 1px solid var(--ink); padding-top: 8px; }
        @media print {
            body { background: #fff; padding: 0; }
            .actions { display: none; }
            .sheet { max-width: none; margin: 0; border: 0; padding: 0; }
        }
    </style>
</head>
<body>
    @php
        $companyEmail = \App\Models\Setting::query()->where('key', 'company_email')->value('value') ?: 'hello@coders.lk';
        $companyPhone = \App\Models\Setting::query()->where('key', 'company_phone')->value('value') ?: '+94 76 680 0942';
    @endphp

    <div class="actions">
        <button onclick="window.print()">Print Quotation</button>
    </div>

    <div class="sheet">
        <div class="topbar">
            <div class="brand-header">
                <img src="{{ asset('images/coderslk-logo-transparent.png') }}" alt="Coders.lk logo" class="brand-logo">
                <div class="brand">
                    <h1>Coders.lk</h1>
                    <p>Commercial ERP Quotation</p>
                    <p>{{ $companyEmail }}</p>
                    <p>{{ $companyPhone }}</p>
                    <p class="muted">Quotation Number: {{ $quotation->quotation_number }}</p>
                </div>
            </div>
            <div>
                <div class="status">{{ $quotation->status }}</div>
            </div>
        </div>

        <div class="meta-grid">
            <div class="panel">
                <div class="label">Client Details</div>
                <div>{{ $quotation->client?->name ?? '-' }}</div>
                <div>{{ $quotation->client?->company_name ?? '-' }}</div>
                <div>{{ $quotation->client?->email ?? '-' }}</div>
                <div>{{ $quotation->client?->phone ?? '-' }}</div>
                <div>{{ $quotation->client?->address ?? '-' }}</div>
            </div>
            <div class="panel">
                <div class="label">Quotation Details</div>
                <div>Quotation Date: {{ optional($quotation->quotation_date)->format('d M Y') }}</div>
                <div>Valid Until: {{ optional($quotation->valid_until)->format('d M Y') ?: '-' }}</div>
                <div>Prepared By: {{ $quotation->createdBy?->name ?? 'System' }}</div>
                <div>Linked Project: {{ $quotation->project?->title ?? 'Not linked' }}</div>
            </div>
        </div>

        <div class="section">
            <h2>Project Details</h2>
            <div class="panel">
                <div class="label">Project Title</div>
                <div class="section-body">{{ $quotation->project_title ?: ($quotation->project?->title ?? 'Project scope not specified') }}</div>
            </div>
        </div>

        <div class="section">
            <div class="panel">
                <div class="label">Project Scope</div>
                <div class="section-body">{{ $quotation->project_description ?: ($quotation->project?->description ?? 'No project description captured.') }}</div>
            </div>
        </div>

        <div class="section">
            <div class="panel">
                <div class="label">Technologies</div>
                <div class="section-body">{{ $quotation->technologies_summary ?: ($quotation->project?->technologies_summary ?? 'No technologies listed.') }}</div>
            </div>
        </div>

        <div class="section amount-grid">
            <div class="panel">
                <div class="label">Commercial Notes</div>
                <div class="section-body">{{ $quotation->notes ?: 'No notes added.' }}</div>
            </div>
            <div class="panel">
                <div class="label">Pricing</div>
                <table class="amounts">
                    <tr>
                        <td>Price</td>
                        <td style="text-align: right;">LKR {{ number_format((float) $quotation->subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Discount</td>
                        <td style="text-align: right;">LKR {{ number_format((float) $quotation->discount_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Total</td>
                        <td style="text-align: right;">LKR {{ number_format((float) $quotation->total_amount, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="section">
            <div class="panel">
                <div class="label">Terms and Conditions</div>
                <div class="section-body">{{ $quotation->terms_and_conditions ?: 'No terms and conditions added.' }}</div>
            </div>
        </div>

        <div class="signatures">
            <div>
                <div class="signature-line">Authorized by Coders.lk</div>
            </div>
            <div>
                <div class="signature-line">Accepted by Client</div>
            </div>
        </div>
    </div>
</body>
</html>
