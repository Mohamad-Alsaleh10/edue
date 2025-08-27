<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateAnnouncementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->type === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'course_id' => ['nullable', 'exists:courses,id'],
            'content' => ['required', 'string'],
            'publish_date' => ['required', 'date', 'after_or_equal:today'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:publish_date'],
            'is_important' => ['required', 'boolean'],
        ];
    }
}
