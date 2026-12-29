<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCard extends Model
{
    protected $fillable = [
        'name', 'slug', 'job_title', 'company', 'email', 'photo',
        'address_us', 'address_us_link', 'address_eg', 'address_eg_link', 'phones', 'websites',
    ];

    protected $casts = [
        'phones' => 'array',
        'websites' => 'array',
    ];
}
