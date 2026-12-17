<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'galleries';
    protected $primaryKey = 'id';

    protected $fillable = [
        'title',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    |
    | لو عايز تضيف صور مرتبطة بالمعرض، ممكن تستخدم polymorphic relation
    | مع جدول Media اللي عملناه قبل كده.
    |
    */

    public function media()
    {
        return $this->morphMany(Media::class, 'model');
    }
}