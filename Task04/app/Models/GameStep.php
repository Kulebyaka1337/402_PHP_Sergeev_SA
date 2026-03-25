<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'round_number',
        'numbers',
        'user_answer',
        'correct_answer',
        'is_correct',
    ];

    protected $casts = [
        'numbers' => 'array',
        'is_correct' => 'boolean',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}
