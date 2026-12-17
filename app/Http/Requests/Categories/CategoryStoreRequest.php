<?php

namespace App\Http\Requests\Categories;

use App\Enums\GeneralEnums;
use Illuminate\Foundation\Http\FormRequest;

class CategoryStoreRequest extends FormRequest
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
            'image' => ['nullable', 'image', 'max:3000', 'mimes:jpeg,png,jpg,gif,svg,webp'],
            'name_en'  => ['nullable', 'max:150'],
            'name_ar'  => ['nullable', 'max:150'],
           'meta_title_en' => ['nullable', 'string', 'max:150'], // Add this line for English meta title
             'meta_title_ar' => ['nullable', 'string', 'max:150'], // Add this line for Arabic meta title
             'meta_desc_ar'=> ['nullable', 'string', 'max:150'], 
            'meta_desc_en' => ['nullable', 'string', 'max:150'], 
            'meta_keyword_ar'=> ['nullable', 'string', 'max:150'], 
            'meta_keyword_en' => ['nullable', 'string', 'max:150'], 
            

        ];
    }
}
