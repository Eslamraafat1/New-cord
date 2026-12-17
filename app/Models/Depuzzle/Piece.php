<?php

namespace App\Models\Depuzzle;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Piece extends Model
{
    use HasFactory;

    protected $table = 'depuzzle_pieces';

    protected $fillable = [
        'campaign_id',
        'label',
        'discount_percentage',
        'bonus_type',
        'bonus_payload',
        'bonus_description_en',
        'bonus_description_ar',
        'asset_path',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'bonus_payload'       => 'array',
        'is_active'           => 'boolean',
        'discount_percentage' => 'integer',
        'sort_order'          => 'integer',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function toRewardArray(): array
    {
        return [
            'piece_id'            => $this->id,
            'label'               => $this->label,
            'discount_percentage' => $this->discount_percentage,
            'bonus_type'          => $this->bonus_type,
            'bonus_payload'       => $this->bonus_payload,
            'bonus_description'   => [
                'en' => $this->bonus_description_en,
                'ar' => $this->bonus_description_ar,
            ],
        ];
    }
}
