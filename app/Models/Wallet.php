<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'bonus_balance',
        'total_deposited',
        'total_withdrawn',
        'total_winnings',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'bonus_balance' => 'decimal:2',
        'total_deposited' => 'decimal:2',
        'total_withdrawn' => 'decimal:2',
        'total_winnings' => 'decimal:2',
    ];

    /**
     * Get the user that owns the wallet.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get total available balance.
     */
    public function getTotalBalanceAttribute()
    {
        return $this->balance + $this->bonus_balance;
    }

    /**
     * Check if wallet has sufficient balance.
     */
    public function hasSufficientBalance($amount)
    {
        return $this->total_balance >= $amount;
    }

    /**
     * Debit wallet balance.
     */
    public function debit($amount, $type = 'balance')
    {
        if ($type === 'bonus' && $this->bonus_balance >= $amount) {
            $this->bonus_balance -= $amount;
        } elseif ($this->balance >= $amount) {
            $this->balance -= $amount;
        } else {
            // Use combination of both balances
            $remaining = $amount;
            if ($this->bonus_balance > 0) {
                $bonusUsed = min($this->bonus_balance, $remaining);
                $this->bonus_balance -= $bonusUsed;
                $remaining -= $bonusUsed;
            }
            if ($remaining > 0 && $this->balance >= $remaining) {
                $this->balance -= $remaining;
            } else {
                throw new \Exception('Insufficient balance');
            }
        }
        $this->save();
    }

    /**
     * Credit wallet balance.
     */
    public function credit($amount, $type = 'balance')
    {
        if ($type === 'bonus') {
            $this->bonus_balance += $amount;
        } else {
            $this->balance += $amount;
        }
        $this->save();
    }
}
