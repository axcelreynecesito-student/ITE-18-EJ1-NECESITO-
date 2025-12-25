<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tenant_id' => ['required', 'exists:tenants,id'],
            'period_month' => ['required', 'integer', 'min:1', 'max:12'],
            'period_year' => ['required', 'integer', 'min:2020', 'max:2030'],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
            'status' => ['required', 'string', 'in:unpaid,paid,overdue,cancelled'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:500'],
            'items.*.amount' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tenant_id.required' => 'Tenant selection is required.',
            'tenant_id.exists' => 'Selected tenant does not exist.',
            'period_month.required' => 'Period month is required.',
            'period_month.integer' => 'Period month must be an integer.',
            'period_month.min' => 'Period month must be between 1 and 12.',
            'period_month.max' => 'Period month must be between 1 and 12.',
            'period_year.required' => 'Period year is required.',
            'period_year.integer' => 'Period year must be an integer.',
            'period_year.min' => 'Period year must be 2020 or later.',
            'period_year.max' => 'Period year must be 2030 or earlier.',
            'due_date.required' => 'Due date is required.',
            'due_date.date' => 'Due date must be a valid date.',
            'due_date.after' => 'Due date must be after today.',
            'status.required' => 'Invoice status is required.',
            'status.string' => 'Status must be a string.',
            'status.in' => 'Status must be one of: unpaid, paid, overdue, cancelled.',
            'items.required' => 'Invoice items are required.',
            'items.array' => 'Items must be an array.',
            'items.min' => 'At least one item is required.',
            'items.*.description.required' => 'Item description is required.',
            'items.*.description.string' => 'Item description must be a string.',
            'items.*.description.max' => 'Item description cannot exceed 500 characters.',
            'items.*.amount.required' => 'Item amount is required.',
            'items.*.amount.numeric' => 'Item amount must be a number.',
            'items.*.amount.min' => 'Item amount must be at least 0.01.',
            'items.*.amount.max' => 'Item amount cannot exceed 999,999.99.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param Validator $validator
     * @return void
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}
