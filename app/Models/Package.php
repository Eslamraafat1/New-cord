<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $table = 'packages';
    protected $primaryKey = 'id';

    protected $fillable = [
        'category_id',
        'number',
        'title_en',
        'title_ar',
        'header_content_en',
        'header_content_ar',
        'features_en',
        'features_ar',
        'source',
        'is_published',
        'is_featured',
    ];

    protected $casts = [
        'features_en' => 'array',
        'features_ar' => 'array',
        'category_id' => 'integer',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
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

    public function getHeaderContentAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->header_content_ar : $this->header_content_en;
    }

    public function getFeaturesAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->features_ar : $this->features_en;
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function category()
    {
        return $this->belongsTo(PackageCategory::class, 'category_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Media Relation (optional)
    |--------------------------------------------------------------------------
    | لو عايز تضيف صور مرتبطة بالباقة
    */

    public function media()
    {
        return $this->morphMany(Media::class, 'model');
    }
}