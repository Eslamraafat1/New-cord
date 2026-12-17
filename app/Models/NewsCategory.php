<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsCategory extends Model
{
    use HasFactory;

    protected $table = 'news_categories';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name_en',
        'name_ar',
        'description_en',
        'description_ar',
        'meta_title_en',
        'meta_title_ar',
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

    public function getMetaTitleAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->meta_title_ar : $this->meta_title_en;
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    | لو عندك جدول أخبار مرتبط بكل تصنيف، ممكن تضيف علاقة hasMany
    */

    public function news()
    {
        return $this->hasMany(News::class, 'category_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Media Relation (optional)
    |--------------------------------------------------------------------------
    | لو عايز تضيف صورة أو أي ملفات مرتبطة بالتصنيف
    */

    public function media()
    {
        return $this->morphMany(Media::class, 'model');
    }
}