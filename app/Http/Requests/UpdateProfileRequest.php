<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Any authenticated user can update their own profile
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', 'unique:users,email,' . $this->user()->id],
            'phone' => ['nullable', 'string', 'max:20'],
        ];

        // Add specific rules based on user type
        if ($this->user()->type === 'student') {
            $rules = array_merge($rules, [
                'academic_year' => ['nullable', 'string', 'max:255'],
                'specialization' => ['nullable', 'string', 'max:255'],
            ]);
        } elseif ($this->user()->type === 'instructor') {
            $rules = array_merge($rules, [
                'title' => ['nullable', 'string', 'max:255'],
                'bio' => ['nullable', 'string'],
            ]);
        }

        return $rules;
    }
}
