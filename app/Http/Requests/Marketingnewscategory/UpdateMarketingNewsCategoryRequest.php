<?php

namespace App\Http\Requests\Marketingnewscategory;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMarketingNewsCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name_en' => 'required|string|max:255|unique:marketing_news_categories,name_en,' . $this->route('marketing_news_category')->id,
            'name_ar' => 'required|string|max:255|unique:marketing_news_categories,name_ar,' . $this->route('marketing_news_category')->id,
            'meta_title_en' => 'nullable|string|max:150', // Add this rule
            'meta_title_ar' => 'nullable|string|max:150', // Add this rule
        ];
    }
}
