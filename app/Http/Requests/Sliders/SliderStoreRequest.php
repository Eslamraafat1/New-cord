<?php

namespace App\Http\Requests\Sliders;

use App\Enums\GeneralEnums;
use Illuminate\Foundation\Http\FormRequest;

class SliderStoreRequest extends FormRequest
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
            'background_image' => ['required', 'image', 'max:3000', 'mimes:' . GeneralEnums::mimesType],
            'title_en' => ['required', 'string', 'max:70'],  // Title in English
            'title_ar' => ['required', 'string', 'max:70'],  // Title in Arabic
            'description_en' => ['required', 'string'],  // Description in English
            'description_ar' => ['required', 'string'],  // Description in Arabic
            'alt_image_en' => ['nullable', 'string', 'max:255'],  // Alt Image in English
            'alt_image_ar' => ['nullable', 'string', 'max:255'],  // Alt Image in Arabic
        ];
        
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'background_image.required' => __('validation.required', ['attribute' => __('system.background_image')]),
            'title_en.required' => __('validation.required', ['attribute' => __('system.title_en')]),
            'title_ar.required' => __('validation.required', ['attribute' => __('system.title_ar')]),
            'description_en.required' => __('validation.required', ['attribute' => __('system.description_en')]),
            'description_ar.required' => __('validation.required', ['attribute' => __('system.description_ar')]),
            // You can add other custom messages as needed
        ];
    }
}
