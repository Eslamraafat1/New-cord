<?php

namespace App\Http\Requests\Galleries;

use App\Enums\GeneralEnums;
use Illuminate\Foundation\Http\FormRequest;

class GalleryStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => ['required', 'max:70'],
            'video' => ['required', 'mimetypes:video/mp4,video/mpeg,video/quicktime', 'max:50000'], // Update to support video
        ];
    }
}
