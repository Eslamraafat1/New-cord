<?php

namespace App\Http\Requests\Offers;

use App\Enums\GeneralEnums;
use Illuminate\Foundation\Http\FormRequest;

class OfferProductUpdateRequest extends FormRequest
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
        'image' => ['nullable', 'image', 'max:3000'], // Allows image upload, max size 3000 KB
        'name_en' => ['nullable', 'max:150'],         // English name, optional, max length 150
        'name_ar' => ['nullable', 'max:150'],         // Arabic name, optional, max length 150
        'description_en' => ['nullable', 'string'],   // English description, optional, must be a string
        'description_ar' => ['nullable', 'string'],   // Arabic description, optional, must be a string
        'meta_title_en' => ['nullable', 'string', 'max:150'], // English meta title, optional, max length 150
        'meta_title_ar' => ['nullable', 'string', 'max:150'], // Arabic meta title, optional, max length 150
        'item_title.*' => ['nullable', 'string', 'max:255'], // Array of item titles, each must be a string, max length 255
        'item_content.*' => ['nullable', 'string'],   // Array of item contents, each must be a string
    ];
    }
}
