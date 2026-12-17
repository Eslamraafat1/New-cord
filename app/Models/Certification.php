<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasFactory;

    protected $table = 'certifications';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
    ];

    /*
    |--------------------------------------------------------------------------
    | Media Relation (optional)
    |--------------------------------------------------------------------------
    | لو عايز تضيف صور أو ملفات مرتبطة بالشهادة باستخدام جدول Media
    */

    public function media()
    {
        return $this->morphMany(Media::class, 'model');
    }
}