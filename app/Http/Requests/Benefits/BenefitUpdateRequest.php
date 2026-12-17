<?php

namespace App\Http\Requests\Benefits;

use App\Enums\GeneralEnums;
use Illuminate\Foundation\Http\FormRequest;

class BenefitUpdateRequest extends FormRequest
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
            'title'  => ['required', 'max:150'],
            'description'  => ['required', 'max:1000'],
        ];
    }
}
