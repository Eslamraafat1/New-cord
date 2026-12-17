<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageCategory extends Model
{
    use HasFactory;

    protected $table = 'package_categories';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name_en',
        'name_ar',
        'image',
        'description_en',
        'description_ar',
    ];

    /*
    |--------------------------------------------------------------------------
    | Accessors (Automatic locale switching)
    |--------------------------------------------------------------------------
    */

    public function getNameAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->name_ar : $this->name_en;
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->description_ar : $this->description_en;
    }

    /*
    |--------------------------------------------------------------------------
    | Media Relation
    |--------------------------------------------------------------------------
    | لو عايز تضيف صور إضافية مرتبطة بالتصنيف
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

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    | لو عندك جدول باقات مرتبط بكل تصنيف
    */

    public function packages()
    {
        return $this->hasMany(Package::class, 'category_id');
    }
}