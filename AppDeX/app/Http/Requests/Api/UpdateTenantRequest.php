<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateTenantRequest extends FormRequest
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
        $tenantId = $this->route('tenant')->id;

        return [
            'full_name' => ['sometimes', 'string', 'max:255'],
            'phone' => ['sometimes', 'required_without:email', 'nullable', 'string', 'max:20', 'unique:tenants,phone,' . $tenantId, 'regex:/^[0-9]+$/'],
            'email' => ['sometimes', 'required_without:phone', 'nullable', 'email', 'max:255', 'unique:tenants,email,' . $tenantId],
            'room_id' => ['sometimes', 'exists:rooms,id'],
            'status' => ['sometimes', 'string', 'in:active,inactive,suspended'],
            'active' => ['sometimes', 'boolean'],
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
            'full_name.string' => 'Full name must be a string.',
            'full_name.max' => 'Full name cannot exceed 255 characters.',
            'phone.required_without' => 'Either phone number or email is required.',
            'phone.string' => 'Phone number must be a string.',
            'phone.max' => 'Phone number cannot exceed 20 characters.',
            'phone.unique' => 'This phone number is already registered.',
            'phone.regex' => 'Phone number must contain only numbers.',
            'email.required_without' => 'Either email or phone number is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.max' => 'Email address cannot exceed 255 characters.',
            'email.unique' => 'This email address is already registered.',
            'room_id.exists' => 'Selected room does not exist.',
            'status.string' => 'Status must be a string.',
            'status.in' => 'Status must be one of: active, inactive, suspended.',
            'active.boolean' => 'Active status must be true or false.',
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
