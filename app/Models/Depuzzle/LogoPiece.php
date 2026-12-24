<?php

namespace App\Models\Depuzzle;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class LogoPiece extends Model
{
    use HasFactory;

    protected $table = 'depuzzle_logo_pieces';

    protected $fillable = [
        'campaign_id',
        'position',
        'asset_path',
        'is_missing',
    ];

    protected $casts = [
        'position'   => 'integer',
        'is_missing' => 'boolean',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function getAssetUrlAttribute(): ?string
    {
        if (! $this->asset_path) return null;

        // Older campaign rows were saved with an absolute localhost:8000 URL.
        // Reuse the current app host so the game images work on any deployment.
        if (preg_match('#^https?://(?:localhost|127\.0\.0\.1)(?::\d+)?(/.*)$#i', $this->asset_path, $matches)) {
            return url($matches[1]);
        }

        if (str_starts_with($this->asset_path, 'http')) return $this->asset_path;

        return Storage::disk('public')->url($this->asset_path);
    }
}
