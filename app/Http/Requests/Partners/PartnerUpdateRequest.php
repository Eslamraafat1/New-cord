<?php

namespace App\Http\Requests\Partners;

use App\Enums\GeneralEnums;
use Illuminate\Foundation\Http\FormRequest;

class PartnerUpdateRequest extends FormRequest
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
            'image' => ['nullable', 'image', 'max:3000', 'mimes:jpeg,png,jpg,gif,webp'],
            'name_ar' => ['required', 'max:70'],
            'name_en' => ['required', 'max:70'],
            'content_ar' => ['nullable', 'string'],
            'content_en' => ['nullable', 'string'],
            'position_ar' => ['nullable', 'string', 'max:50'],
            'position_en' => ['nullable', 'string', 'max:50'],
            'linkedin_url' => ['nullable', 'url'],
        ];
    }
}
