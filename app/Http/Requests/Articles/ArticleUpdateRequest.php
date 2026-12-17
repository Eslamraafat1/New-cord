<?php

namespace App\Http\Requests\Articles;

use App\Enums\GeneralEnums;
use Illuminate\Foundation\Http\FormRequest;

class ArticleUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $articleId = $this->route('article')->id;

        return [
            'article_image' => ['image', 'max:3000', 'mimes:jpeg,png,jpg,gif,svg,webp'],
            'title_en' => ['required', 'string', 'max:255'],
            'title_ar' => ['required', 'string', 'max:255'],
            'description_en' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string', 'max:255'],
            'content_en' => ['nullable', 'string'],
            'content_ar' => ['nullable', 'string'],
            'meta_title_en' => ['nullable', 'string', 'max:150'],
            'meta_title_ar' => ['nullable', 'string', 'max:150'],
            'alt_image_en' => ['nullable', 'string', 'max:255'],
            'alt_image_ar' => ['nullable', 'string', 'max:255'],
            'slug_en' => ['nullable', 'string', 'max:255', 'unique:articles,slug_en,' . $articleId],
            'slug_ar' => ['nullable', 'string', 'max:255', 'unique:articles,slug_ar,' . $articleId],
            'meta_description_en' => ['nullable', 'string', 'max:255'],
            'meta_description_ar' => ['nullable', 'string', 'max:255'],
            'keyword_en' => ['nullable', 'string', 'max:255'],
            'keyword_ar' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
        ];
    }
}
