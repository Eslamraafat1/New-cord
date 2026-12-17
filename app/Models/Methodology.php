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
}
