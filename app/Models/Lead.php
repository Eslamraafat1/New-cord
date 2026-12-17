<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $table = 'leads';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'phone',
        'product',
        'email',
        'address',
        'message',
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
}