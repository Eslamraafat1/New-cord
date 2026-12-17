<?php

namespace App\Models\Depuzzle;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    use HasFactory;

    protected $table = 'depuzzle_campaigns';

    protected $fillable = [
        'name',
        'name_en',
        'name_ar',
        'slug',
        'max_attempts',
        'is_active',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'max_attempts' => 'integer',
        'starts_at'    => 'datetime',
        'ends_at'      => 'datetime',
    ];

    public function getLocalizedNameAttribute(): string
    {
        $locale = app()->getLocale();
        if ($locale === 'ar' && $this->name_ar) return $this->name_ar;
        return $this->name_en ?: $this->name;
    }

    public function pieces(): HasMany
    {
        return $this->hasMany(Piece::class);
    }

    public function logoPieces(): HasMany
    {
        return $this->hasMany(LogoPiece::class)->orderBy('position');
    }

    public function missingLogoPiece(): ?LogoPiece
    {
        return $this->logoPieces()->where('is_missing', true)->first();
    }

    public function activePieces(): HasMany
    {
        return $this->hasMany(Piece::class)->where('is_active', true)->orderBy('sort_order');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(GameSession::class);
    }

    public function isRunning(): bool
    {
        if (! $this->is_active) {
            return false;
        }
        $now = now();
        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }
        if ($this->ends_at && $now->gt($this->ends_at)) {
            return false;
        }
        return true;
    }

    public static function currentlyActive(): ?self
    {
        return static::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->orderByDesc('id')
            ->first();
    }
}
