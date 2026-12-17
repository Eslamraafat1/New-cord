<?php

namespace App\Models;

use App\Enums\GeneralEnums;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Image extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $appends = ['image'];

    protected $fillable = ['title', 'gallery_id'];

    /**
     * Return gallery image.
     *
     * @return string $imagePath
     */
    public function getImageAttribute()
    {
        if ($image = $this->getFirstMediaUrl('image')) {
            return $image;
        }

        return Url(GeneralEnums::DEFAULT_IMAGE_PLACEHOLDER);
    }

    
}
