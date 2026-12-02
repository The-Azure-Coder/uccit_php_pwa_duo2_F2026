<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:64'],
            'email' => ['required', 'string', 'email', 'max:254'],
            'subject' => ['required', 'string', 'max:64'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }
}
