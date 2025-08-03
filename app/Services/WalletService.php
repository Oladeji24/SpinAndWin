<?php

namespace App\Services;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class WalletService
{
    /**
     * Deposit funds to user's wallet.
     */
    public function deposit(User $user, float $amount, string $paymentReference = null, array $metadata = [])
    {
        if ($amount <= 0) {
            throw new \Exception('Invalid deposit amount');
        }

        return DB::transaction(function () use ($user, $amount, $paymentReference, $metadata) {
            $wallet = $user->wallet;
            $balanceBefore = $wallet->total_balance;
            
            // Credit wallet
            $wallet->credit($amount);
            $wallet->total_deposited += $amount;
            $wallet->save();
            
            $balanceAfter = $wallet->total_balance;

            // Create transaction record
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'type' => 'deposit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'payment_reference' => $paymentReference,
                'status' => 'completed',
                'description' => "Wallet deposit of ₦" . number_format($amount, 2),
                'metadata' => $metadata,
            ]);

            return $transaction;
        });
    }

    /**
     * Withdraw funds from user's wallet.
     */
    public function withdraw(User $user, float $amount, array $metadata = [])
    {
        if ($amount <= 0) {
            throw new \Exception('Invalid withdrawal amount');
        }

        if (!$user->wallet->hasSufficientBalance($amount)) {
            throw new \Exception('Insufficient balance');
        }

        return DB::transaction(function () use ($user, $amount, $metadata) {
            $wallet = $user->wallet;
            $balanceBefore = $wallet->total_balance;
            
            // Debit wallet
            $wallet->debit($amount);
            $wallet->total_withdrawn += $amount;
            $wallet->save();
            
            $balanceAfter = $wallet->total_balance;

            // Create transaction record
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'type' => 'withdrawal',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'status' => 'pending', // Withdrawals need approval
                'description' => "Wallet withdrawal of ₦" . number_format($amount, 2),
                'metadata' => $metadata,
            ]);

            return $transaction;
        });
    }

    /**
     * Add bonus to user's wallet.
     */
    public function addBonus(User $user, float $amount, string $description = null, array $metadata = [])
    {
        if ($amount <= 0) {
            throw new \Exception('Invalid bonus amount');
        }

        return DB::transaction(function () use ($user, $amount, $description, $metadata) {
            $wallet = $user->wallet;
            $balanceBefore = $wallet->total_balance;
            
            // Credit bonus balance
            $wallet->credit($amount, 'bonus');
            
            $balanceAfter = $wallet->total_balance;

            // Create transaction record
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'type' => 'bonus',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'status' => 'completed',
                'description' => $description ?: "Bonus credit of ₦" . number_format($amount, 2),
                'metadata' => $metadata,
            ]);

            return $transaction;
        });
    }

    /**
     * Process referral bonus.
     */
    public function processReferralBonus(User $referrer, User $referred, float $amount = 50.00)
    {
        return $this->addBonus(
            $referrer,
            $amount,
            "Referral bonus for inviting {$referred->display_name}",
            [
                'type' => 'referral',
                'referred_user_id' => $referred->id,
                'referred_user_name' => $referred->display_name,
            ]
        );
    }

    /**
     * Get user's transaction history.
     */
    public function getTransactionHistory(User $user, int $limit = 50, string $type = null)
    {
        $query = $user->transactions()
            ->orderBy('created_at', 'desc')
            ->limit($limit);

        if ($type) {
            $query->where('type', $type);
        }

        return $query->get();
    }

    /**
     * Get wallet summary for user.
     */
    public function getWalletSummary(User $user)
    {
        $wallet = $user->wallet;
        
        return [
            'balance' => $wallet->balance,
            'bonus_balance' => $wallet->bonus_balance,
            'total_balance' => $wallet->total_balance,
            'total_deposited' => $wallet->total_deposited,
            'total_withdrawn' => $wallet->total_withdrawn,
            'total_winnings' => $wallet->total_winnings,
            'recent_transactions' => $this->getTransactionHistory($user, 10),
            'pending_withdrawals' => $user->transactions()
                ->withdrawals()
                ->pending()
                ->sum('amount'),
        ];
    }

    /**
     * Approve withdrawal.
     */
    public function approveWithdrawal(Transaction $transaction)
    {
        if ($transaction->type !== 'withdrawal' || $transaction->status !== 'pending') {
            throw new \Exception('Invalid withdrawal transaction');
        }

        return DB::transaction(function () use ($transaction) {
            $transaction->update([
                'status' => 'completed',
                'metadata' => array_merge($transaction->metadata ?? [], [
                    'approved_at' => now()->toISOString(),
                    'approved_by' => auth()->id(),
                ]),
            ]);

            return $transaction;
        });
    }

    /**
     * Reject withdrawal.
     */
    public function rejectWithdrawal(Transaction $transaction, string $reason = null)
    {
        if ($transaction->type !== 'withdrawal' || $transaction->status !== 'pending') {
            throw new \Exception('Invalid withdrawal transaction');
        }

        return DB::transaction(function () use ($transaction, $reason) {
            $user = $transaction->user;
            $wallet = $user->wallet;
            
            // Refund the amount back to wallet
            $balanceBefore = $wallet->total_balance;
            $wallet->credit($transaction->amount);
            $wallet->total_withdrawn -= $transaction->amount;
            $wallet->save();
            $balanceAfter = $wallet->total_balance;

            // Update withdrawal transaction
            $transaction->update([
                'status' => 'cancelled',
                'metadata' => array_merge($transaction->metadata ?? [], [
                    'rejected_at' => now()->toISOString(),
                    'rejected_by' => auth()->id(),
                    'rejection_reason' => $reason,
                ]),
            ]);

            // Create refund transaction
            Transaction::create([
                'user_id' => $user->id,
                'type' => 'refund',
                'amount' => $transaction->amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'status' => 'completed',
                'description' => "Refund for rejected withdrawal",
                'metadata' => [
                    'original_transaction_id' => $transaction->id,
                    'reason' => $reason,
                ],
            ]);

            return $transaction;
        });
    }
}