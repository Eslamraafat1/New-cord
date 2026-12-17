<?php

namespace App\Models;

use App\Enums\GeneralEnums;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Partner extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $appends = ['partner_image'];

    protected $fillable = [
        'name_ar',
        'name_en',
        'content_ar',
        'content_en',
        'position_ar',
        'position_en',
        'linkedin_url',
        'slug_en',
        'slug_ar',
        'meta_description_en',
        'meta_description_ar',
        'alt_text_en',
        'alt_text_ar',
    ];

    public function getPartnerImageAttribute()
{
    if ($image = $this->getFirstMediaUrl('partner_image')) {
        return $image;
    }

    return url(GeneralEnums::DEFAULT_IMAGE_PLACEHOLDER); // Ensure this placeholder URL is correct.
}

}
