<?php

namespace App\Http\Requests\Articles;

use App\Enums\GeneralEnums;
use Illuminate\Foundation\Http\FormRequest;

class ArticleStoreRequest extends FormRequest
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
            'article_image' => ['required', 'image', 'max:3000', 'mimes:jpeg,png,jpg,gif,svg,webp'],
            'title_en' => ['required', 'string', 'max:255'],
            'title_ar' => ['required', 'string', 'max:255'],
            'meta_title_en' => ['nullable', 'string', 'max:150'],
            'meta_title_ar' => ['nullable', 'string', 'max:150'],
            'alt_image_en' => ['nullable', 'string', 'max:255'],
            'alt_image_ar' => ['nullable', 'string', 'max:255'],
            'slug_en' => ['required', 'string', 'max:255', 'unique:articles,slug_en'],
            'slug_ar' => ['required', 'string', 'max:255', 'unique:articles,slug_ar'],
            'meta_description_en' => ['nullable', 'string', 'max:255'],
            'meta_description_ar' => ['nullable', 'string', 'max:255'],
            'keyword_en' => ['nullable', 'string', 'max:255'],
            'keyword_ar' => ['nullable', 'string', 'max:255'],
            'description_en' => ['required', 'string', 'max:255'],
            'description_ar' => ['required', 'string', 'max:255'],
            'content_en' => ['required', 'string'],
            'content_ar' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
        ];
        
    }
}
