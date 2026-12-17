<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class OfferProduct extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'offer_products';
    protected $primaryKey = 'id';

    protected $fillable = [
        'offer_id',
        'name_en',
        'name_ar',
        'description_en',
        'description_ar',
        'meta_title_en',
        'meta_title_ar',
        'items',
    ];

    protected $casts = [
        'items' => 'array',
    ];

    // ------------------------
    // Appends
    // ------------------------
    protected $appends = ['offer_product_image'];

    // ------------------------
    // Relationships
    // ------------------------
    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    // ------------------------
    // Accessors
    // ------------------------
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

    /**
     * Accessor for first media image
     */
    public function getOfferProductImageAttribute(): string
    {
        // ترجع أول صورة من collection 'offer_product_image'
        return $this->getFirstMediaUrl('offer_product_image') ?: asset('defaults/no-image.png');
    }
}