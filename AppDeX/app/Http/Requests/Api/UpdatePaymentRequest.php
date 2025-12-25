<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdatePaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $paymentId = $this->route('payment')->id;

        return [
            'amount' => ['sometimes', 'numeric', 'min:0.01', 'max:999999.99'],
            'payment_date' => ['sometimes', 'date', 'before_or_equal:today'],
            'method' => ['sometimes', 'string', 'in:cash,bank,gcash,paymaya,bank_transfer,bank-transfer,credit_card,mobile_money,check,other'],
            'receipt_no' => ['nullable', 'string', 'max:100', 'unique:payments,receipt_no,' . $paymentId],
            'note' => ['nullable', 'string', 'max:500'],
            'status' => ['sometimes', 'string', 'in:pending,completed,failed,cancelled'],
        ];
    }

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
