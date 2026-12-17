<?php

namespace App\Http\Requests\ContactUs;

use Illuminate\Foundation\Http\FormRequest;

class ContactUsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['nullable', 'max:50'],
            'phone' => ['nullable', 'max:25'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'max:255'],
            'position' => ['nullable', 'max:255'],
            'message' => ['nullable'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5000'], // Validate file upload

        ];
    }
}
