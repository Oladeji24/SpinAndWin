<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GameService;
use App\Models\Game;
use App\Models\Winner;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    protected $gameService;

    public function __construct(GameService $gameService)
    {
        $this->gameService = $gameService;
        $this->middleware('auth');
    }

    /**
     * Display the main game dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $activeGames = $this->gameService->getActiveGames();
        $userGameHistory = $this->gameService->getUserGameHistory($user, 10);
        $recentWinners = Winner::with(['user', 'game'])
            ->recent(7)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('games.index', compact('activeGames', 'userGameHistory', 'recentWinners'));
    }

    /**
     * Display the stake page.
     */
    public function stake()
    {
        $activeGames = $this->gameService->getActiveGames();
        $stakeAmounts = GameService::STAKE_AMOUNTS;
        
        return view('games.stake', compact('activeGames', 'stakeAmounts'));
    }

    /**
     * Process stake placement.
     */
    public function placeStake(Request $request)
    {
        $request->validate([
            'stake_amount' => 'required|numeric|in:' . implode(',', GameService::STAKE_AMOUNTS),
        ]);

        try {
            $user = Auth::user();
            $stakeAmount = $request->stake_amount;
            
            $stake = $this->gameService->joinGame($user, $stakeAmount);
            
            return response()->json([
                'success' => true,
                'message' => "Successfully joined ₦{$stakeAmount} game!",
                'stake' => $stake,
                'redirect' => route('games.index'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get real-time game status.
     */
    public function getGameStatus()
    {
        $activeGames = $this->gameService->getActiveGames();
        
        return response()->json([
            'games' => $activeGames,
            'timestamp' => now()->toISOString(),
        ]);
    }

    /**
     * Display winners page.
     */
    public function winners()
    {
        $recentWinners = Winner::with(['user', 'game'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $topWinners = Winner::selectRaw('user_id, SUM(amount_won) as total_winnings, COUNT(*) as wins_count')
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('total_winnings', 'desc')
            ->limit(10)
            ->get();

        return view('games.winners', compact('recentWinners', 'topWinners'));
    }

    /**
     * Display game history.
     */
    public function history()
    {
        $user = Auth::user();
        $gameHistory = $this->gameService->getUserGameHistory($user, 50);
        
        return view('games.history', compact('gameHistory'));
    }

    /**
     * Display game rules and how to play.
     */
    public function howToPlay()
    {
        $stakeAmounts = GameService::STAKE_AMOUNTS;
        
        return view('games.how-to-play', compact('stakeAmounts'));
    }

    /**
     * Trigger manual spin (admin only).
     */
    public function triggerSpin(Request $request, Game $game)
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized');
        }

        try {
            $winners = $this->gameService->triggerSpin($game);
            
            return response()->json([
                'success' => true,
                'message' => 'Spin triggered successfully!',
                'winners' => $winners,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
