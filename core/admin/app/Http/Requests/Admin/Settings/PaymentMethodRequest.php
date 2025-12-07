<?php

namespace App\Http\Requests\Admin\Settings;

use Illuminate\Foundation\Http\FormRequest;

class PaymentMethodRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        return [
            'name' => 'required|string|max:255',
            'image' => 'nullable|string',
            'min' => 'required|numeric',
            'max' => 'required|numeric',
            'percent_charge' => 'required|numeric',
            'fixed_charge' => 'required|numeric',
            'pay_instructions' => 'nullable|string|max:1500',
            'status' => 'nullable|in:active,inactive',
            'is_test' => 'nullable|in:1,0',
            'supported_currencies' => 'nullable|array',
            'meta' => 'nullable|array',
        ];
    }

    public function messages()
    {
        return [
            'min.numeric' => 'The min field must be a number.',
            'max.numeric' => 'The max field must be a number.',
            'percent_charge.numeric' => 'The percent charge field must be a number.',
            'fixed_charge.numeric' => 'The fixed charge field must be a number.',
        ];
    }

    public function validated($key = null, $default = null)
    {
        $data = parent::validated();

        if (! isset($data['type']) && $this->method() === 'POST') {
            $data['type'] = 'manual';
        }

        return $data;
    }
}
