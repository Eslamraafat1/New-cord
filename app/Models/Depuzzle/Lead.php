<?php

namespace App\Models\Depuzzle;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    use HasFactory;

    protected $table = 'depuzzle_leads';

    protected $fillable = [
        'game_session_id',
        'full_name',
        'phone_number',
        'email',
        'reward_piece_id',
    ];

    public function gameSession(): BelongsTo
    {
        return $this->belongsTo(GameSession::class);
    }

    public function rewardPiece(): BelongsTo
    {
        return $this->belongsTo(Piece::class, 'reward_piece_id');
    }
}
