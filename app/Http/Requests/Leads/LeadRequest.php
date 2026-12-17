<?php

namespace App\Http\Requests\Leads;

use Illuminate\Foundation\Http\FormRequest;

class LeadRequest extends FormRequest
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
            'email' => ['nullable', 'email', 'max:150'],
            'product' => ['nullable', 'max:255'],
            'address' => ['nullable', 'max:400'],
            'message' => ['nullable'],
        ];
    }
}
