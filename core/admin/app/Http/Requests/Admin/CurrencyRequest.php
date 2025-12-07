<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CurrencyRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'code' => 'required|alpha_dash|max:3|unique:currencies,code,'.$this->route('currency')->id,
            'symbol' => 'required|max:10',
            'thousand_separator' => 'required|max:10',
            'decimal_separator' => 'required|max:10',
            'rate' => 'required|numeric',
            'symbol_position' => 'required|in:'.implode(',', array_keys(config('currencies.formats'))),
            'precision' => 'required|numeric',
            'is_default' => 'nullable|in:1,0',
        ];
    }
}
