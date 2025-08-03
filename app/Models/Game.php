<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'stake_amount',
        'max_players',
        'current_players',
        'status',
        'game_reference',
        'total_pool',
        'house_cut',
        'spin_result',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'stake_amount' => 'decimal:2',
        'total_pool' => 'decimal:2',
        'house_cut' => 'decimal:2',
        'spin_result' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($game) {
            if (empty($game->game_reference)) {
                $game->game_reference = 'GAME_' . strtoupper(Str::random(10));
            }
        });
    }

    /**
     * Get the stakes for this game.
     */
    public function stakes()
    {
        return $this->hasMany(Stake::class);
    }

    /**
     * Get the winners for this game.
     */
    public function winners()
    {
        return $this->hasMany(Winner::class);
    }

    /**
     * Check if game is full.
     */
    public function isFull()
    {
        return $this->current_players >= $this->max_players;
    }

    /**
     * Check if game can start.
     */
    public function canStart()
    {
        return $this->isFull() && $this->status === 'waiting';
    }

    /**
     * Get available slots.
     */
    public function getAvailableSlotsAttribute()
    {
        return $this->max_players - $this->current_players;
    }

    /**
     * Get progress percentage.
     */
    public function getProgressPercentageAttribute()
    {
        return ($this->current_players / $this->max_players) * 100;
    }

    /**
     * Calculate winnings distribution.
     */
    public function calculateWinnings()
    {
        $totalPool = $this->stake_amount * $this->max_players;
        
        return [
            'total_pool' => $totalPool,
            'first_prize' => $totalPool * 0.45,  // 45%
            'second_prize' => $totalPool * 0.25, // 25%
            'third_prize' => $totalPool * 0.15,  // 15%
            'house_cut' => $totalPool * 0.15,    // 15%
        ];
    }

    /**
     * Scope for active games.
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['waiting', 'full']);
    }

    /**
     * Scope for games by stake amount.
     */
    public function scopeByStakeAmount($query, $amount)
    {
        return $query->where('stake_amount', $amount);
    }
}
