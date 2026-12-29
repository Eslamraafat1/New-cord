<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Repositories\MarketingNews\MarketingNewsRepository;


class MarketingNews extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_en',
        'title_ar',
        'description_en',
        'description_ar',
        'content_en',
        'content_ar',
        'image',
        'category_id',
        'is_published',
        'meta_title_en', // Include this
        'meta_title_ar', // Include this
        'alt_image_en',  // Include this
        'alt_image_ar',  // Include this
        'slug_en',       // Include this
        'slug_ar',       // Include this
        'meta_description_en', // Include this
        'meta_description_ar', // Include this
        'canonical_en',
        'canonical_ar',
        'created_at',
    ];

    public function category()
    {
        return $this->belongsTo(MarketingNewsCategory::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('setting/X8P1Zt3grMSjKtUHkoqmJ7ndsoFmipszipCYg8GO.png');
    }
     public function getRouteKeyName()
    {
        return app()->getLocale() == 'ar' ? 'slug_ar' : 'slug_en';
    }

}
