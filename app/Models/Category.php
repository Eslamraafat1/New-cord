<?php

namespace App\Models;

use App\Enums\GeneralEnums;
use App\Support\FreeSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Category extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $appends = ['category_image'];

    protected $fillable = ['name_en', 'name_ar' , 'meta_title_en', 'meta_title_ar',
        'meta_desc_en', 'meta_desc_ar', 'meta_keyword_en', 'meta_keyword_ar'];

    /** A new category gets its page address from its name; the form does not ask for one. */
    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            foreach (['en', 'ar'] as $lang) {
                $category->{"slug_$lang"} ??= FreeSlug::make('categories', "slug_$lang", $category->{"name_$lang"});
            }
        });
    }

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
