<?php

namespace App\Http\Requests\Admin\Badge;

use App\Services\Quiz\BadgeService;
use Illuminate\Foundation\Http\FormRequest;

class BadgeRequest extends FormRequest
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
            'title' => 'required|string|max:191',
            'description' => 'required|string',
            'icon' => 'required|string|max:191',
            'criteria' => 'required|array',
            'criteria.type' => 'required|string|in:' . implode(',', BadgeService::getCriteriaTypes()),
            'criteria.value' => 'required|numeric',
            'status' => 'required|in:active,inactive',
        ];
    }

    public function badgeValidated()
    {
        if (isset($validated['criteria']) && is_array($validated['criteria'])) {
            $validated['criteria'] = json_encode($validated['criteria']);
        }        
        return $this->validated();
    }

}
