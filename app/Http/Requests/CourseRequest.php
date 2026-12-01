<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    public function rules(): array
    {
        $uniqueCode = Rule::unique('courses', 'code');

        // Keep the existing code valid when editing the same course.
        if ($course = $this->route('course')) {
            $uniqueCode->ignore($course);
        }

        return [
            'code' => ['bail', 'required', 'string', 'regex:/\A[A-Z]{3}[0-9]{3}\z/', $uniqueCode],
            'name' => ['required', 'string', 'max:64'],
            'credits' => ['required', 'integer', 'between:1,4'],
            'prerequisites' => ['nullable', 'string', 'max:6'],
            'description' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.regex' => 'Use three uppercase letters followed by three digits.',
            'code.unique' => 'That course code is already in use.',
            'credits.between' => 'Select a credit value from 1 to 4.',
        ];
    }
}
