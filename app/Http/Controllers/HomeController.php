<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GameService;
use App\Services\WalletService;
use App\Models\Winner;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    protected $gameService;
    protected $walletService;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(GameService $gameService, WalletService $walletService)
    {
        $this->gameService = $gameService;
        $this->walletService = $walletService;
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get user's wallet summary
        $walletSummary = $this->walletService->getWalletSummary($user);
        
        // Get active games
        $activeGames = $this->gameService->getActiveGames();
        
        // Get user's recent game history
        $recentGames = $this->gameService->getUserGameHistory($user, 5);
        
        // Get recent winners for motivation
        $recentWinners = Winner::with(['user', 'game'])
            ->recent(3)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Get game statistics
        $gameStats = $this->gameService->getGameStatistics();
        
        return view('home', compact(
            'walletSummary',
            'activeGames', 
            'recentGames',
            'recentWinners',
            'gameStats'
        ));
    }
}
