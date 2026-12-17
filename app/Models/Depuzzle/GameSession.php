<?php

namespace App\Models\Depuzzle;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GameSession extends Model
{
    use HasFactory;

    protected $table = 'depuzzle_game_sessions';

    protected $fillable = [
        'session_uuid',
        'campaign_id',
        'attempts_used',
        'status',
        'accepted_piece_id',
        'ip_hash',
        'user_agent_hash',
    ];

    protected $casts = [
        'attempts_used' => 'integer',
    ];

    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_ACCEPTED    = 'reward_accepted';
    public const STATUS_EXHAUSTED   = 'exhausted';

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }

    public function latestPendingAttempt()
    {
        return $this->attempts()->where('outcome', Attempt::OUTCOME_PENDING)->latest('id')->first();
    }

    public function acceptedPiece(): BelongsTo
    {
        return $this->belongsTo(Piece::class, 'accepted_piece_id');
    }

    public function lead(): HasOne
    {
        return $this->hasOne(Lead::class);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }

    public function attemptsRemaining(): int
    {
        return max(0, $this->campaign->max_attempts - $this->attempts_used);
    }
}
