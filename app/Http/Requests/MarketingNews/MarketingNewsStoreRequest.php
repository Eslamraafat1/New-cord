<?php

namespace App\Http\Requests\MarketingNews;

use Illuminate\Foundation\Http\FormRequest;

class MarketingNewsStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title_en' => 'nullable|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'description_en' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string|max:255',
            'content_en' => 'nullable|string',
            'content_ar' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'category_id' => 'required|exists:marketing_news_categories,id',
            'status' => 'nullable|boolean',
            'meta_title_en' => 'nullable|string|max:150', // Add this rule
            'meta_title_ar' => 'nullable|string|max:150', // Add this rule
            'slug_en' => 'nullable|string|max:255|unique:marketing_news,slug_en', // Add this rule
            'slug_ar' => 'nullable|string|max:255|unique:marketing_news,slug_ar', // Add this rule
            'meta_description_en' => 'nullable|string|max:255|unique:marketing_news,slug_en', // Add this rule
            'meta_description_ar' => 'nullable|string|max:255|unique:marketing_news,slug_ar', // Add this rule
            'alt_image_en' => 'nullable|string|max:255|unique:marketing_news,slug_en', // Add this rule
            'alt_image_ar' => 'nullable|string|max:255|unique:marketing_news,slug_ar', // Add this rule
            'created_at' => 'nullable|date', // Use 'date' instead of strict format validation
            'canonical_en' => 'nullable|url|max:768',
            'canonical_ar' => 'nullable|url|max:768',

            
        ];
    }
}
