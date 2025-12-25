<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StorePaymentRequest extends FormRequest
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
            'invoice_id' => ['required', 'exists:invoices,id'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
            'payment_date' => ['required', 'date'],
            'period_month' => ['nullable', 'integer', 'min:1', 'max:12'],
            'method' => ['required', 'string', 'in:cash,bank,gcash,paymaya,bank_transfer,bank-transfer,credit_card,mobile_money,check,other'],
            'receipt_no' => ['nullable', 'string', 'max:100', 'unique:payments,receipt_no'],
            'note' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'string', 'in:pending,completed,failed,cancelled'],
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
            'invoice_id.required' => 'Invoice selection is required.',
            'invoice_id.exists' => 'Selected invoice does not exist.',
            'amount.required' => 'Payment amount is required.',
            'amount.numeric' => 'Payment amount must be a number.',
            'amount.min' => 'Payment amount must be at least 0.01.',
            'amount.max' => 'Payment amount cannot exceed 999,999.99.',
            'payment_date.required' => 'Payment date is required.',
            'payment_date.date' => 'Payment date must be a valid date.',
            'payment_date.before_or_equal' => 'Payment date cannot be in the future.',
            'period_month.required' => 'Period month is required.',
            'period_month.integer' => 'Period month must be an integer.',
            'period_month.min' => 'Period month must be between 1 and 12.',
            'period_month.max' => 'Period month must be between 1 and 12.',
            'method.required' => 'Payment method is required.',
            'method.string' => 'Payment method must be a string.',
            'method.in' => 'Payment method must be one of: cash, bank-transfer, gcash, paymaya, bank, credit_card, mobile_money, check, other.',
            'receipt_no.string' => 'Receipt number must be a string.',
            'receipt_no.max' => 'Receipt number cannot exceed 100 characters.',
            'receipt_no.unique' => 'This receipt number already exists.',
            'note.string' => 'Note must be a string.',
            'note.max' => 'Note cannot exceed 500 characters.',
            'status.required' => 'Payment status is required.',
            'status.string' => 'Status must be a string.',
            'status.in' => 'Status must be one of: pending, completed, failed, cancelled.',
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
