<?php

namespace App\Http\Requests\Api\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Propaganistas\LaravelPhone\PhoneNumber;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return config('extra_service.system_config.user_registration.is_enabled');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'country_code' => [config('extra_service.system_config.phone_verification.is_enabled') ? 'required' : 'nullable', 'string', 'max:255'],
            'phone' => [config('extra_service.system_config.phone_verification.is_enabled') ? 'required' : 'nullable', 'unique:users,phone', 'phone:'.$this->country_code],
            'password' => ['required', 'confirmed', Password::defaults()],
            'referer' => ['nullable', 'string', 'max:255'],
            'agree' => [config('extra_service.system_config.agreement_trams_and_policy.is_enabled') ? 'required' : 'nullable', 'in:1'],
        ];

        return $rules;
    }

    public function prepareForValidation()
    {
        if (isset($this->phone)) {
            $this->merge([
                'phone' => new PhoneNumber($this->phone),
            ]);
        }
    }

    public function validated($key = null, $default = null)
    {

        $data = parent::validated();

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        if (isset($data['referer'])) {
            unset($data['referer']);
        }

        return $data;

    }

    public function messages()
    {
        return [
            'phone.phone' => __('Please enter a valid phone number.'),
        ];
    }
}
