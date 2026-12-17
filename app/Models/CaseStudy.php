<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseStudy extends Model
{
    use HasFactory;
    protected $table = 'case_study';
    protected $fillable = [
        'title_ar',
        'title_en',
        'slug_en',
        'slug_ar',
        'header_image',
        'content_ar',
        'content_en',
        'description_en',
        'description_ar',
        'youtube_link',
        'tiktok_link',
        'publish_date',
        'is_published',
        'meta_title_en',
        'meta_title_ar',
        'meta_description_en',
        'meta_description_ar',
        'client_name_en',
        'client_name_ar',
        'services_provided',
        'project_url',
        'display_order',
        'start_date',
        'end_date',
        'is_ongoing',
    ];
       protected $dates = [
        'publish_date',
    ];

    public function images()
    {
        return $this->hasMany(CaseStudyImage::class);
    }
}
