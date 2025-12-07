<?php

namespace App\Http\Requests\Admin\Contest;

use Illuminate\Foundation\Http\FormRequest;

class PrizeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:191',
            'amount' => 'required|numeric|min:0',
            'rank' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('This field is required'),
            'amount.required' => __('This field is required'),
            'rank.required' => __('This field is required'),
            'amount.numeric' => __('The amount must be a number'),
            'rank.integer' => __('The rank must be an integer'),
            'rank.min' => __('The rank must be at least 1'),
        ];
    }
}
