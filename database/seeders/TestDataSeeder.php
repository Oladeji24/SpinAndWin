<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Game;
use App\Models\Stake;
use App\Models\Winner;
use App\Services\WalletService;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $walletService = new WalletService();

        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@spinandwin.ng',
            'phone' => '08012345678',
            'password' => Hash::make('password'),
            'city' => 'Lagos',
            'state' => 'Lagos',
            'country' => 'Nigeria',
            'is_admin' => true,
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
        ]);

        // Create test users
        $users = [];
        $cities = ['Lagos', 'Abuja', 'Kano', 'Port Harcourt', 'Ibadan', 'Benin', 'Enugu', 'Kaduna', 'Jos', 'Calabar'];
        $states = ['Lagos', 'FCT', 'Kano', 'Rivers', 'Oyo', 'Edo', 'Enugu', 'Kaduna', 'Plateau', 'Cross River'];

        for ($i = 1; $i <= 20; $i++) {
            $cityIndex = array_rand($cities);
            $user = User::create([
                'name' => "Test User {$i}",
                'username' => "user{$i}",
                'email' => "user{$i}@example.com",
                'phone' => '0801234567' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'password' => Hash::make('password'),
                'city' => $cities[$cityIndex],
                'state' => $states[$cityIndex],
                'country' => 'Nigeria',
                'email_verified_at' => now(),
                'phone_verified_at' => now(),
            ]);

            // Add some money to user wallets
            $walletService->deposit($user, rand(1000, 5000), 'TEST_DEPOSIT_' . $i, [
                'type' => 'test_data',
                'description' => 'Test deposit for seeding'
            ]);

            $users[] = $user;
        }

        // Create some completed games with winners
        $stakeAmounts = [100, 200, 300, 400, 500];
        
        for ($gameCount = 1; $gameCount <= 5; $gameCount++) {
            $stakeAmount = $stakeAmounts[array_rand($stakeAmounts)];
            
            // Create a completed game
            $game = Game::create([
                'stake_amount' => $stakeAmount,
                'max_players' => 10,
                'current_players' => 10,
                'status' => 'completed',
                'total_pool' => $stakeAmount * 10,
                'house_cut' => ($stakeAmount * 10) * 0.15,
                'started_at' => now()->subHours(rand(1, 24)),
                'completed_at' => now()->subHours(rand(1, 12)),
                'spin_result' => [
                    'spun_at' => now()->subHours(rand(1, 12))->toISOString(),
                ],
            ]);

            // Create stakes for this game
            $gameUsers = collect($users)->random(10);
            $stakes = [];
            
            foreach ($gameUsers as $user) {
                $stake = Stake::create([
                    'user_id' => $user->id,
                    'game_id' => $game->id,
                    'amount' => $stakeAmount,
                    'status' => 'completed',
                    'joined_at' => $game->started_at->subMinutes(rand(1, 30)),
                ]);
                $stakes[] = $stake;
            }

            // Create winners
            $winnerStakes = collect($stakes)->random(3);
            $winnings = $game->calculateWinnings();
            $prizes = [
                1 => $winnings['first_prize'],
                2 => $winnings['second_prize'],
                3 => $winnings['third_prize'],
            ];

            foreach ($winnerStakes as $index => $stake) {
                $position = $index + 1;
                $amountWon = $prizes[$position];

                Winner::create([
                    'user_id' => $stake->user_id,
                    'game_id' => $game->id,
                    'stake_id' => $stake->id,
                    'position' => $position,
                    'amount_won' => $amountWon,
                    'stake_amount' => $stake->amount,
                    'is_paid' => true,
                    'paid_at' => $game->completed_at,
                ]);

                // Credit winner's wallet
                $user = $stake->user;
                $user->wallet->credit($amountWon);
                $user->wallet->total_winnings += $amountWon;
                $user->wallet->save();
            }
        }

        // Create some active games
        foreach ([100, 200, 300] as $stakeAmount) {
            $currentPlayers = rand(3, 8);
            
            $game = Game::create([
                'stake_amount' => $stakeAmount,
                'max_players' => 10,
                'current_players' => $currentPlayers,
                'status' => 'waiting',
                'total_pool' => $stakeAmount * $currentPlayers,
                'house_cut' => 0,
                'started_at' => null,
                'completed_at' => null,
            ]);

            // Add some stakes to this game
            $gameUsers = collect($users)->random($currentPlayers);
            foreach ($gameUsers as $user) {
                Stake::create([
                    'user_id' => $user->id,
                    'game_id' => $game->id,
                    'amount' => $stakeAmount,
                    'status' => 'active',
                    'joined_at' => now()->subMinutes(rand(1, 60)),
                ]);
            }
        }

        $this->command->info('Test data seeded successfully!');
        $this->command->info('Admin login: admin@spinandwin.ng / password');
        $this->command->info('Test user login: user1@example.com / password');
    }
}
