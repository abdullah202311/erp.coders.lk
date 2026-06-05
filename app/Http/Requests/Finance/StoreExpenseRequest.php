<?php

namespace App\Http\Requests\Finance;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('expenses.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'category' => ['required', Rule::in(['Salary', 'Hosting', 'Domain', 'Marketing', 'Office', 'Software', 'Other'])],
            'expense_date' => ['required', 'date'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'receipt_path' => ['nullable', 'string', 'max:255'],
        ];
    }
}
