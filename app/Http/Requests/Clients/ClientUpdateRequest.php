<?php

namespace App\Http\Requests\Clients;

use Illuminate\Foundation\Http\FormRequest;

class ClientUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clientId = $this->route('client')->id;

        return [
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'],
            'alt_image_ar' => ['nullable', 'string', 'max:255'],
            'alt_image_en' => ['nullable', 'string', 'max:255'],
            'slug_ar' => ['required', 'string', 'max:255', 'unique:clients,slug_ar,' . $clientId],
            'slug_en' => ['required', 'string', 'max:255', 'unique:clients,slug_en,' . $clientId],
            'meta_description_ar' => ['nullable', 'string'],
            'meta_description_en' => ['nullable', 'string'],
        ];
    }
}
