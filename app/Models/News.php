<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';
    protected $primaryKey = 'id';

    protected $fillable = [
        'title_en',
        'title_ar',
        'description_en',
        'description_ar',
        'content_en',
        'content_ar',
        'image',
        'meta_title_en',
        'meta_title_ar',
        'alt_image_en',
        'alt_image_ar',
        'slug_en',
        'slug_ar',
        'meta_description_en',
        'meta_description_ar',
        'category_id',
        'is_published',
        'canonical_en',
        'canonical_ar',
        'created_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'category_id' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Accessors (Automatic locale switching)
    |--------------------------------------------------------------------------
    */

    public function getTitleAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->title_ar : $this->title_en;
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->description_ar : $this->description_en;
    }

    public function getContentAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->content_ar : $this->content_en;
    }

    public function getMetaTitleAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->meta_title_ar : $this->meta_title_en;
    }

    public function getAltImageAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->alt_image_ar : $this->alt_image_en;
    }

    public function getSlugAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->slug_ar : $this->slug_en;
    }

    public function getMetaDescriptionAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->meta_description_ar : $this->meta_description_en;
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function category()
    {
        return $this->belongsTo(NewsCategory::class, 'category_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeDrafts($query)
    {
        return $query->where('is_published', false);
    }

    /*
    |--------------------------------------------------------------------------
    | Media Relation
    |--------------------------------------------------------------------------
    | لو عايز تضيف صور إضافية مرتبطة بالخبر
    */

    public function media()
    {
        return $this->morphMany(Media::class, 'model');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessor for main image URL
    |--------------------------------------------------------------------------
    */

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}