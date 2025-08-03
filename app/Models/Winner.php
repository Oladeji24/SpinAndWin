<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Winner extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'game_id',
        'stake_id',
        'position',
        'amount_won',
        'stake_amount',
        'winner_reference',
        'is_paid',
        'paid_at',
    ];

    protected $casts = [
        'amount_won' => 'decimal:2',
        'stake_amount' => 'decimal:2',
        'is_paid' => 'boolean',
        'paid_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($winner) {
            if (empty($winner->winner_reference)) {
                $winner->winner_reference = 'WIN_' . strtoupper(Str::random(12));
            }
        });
    }

    /**
     * Get the user that won.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the game this winner belongs to.
     */
    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Get the stake that won.
     */
    public function stake()
    {
        return $this->belongsTo(Stake::class);
    }

    /**
     * Get position text.
     */
    public function getPositionTextAttribute()
    {
        $positions = [
            1 => '1st',
            2 => '2nd',
            3 => '3rd',
        ];

        return $positions[$this->position] ?? $this->position . 'th';
    }

    /**
     * Scope for paid winners.
     */
    public function scopePaid($query)
    {
        return $query->where('is_paid', true);
    }

    /**
     * Scope for unpaid winners.
     */
    public function scopeUnpaid($query)
    {
        return $query->where('is_paid', false);
    }

    /**
     * Scope for recent winners.
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}
