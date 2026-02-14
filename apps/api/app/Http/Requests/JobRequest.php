<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'family' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'salary_low' => 'nullable|integer|min:0',
            'salary_high' => 'nullable|integer|min:0|gte:salary_low',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Job title is required',
            'family.required' => 'Job family is required',
            'salary_high.gte' => 'Maximum salary must be greater than or equal to minimum salary',
        ];
    }
}
