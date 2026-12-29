<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Article extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $appends = ['article_image'];

    protected $fillable = [
        'title_en',
        'title_ar',
        'meta_title_en',
        'meta_title_ar',
        'description_en',
        'description_ar',
        'content_en',
        'content_ar',
        'alt_image_en',
        'alt_image_ar',
        'slug_en',
        'slug_ar',
        'meta_description_en',
        'meta_description_ar',
        'keyword_en',
        'keyword_ar',
        'category_id',
        'is_published',
    ];
    

    /**
     * Return article image.
     *
     * @return string $imagePath
     */
    public function getArticleImageAttribute()
    {
        return $this->getFirstMediaUrl('article_image') ?: url('path/to/default-image.jpg');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getStatusAttribute()
    {
        return $this->is_published ? 'Published' : 'Not Published';
    }
}
