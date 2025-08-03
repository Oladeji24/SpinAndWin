<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Stake extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'game_id',
        'amount',
        'status',
        'reference',
        'joined_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'joined_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($stake) {
            if (empty($stake->reference)) {
                $stake->reference = 'STAKE_' . strtoupper(Str::random(12));
            }
        });
    }

    /**
     * Get the user that owns the stake.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the game this stake belongs to.
     */
    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Get the winner record if this stake won.
     */
    public function winner()
    {
        return $this->hasOne(Winner::class);
    }

    /**
     * Check if this stake is a winner.
     */
    public function isWinner()
    {
        return $this->winner()->exists();
    }

    /**
     * Scope for active stakes.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for pending stakes.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for completed stakes.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
