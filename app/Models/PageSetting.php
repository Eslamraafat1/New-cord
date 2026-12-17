<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageSetting extends Model
{
    use HasFactory;

    protected $table = 'page_settings';
    protected $primaryKey = 'id';

    protected $fillable = [
        'page_name',
        'canonical_url_en',
        'canonical_url_ar',
    ];

    /*
    |--------------------------------------------------------------------------
    | Accessors (Automatic locale switching)
    |--------------------------------------------------------------------------
    */

    public function getCanonicalUrlAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->canonical_url_ar : $this->canonical_url_en;
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeForPage($query, $pageName)
    {
        return $query->where('page_name', $pageName);
    }
}