<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketingNewsCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_en',
     'name_ar',
    'meta_title_en', // Include this
    'meta_title_ar', // Include this
    ];
    
    public function marketingNews()
    {
        return $this->hasMany(MarketingNews::class);
    }
}
