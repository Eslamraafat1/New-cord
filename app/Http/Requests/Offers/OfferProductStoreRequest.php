<?php

namespace App\Http\Requests\Offers;

use App\Enums\GeneralEnums;
use Illuminate\Foundation\Http\FormRequest;

class OfferProductStoreRequest extends FormRequest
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
        'image' => ['required', 'image', 'max:3000'],
        'name_en' => ['required', 'max:150'],
        'name_ar' => ['required', 'max:150'],
        'description_en' => ['required', 'string'],
        'description_ar' => ['required', 'string'],
        'meta_title_en' => ['nullable', 'string', 'max:150'],
        'meta_title_ar' => ['nullable', 'string', 'max:150'],
        'item_title_en.*' => ['nullable', 'string', 'max:255'],
        'item_title_ar.*' => ['nullable', 'string', 'max:255'],
        'item_content_en.*' => ['nullable', 'string'],
        'item_content_ar.*' => ['nullable', 'string'],
    ];
    }
}
