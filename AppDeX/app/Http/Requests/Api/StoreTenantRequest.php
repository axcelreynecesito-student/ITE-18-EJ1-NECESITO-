<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreTenantRequest extends FormRequest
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
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required_without:email', 'nullable', 'string', 'max:20', 'unique:tenants,phone', 'regex:/^[0-9]+$/'],
            'email' => ['required_without:phone', 'nullable', 'email', 'max:255', 'unique:tenants,email'],
            'room_id' => [
                'required', 
                'exists:rooms,id',
                function ($attribute, $value, $fail) {
                    $room = \App\Models\Room::withCount('tenants')->find($value);
                    if ($room && $room->tenants_count >= $room->capacity) {
                        $fail('The selected room is already at full capacity.');
                    }
                },
            ],
            'status' => ['required', 'string', 'in:active,inactive,suspended'],
            'active' => ['boolean'],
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
            'full_name.required' => 'Full name is required.',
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
            'room_id.required' => 'Room selection is required.',
            'room_id.exists' => 'Selected room does not exist.',
            'status.required' => 'Tenant status is required.',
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
