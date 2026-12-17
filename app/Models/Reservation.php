<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $table = 'reservations';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'travel_date',
        'return_date',
        'people',
        'message',
        'hotel_name',
        'show',
    ];

    protected $casts = [
        'show' => 'integer',
        'travel_date' => 'date',
        'return_date' => 'date',
        'people' => 'integer',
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

    public function getTravelDateFormattedAttribute()
    {
        return $this->travel_date ? $this->travel_date->format('Y-m-d') : null;
    }

    public function getReturnDateFormattedAttribute()
    {
        return $this->return_date ? $this->return_date->format('Y-m-d') : null;
    }
}