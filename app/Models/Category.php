<?php

namespace App\Models;

use App\Enums\GeneralEnums;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Category extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $appends = ['category_image'];

    protected $fillable = ['name_en', 'name_ar' , 'meta_title_en', 'meta_title_ar'];

    /**
     * Return category image.
     *
     * @return string $imagePath
     */
    public function getCategoryImageAttribute()
    {
        if ($image = $this->getFirstMediaUrl('category_image')) {
            return $image;
        }

        return Url(GeneralEnums::DEFAULT_IMAGE_PLACEHOLDER);
    }
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
