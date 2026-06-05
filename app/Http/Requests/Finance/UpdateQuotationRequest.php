<?php

namespace App\Http\Requests\Finance;

use Illuminate\Validation\Rule;

class UpdateQuotationRequest extends StoreQuotationRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('quotations.update') ?? false;
    }

    public function rules(): array
    {
        $quotationId = $this->route('quotation')?->id;
        $rules = parent::rules();
        $rules['quotation_number'] = ['nullable', 'string', 'max:255', Rule::unique('quotations', 'quotation_number')->ignore($quotationId)];

        return $rules;
    }
}
