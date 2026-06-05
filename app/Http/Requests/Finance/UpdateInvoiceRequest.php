<?php

namespace App\Http\Requests\Finance;

use Illuminate\Validation\Rule;

class UpdateInvoiceRequest extends StoreInvoiceRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('invoices.update') ?? false;
    }

    public function rules(): array
    {
        $invoiceId = $this->route('invoice')?->id;
        $rules = parent::rules();
        $rules['invoice_number'] = ['nullable', 'string', 'max:255', Rule::unique('invoices', 'invoice_number')->ignore($invoiceId)];

        return $rules;
    }
}
