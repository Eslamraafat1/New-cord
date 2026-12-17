<?php

namespace App\Http\Requests\Certifications;

use App\Enums\GeneralEnums;
use Illuminate\Foundation\Http\FormRequest;

class CertificationUpdateRequest extends FormRequest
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
            'image' => ['nullable', 'image', 'max:3000', 'mimes:' . GeneralEnums::mimesType],
            'file' => ['nullable', 'max:3000', 'mimes:pdf'],
            'name'  => ['required', 'max:150'],
        ];
    }
}
