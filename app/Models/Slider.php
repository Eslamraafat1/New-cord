<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Slider extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $appends = ['slider_background_image'];

    protected $fillable = ['title_en', 'title_ar', 'description_en', 'description_ar', 'link', 'type', 'alt_image_en', 'alt_image_ar'];

    public function getSliderBackgroundImageAttribute()
    {
        if ($image = $this->getFirstMediaUrl('slider_background_image')) {
            return $image;
        }

        return Url(GeneralEnums::DEFAULT_IMAGE_PLACEHOLDER);
    }
}
