<?php

namespace App\Http\Requests\News;

use Illuminate\Foundation\Http\FormRequest;

class NewsStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'content_en' => $this->input('content_en') ?? '',
            'content_ar' => $this->input('content_ar') ?? '',
        ]);
    }

    public function rules()
    {
        return [
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'description_en' => 'required|string|max:255',
            'description_ar' => 'required|string|max:255',
            'content_en' => 'nullable|string',
            'content_ar' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'category_id' => 'required|exists:news_categories,id',
            'status' => 'nullable|boolean',
            'meta_title_en' => 'nullable|string|max:150',
            'meta_title_ar' => 'nullable|string|max:150',
            'alt_image_en' => 'nullable|string|max:255',
            'alt_image_ar' => 'nullable|string|max:255',
            'slug_en' => 'nullable|string|max:255|unique:news,slug_en',
            'slug_ar' => 'nullable|string|max:255|unique:news,slug_ar',
            'meta_description_en' => 'nullable|string|max:255',
            'meta_description_ar' => 'nullable|string|max:255',
            'created_at' => 'nullable|date',
            'canonical_en' => 'nullable|url|max:255',
            'canonical_ar' => 'nullable|url|max:255',
        ];
    }
}
