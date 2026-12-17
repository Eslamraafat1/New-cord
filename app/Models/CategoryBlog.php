<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryBlog extends Model
{
    use HasFactory;

    protected $table = 'categoryblogs';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'image',
    ];

    /*
    |--------------------------------------------------------------------------
    | Media Relation (optional)
    |--------------------------------------------------------------------------
    | لو عايز تضيف صور إضافية مرتبطة بكل تصنيف بلوج
    */

    public function media()
    {
        return $this->morphMany(Media::class, 'model');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}