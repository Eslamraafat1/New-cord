<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $table = 'offers';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name_en',
        'name_ar',
        'meta_title_en',
        'meta_title_ar',
        'slug_en',
        'slug_ar',
        'meta_description_en',
        'meta_description_ar',
        'alt_image_en',
        'alt_image_ar',
        'image',
    ];

    protected $appends = [
        'name',
        'slug',
        'meta_title',
        'meta_description',
        'alt_image',
        'image_url', 
    ];

    /*
    |----------------------------------------------------------------------
    | Accessors (Automatic locale switching)
    |----------------------------------------------------------------------
    */
    public function getNameAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->name_ar : $this->name_en;
    }

    public function getMetaTitleAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->meta_title_ar : $this->meta_title_en;
    }

    public function getMetaDescriptionAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->meta_description_ar : $this->meta_description_en;
    }

    public function getAltImageAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->alt_image_ar : $this->alt_image_en;
    }

    public function getSlugAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->slug_ar : $this->slug_en;
    }

    /*
    |----------------------------------------------------------------------
    | Accessor for main image URL
    |----------------------------------------------------------------------
    */
    public function setImageAttribute($value)
    {
        if ($value) {
            $imageName = time() . '.' . $value->getClientOriginalExtension();
            $value->storeAs('public/images', $imageName);
            $this->attributes['image'] = 'images/' . $imageName;
        }
    }

    public function getImageAttribute($value)
    {
        return asset('storage/' . $value);
    }

    /*
    |----------------------------------------------------------------------
    | Media Relation (اختياري)
    |----------------------------------------------------------------------
    */
    public function media()
    {
        return $this->morphMany(Media::class, 'model');
    }
}