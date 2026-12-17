<?php

namespace App\Models\Depuzzle;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attempt extends Model
{
    use HasFactory;

    protected $table = 'depuzzle_attempts';

    protected $fillable = [
        'game_session_id',
        'piece_id',
        'outcome',
        'discount_snapshot',
        'bonus_snapshot',
    ];

    public const OUTCOME_PENDING  = 'pending';
    public const OUTCOME_ACCEPTED = 'accepted';
    public const OUTCOME_REJECTED = 'rejected';

    public function gameSession(): BelongsTo
    {
        return $this->belongsTo(GameSession::class);
    }

    public function piece(): BelongsTo
    {
        return $this->belongsTo(Piece::class);
    }
}
