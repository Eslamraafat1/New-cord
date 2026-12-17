<?php

namespace App\Http\Requests\MarketingNews;

use Illuminate\Foundation\Http\FormRequest;

class MarketingNewsUpdateRequest extends FormRequest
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
        'category_id' => 'nullable|exists:marketing_news_categories,id',
        'image' => 'nullable|image|max:2048',
        'status' => 'nullable|boolean',
        'meta_title_en' => 'nullable|string|max:150',
        'meta_title_ar' => 'nullable|string|max:150',
        'slug_en' => 'nullable|string|max:255',  // Removed 'unique' rule
        'slug_ar' => 'nullable|string|max:255',  // Removed 'unique' rule
        'meta_description_en' => 'nullable|string|max:255',
        'meta_description_ar' => 'nullable|string|max:255',
        'alt_image_en' => 'nullable|string|max:255',
        'alt_image_ar' => 'nullable|string|max:255',
        'created_at' => 'nullable|date', // Use 'date' instead of strict format validation
        'canonical_en' => 'nullable|url|max:768',
 'canonical_ar' => 'nullable|url|max:768',

    ];
}


}
