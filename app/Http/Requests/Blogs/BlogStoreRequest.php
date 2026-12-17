<?php

namespace App\Http\Requests\Blogs;

use App\Enums\GeneralEnums;
use Illuminate\Foundation\Http\FormRequest;

class BlogStoreRequest extends FormRequest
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
            'blog_image' => ['required', 'image', 'max:3000', 'mimes:jpeg,png,jpg,gif,svg,webp'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'blog_type_id' => ['required', 'exists:categories,id'],
        ];
    }
}
