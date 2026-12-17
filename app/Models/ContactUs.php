<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContactUs extends Model
{
    use HasFactory;

    protected $table = 'contact_us';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'subject',
        'position',
        'message',
        'resume',
        'show',
    ];

    protected $casts = [
        'show' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */

    public function isNew()
    {
        return $this->show == 1;
    }

    public function isShowed()
    {
        return $this->show == 2;
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeNew($query)
    {
        return $query->where('show', 1);
    }

    public function scopeShowed($query)
    {
        return $query->where('show', 2);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getResumeUrlAttribute()
    {
        return $this->resume ? asset('storage/' . $this->resume) : null;
    }
}
