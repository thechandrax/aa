<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PlatformFeeRequest extends FormRequest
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
            'starting_range' => 'required|numeric|min:0',
            'ending_range' => 'required|numeric|min:0|gt:starting_range',
            'fee' => 'required|numeric|min:0',
            'type' => 'required|in:percentage,fixed',
            'fee_type' => 'required|in:sell,rental',
        ];
    }
}
