<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_name',
        'total_rounds',
        'current_round',
        'correct_answers',
        'is_finished',
        'current_question',
    ];

    protected $casts = [
        'is_finished' => 'boolean',
        'current_question' => 'array',
    ];

    public function steps(): HasMany
    {
        return $this->hasMany(GameStep::class)->orderBy('round_number');
    }
}
