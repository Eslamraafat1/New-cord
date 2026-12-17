<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
    'name_ar',
    'name_en',
    'image',
    'alt_image_ar',
    'alt_image_en',
    'slug_ar',
    'slug_en',
    'meta_description_ar',
    'meta_description_en',
];

    protected $appends = ['client_image_url'];

    public function getClientImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image); // Full URL to the stored image
        }

        return asset('images/default-placeholder.png'); // Placeholder if no image is found
    }
}
