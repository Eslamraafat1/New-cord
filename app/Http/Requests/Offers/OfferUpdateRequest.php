<?php

namespace App\Http\Requests\Offers;

use App\Enums\GeneralEnums;
use Illuminate\Foundation\Http\FormRequest;

class OfferUpdateRequest extends FormRequest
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
            'image' => ['nullable', 'image', 'max:3000'],
            'name_en' => ['required', 'string', 'max:150'],
            'name_ar' => ['required', 'string', 'max:150'],
            'meta_title_en' => ['nullable', 'string', 'max:255'],
            'meta_title_ar' => ['nullable', 'string', 'max:255'],
            // 'slug_en' => ['required', 'string', 'max:255', 'unique:offers,slug_en'],
            // 'slug_ar' => ['required', 'string', 'max:255', 'unique:offers,slug_ar'],
            'meta_description_en' => ['nullable', 'string'],
            'meta_description_ar' => ['nullable', 'string'],
            'alt_image_en' => ['nullable', 'string', 'max:255'],
            'alt_image_ar' => ['nullable', 'string', 'max:255'],
        ];
        
    }
}
