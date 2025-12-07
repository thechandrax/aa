<?php

namespace App\Http\Requests\Admin\Contest;

use Illuminate\Foundation\Http\FormRequest;

class ContestRequest extends FormRequest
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
            'lang' => 'required|array',
            'lang.*.locale' => 'required|string|',
            'lang.*.title' => 'required|string|max:191',
            'lang.*.tags' => 'nullable|array',
            'lang.*.tags.*' => 'nullable|string',
            'lang.*.description' => 'required|string|max:2000',
            'image' => 'required|string|max:191',
            'banner_image' => 'nullable|string|max:191',
            'category_id' => 'required|exists:contest_categories,id',
            'start_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'end_time' => ['required', 'date_format:H:i'],
            'is_free' => 'required|boolean',
            'entry_fee' => 'required_if:is_free,false|numeric|min:0',
            'is_featured' => 'required|boolean',
            'participant_limit' => 'required|integer|min:1',
        ];
    }

    public function contestValidated(): array
    {
        $validated = $this->validated();

        $validated['start_time'] = $validated['start_date'].' '.$validated['start_time'];
        $validated['end_time'] = $validated['end_date'].' '.$validated['end_time'];

        return [
            'image' => $validated['image'],
            'banner_image' => $validated['banner_image'],
            'category_id' => $validated['category_id'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'is_free' => $validated['is_free'],
            'entry_fee' => $validated['entry_fee'] ?? 0.00,
            'is_featured' => $validated['is_featured'],
            'participant_limit' => $validated['participant_limit'],
        ];
    }

    public function messages(): array
    {
        return [
            'lang.*.title.required' => __('This field is required'),
            'lang.*.description.required' => __('This field is required'),
            'image.required' => __('This field is required'),
            'start_time.required' => __('This field is required'),
            'end_time.required' => __('This field is required'),
            'point_to_pass.required' => __('This field is required'),
            'is_free.required' => __('This field is required'),
            'entry_fee.required_if' => __('This field is required when the contest is not free'),
            'is_featured.required' => __('This field is required'),
            'start_time.date_format' => __('The start time must be a valid date format (Y-m-d)'),
            'end_time.date_format' => __('The end time must be a valid date format (Y-m-d)'),
            'end_time.after' => __('The end time must be after the start time'),
            'entry_fee.numeric' => __('The entry fee must be a number'),
            'entry_fee.min' => __('The entry fee must be at least 0'),
            'point_to_pass.integer' => __('The point to pass must be an integer'),
            'point_to_pass.min' => __('The point to pass must be at least 0'),
            'participant_limit.integer' => __('The participant limit must be an integer'),
            'participant_limit.min' => __('The participant limit must be at least 1'),
            'lang.*.locale.required' => __('The locale field is required'),
            'lang.*.locale.string' => __('The locale must be a string'),
            'lang.*.locale.max' => __('The locale may not be greater than 191 characters'),
            'lang.*.title.max' => __('The title may not be greater than 191 characters'),
            'lang.*.description.max' => __('The description may not be greater than 2000 characters'),
        ];
    }

    public function attributes(): array
    {
        return [
            'lang.*.title' => __('Title'),
            'lang.*.description' => __('Description'),
            'image' => __('Image'),
            'banner_image' => __('Banner Image'),
            'category_id' => __('Category'),
            'start_time' => __('Start Time'),
            'end_time' => __('End Time'),
            'point_to_pass' => __('Point To Pass'),
            'is_free' => __('Is Free'),
            'entry_fee' => __('Entry Fee'),
            'is_featured' => __('Is Featured'),
            'participant_limit' => __('Participant Limit'),
        ];
    }
}
