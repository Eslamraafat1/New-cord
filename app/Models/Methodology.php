<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Methodology extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_en', 'title_ar', 'description_en', 'description_ar', 'slug_en', 'slug_ar',
        'meta_description_en', 'meta_description_ar', 'alt_text_en', 'alt_text_ar', 'is_published', 'image'
    ];

    /** Unpublished steps stay in the dashboard and leave the site. */
    protected static function booted(): void
    {
        static::addGlobalScope('published', function ($query) {
            if (request()->route() && ! request()->is('admin', 'admin/*')) {
                $query->where('methodologies.is_published', 1);
            }
        });
    }
}
