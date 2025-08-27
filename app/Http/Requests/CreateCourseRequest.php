<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->type === 'instructor';
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'thumbnail' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_free' => ['required', 'boolean'],
            'category' => ['required', 'string', 'max:255'],
            'year' => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
        ];
    }
}
