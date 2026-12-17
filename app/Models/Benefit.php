<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Benefit extends Model
{
    use HasFactory;

    protected $table = 'benefits';
    protected $primaryKey = 'id';

    protected $fillable = [
        'title',
        'description',
    ];

    /*
    |--------------------------------------------------------------------------
    | Media Relation (optional)
    |--------------------------------------------------------------------------
    | لو عايز تضيف صور أو ملفات مرتبطة بالميزة باستخدام جدول Media
    */

    public function media()
    {
        return $this->morphMany(Media::class, 'model');
    }
}