<?php

namespace App\Services;

use App\Models\Game;
use App\Models\Stake;
use App\Models\Winner;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GameService
{
    /**
     * Available stake amounts.
     */
    public const STAKE_AMOUNTS = [100, 200, 300, 400, 500];

    /**
     * Create or join a game for the specified stake amount.
     */
    public function joinGame(User $user, float $stakeAmount)
    {
        if (!in_array($stakeAmount, self::STAKE_AMOUNTS)) {
            throw new \Exception('Invalid stake amount');
        }

        if (!$user->wallet->hasSufficientBalance($stakeAmount)) {
            throw new \Exception('Insufficient balance');
        }

        return DB::transaction(function () use ($user, $stakeAmount) {
            // Find or create a game for this stake amount
            $game = Game::where('stake_amount', $stakeAmount)
                ->where('status', 'waiting')
                ->first();

            if (!$game) {
                $game = Game::create([
                    'stake_amount' => $stakeAmount,
                    'max_players' => 10,
                    'current_players' => 0,
                    'status' => 'waiting',
                ]);
            }

            // Check if game is full
            if ($game->isFull()) {
                throw new \Exception('Game is full');
            }

            // Debit user's wallet
            $balanceBefore = $user->wallet->total_balance;
            $user->wallet->debit($stakeAmount);
            $balanceAfter = $user->wallet->total_balance;

            // Create stake record
            $stake = Stake::create([
                'user_id' => $user->id,
                'game_id' => $game->id,
                'amount' => $stakeAmount,
                'status' => 'active',
                'joined_at' => now(),
            ]);

            // Create transaction record
            Transaction::create([
                'user_id' => $user->id,
                'type' => 'stake',
                'amount' => $stakeAmount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'status' => 'completed',
                'description' => "Stake placed for ₦{$stakeAmount} game",
                'metadata' => [
                    'game_id' => $game->id,
                    'stake_id' => $stake->id,
                ],
            ]);

            // Update game player count
            $game->increment('current_players');
            $game->total_pool = $game->stake_amount * $game->current_players;
            $game->save();

            // Check if game is now full and trigger spin
            if ($game->isFull()) {
                $this->triggerSpin($game);
            }

            return $stake;
        });
    }

    /**
     * Trigger the spin mechanism for a full game.
     */
    public function triggerSpin(Game $game)
    {
        if (!$game->canStart()) {
            throw new \Exception('Game cannot start');
        }

        return DB::transaction(function () use ($game) {
            // Update game status
            $game->update([
                'status' => 'spinning',
                'started_at' => now(),
            ]);

            // Get all stakes for this game
            $stakes = $game->stakes()->with('user')->get();

            if ($stakes->count() !== $game->max_players) {
                throw new \Exception('Invalid number of players');
            }

            // Randomly select 3 winners
            $winnerStakes = $stakes->random(3);
            $winnings = $game->calculateWinnings();

            $prizes = [
                1 => $winnings['first_prize'],
                2 => $winnings['second_prize'],
                3 => $winnings['third_prize'],
            ];

            $winners = [];
            foreach ($winnerStakes as $index => $stake) {
                $position = $index + 1;
                $amountWon = $prizes[$position];

                // Create winner record
                $winner = Winner::create([
                    'user_id' => $stake->user_id,
                    'game_id' => $game->id,
                    'stake_id' => $stake->id,
                    'position' => $position,
                    'amount_won' => $amountWon,
                    'stake_amount' => $stake->amount,
                ]);

                // Credit winner's wallet
                $user = $stake->user;
                $balanceBefore = $user->wallet->total_balance;
                $user->wallet->credit($amountWon);
                $user->wallet->total_winnings += $amountWon;
                $user->wallet->save();
                $balanceAfter = $user->wallet->total_balance;

                // Create winning transaction
                Transaction::create([
                    'user_id' => $user->id,
                    'type' => 'winning',
                    'amount' => $amountWon,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceAfter,
                    'status' => 'completed',
                    'description' => "Won {$winner->position_text} place in ₦{$stake->amount} game",
                    'metadata' => [
                        'game_id' => $game->id,
                        'winner_id' => $winner->id,
                        'position' => $position,
                    ],
                ]);

                $winners[] = $winner;
            }

            // Update game with results
            $game->update([
                'status' => 'completed',
                'completed_at' => now(),
                'total_pool' => $winnings['total_pool'],
                'house_cut' => $winnings['house_cut'],
                'spin_result' => [
                    'winners' => $winners->map(function ($winner) {
                        return [
                            'user_id' => $winner->user_id,
                            'position' => $winner->position,
                            'amount_won' => $winner->amount_won,
                        ];
                    })->toArray(),
                    'spun_at' => now()->toISOString(),
                ],
            ]);

            // Update all stakes to completed
            $game->stakes()->update(['status' => 'completed']);

            Log::info('Game completed', [
                'game_id' => $game->id,
                'stake_amount' => $game->stake_amount,
                'winners' => $winners->count(),
                'total_pool' => $game->total_pool,
            ]);

            return $winners;
        });
    }

    /**
     * Get active games with their current status.
     */
    public function getActiveGames()
    {
        return Game::active()
            ->orderBy('stake_amount')
            ->get()
            ->map(function ($game) {
                return [
                    'id' => $game->id,
                    'stake_amount' => $game->stake_amount,
                    'current_players' => $game->current_players,
                    'max_players' => $game->max_players,
                    'available_slots' => $game->available_slots,
                    'progress_percentage' => $game->progress_percentage,
                    'status' => $game->status,
                    'winnings' => $game->calculateWinnings(),
                ];
            });
    }

    /**
     * Get game statistics.
     */
    public function getGameStatistics()
    {
        return [
            'total_games' => Game::count(),
            'completed_games' => Game::where('status', 'completed')->count(),
            'active_games' => Game::active()->count(),
            'total_winners' => Winner::count(),
            'total_winnings' => Winner::sum('amount_won'),
            'total_stakes' => Stake::sum('amount'),
            'recent_winners' => Winner::with(['user', 'game'])
                ->recent(7)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(),
        ];
    }

    /**
     * Get user's game history.
     */
    public function getUserGameHistory(User $user, int $limit = 20)
    {
        return $user->stakes()
            ->with(['game', 'winner'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($stake) {
                return [
                    'stake' => $stake,
                    'game' => $stake->game,
                    'is_winner' => $stake->isWinner(),
                    'winner' => $stake->winner,
                    'amount_won' => $stake->winner?->amount_won ?? 0,
                    'position' => $stake->winner?->position_text ?? null,
                ];
            });
    }
}