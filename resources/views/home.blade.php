@extends('layouts.app')

@section('title', 'Dashboard - Spin and Win')
@section('description', 'Your personal gaming dashboard. View your wallet balance, active games, and recent winnings.')

@section('content')
<div class="container py-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="welcome-card p-4 rounded-4 text-white" style="background: var(--gradient-primary);">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold mb-2">Welcome back, {{ Auth::user()->display_name }}! 👋</h2>
                        <p class="mb-0 opacity-75">Ready to spin and win some cash today?</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <a href="{{ route('games.stake') }}" class="btn btn-light btn-lg">
                            <i class="fas fa-coins me-2"></i>
                            Place Stake
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-wallet fa-2x text-success"></i>
                    </div>
                    <h3 class="fw-bold text-success mb-1">₦{{ number_format($walletSummary['total_balance'], 2) }}</h3>
                    <p class="text-muted mb-0">Total Balance</p>
                    <small class="text-muted">
                        Main: ₦{{ number_format($walletSummary['balance'], 2) }} | 
                        Bonus: ₦{{ number_format($walletSummary['bonus_balance'], 2) }}
                    </small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-trophy fa-2x text-warning"></i>
                    </div>
                    <h3 class="fw-bold text-warning mb-1">₦{{ number_format($walletSummary['total_winnings'], 2) }}</h3>
                    <p class="text-muted mb-0">Total Winnings</p>
                    <small class="text-muted">Lifetime earnings</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-chart-line fa-2x text-info"></i>
                    </div>
                    <h3 class="fw-bold text-info mb-1">₦{{ number_format($walletSummary['total_deposited'], 2) }}</h3>
                    <p class="text-muted mb-0">Total Deposited</p>
                    <small class="text-muted">All time deposits</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-gamepad fa-2x text-primary"></i>
                    </div>
                    <h3 class="fw-bold text-primary mb-1">{{ $recentGames->count() }}</h3>
                    <p class="text-muted mb-0">Games Played</p>
                    <small class="text-muted">Recent activity</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Active Games -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">🎯 Active Games</h5>
                    <a href="{{ route('games.stake') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus me-1"></i>
                        Join Game
                    </a>
                </div>
                <div class="card-body">
                    @if($activeGames->count() > 0)
                        <div class="row g-3">
                            @foreach($activeGames as $game)
                                <div class="col-md-6">
                                    <div class="game-card p-3 rounded-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="fw-bold mb-0">₦{{ number_format($game['stake_amount']) }} Game</h6>
                                            <span class="badge bg-light text-dark">{{ $game['current_players'] }}/{{ $game['max_players'] }}</span>
                                        </div>
                                        <div class="progress mb-2" style="height: 8px;">
                                            <div class="progress-bar bg-warning" style="width: {{ $game['progress_percentage'] }}%"></div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small>{{ $game['available_slots'] }} slots left</small>
                                            <small class="fw-bold">Win up to ₦{{ number_format($game['winnings']['first_prize']) }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-dice fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">No active games at the moment</h6>
                            <p class="text-muted mb-3">Be the first to start a new game!</p>
                            <a href="{{ route('games.stake') }}" class="btn btn-primary">
                                <i class="fas fa-coins me-2"></i>
                                Place Your Stake
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Game History -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">📊 Recent Games</h5>
                    <a href="{{ route('games.history') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    @if($recentGames->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Game</th>
                                        <th>Stake</th>
                                        <th>Status</th>
                                        <th>Result</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentGames as $gameHistory)
                                        <tr>
                                            <td>
                                                <span class="fw-bold">₦{{ number_format($gameHistory['stake']->amount) }} Game</span>
                                            </td>
                                            <td>₦{{ number_format($gameHistory['stake']->amount, 2) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $gameHistory['stake']->status === 'completed' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($gameHistory['stake']->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($gameHistory['is_winner'])
                                                    <span class="text-success fw-bold">
                                                        <i class="fas fa-trophy me-1"></i>
                                                        Won ₦{{ number_format($gameHistory['amount_won'], 2) }}
                                                        ({{ $gameHistory['position'] }})
                                                    </span>
                                                @else
                                                    <span class="text-muted">No win</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $gameHistory['stake']->created_at->diffForHumans() }}</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-history fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">No game history yet</h6>
                            <p class="text-muted">Start playing to see your game history here!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0 fw-bold">⚡ Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('wallet.deposit') }}" class="btn btn-success">
                            <i class="fas fa-plus-circle me-2"></i>
                            Add Money
                        </a>
                        <a href="{{ route('wallet.withdraw') }}" class="btn btn-warning">
                            <i class="fas fa-money-bill-wave me-2"></i>
                            Withdraw
                        </a>
                        <a href="{{ route('games.stake') }}" class="btn btn-primary">
                            <i class="fas fa-coins me-2"></i>
                            Place Stake
                        </a>
                        <a href="{{ route('wallet.transactions') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-list me-2"></i>
                            Transactions
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Winners -->
            @if($recentWinners->count() > 0)
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0 fw-bold">🏆 Recent Winners</h5>
                </div>
                <div class="card-body">
                    @foreach($recentWinners as $winner)
                        <div class="d-flex align-items-center mb-3">
                            <div class="winner-avatar me-3">
                                <i class="fas fa-user-circle fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-bold">{{ $winner->user->display_name }}</h6>
                                <small class="text-muted">{{ $winner->user->location }}</small>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-success fw-bold">₦{{ number_format($winner->amount_won, 2) }}</span>
                                    <span class="winner-badge">{{ $winner->position_text }}</span>
                                </div>
                            </div>
                        </div>
                        @if(!$loop->last)
                            <hr class="my-2">
                        @endif
                    @endforeach
                    <div class="text-center mt-3">
                        <a href="{{ route('public.winners') }}" class="btn btn-sm btn-outline-primary">
                            View All Winners
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    .welcome-card {
        background: var(--gradient-primary);
        border: none;
    }
    
    .stat-icon {
        transition: transform 0.3s ease;
    }
    
    .card:hover .stat-icon {
        transform: scale(1.1);
    }
    
    .game-card {
        background: linear-gradient(135deg, rgba(255, 107, 53, 0.1), rgba(247, 147, 30, 0.1));
        border: 1px solid rgba(255, 107, 53, 0.2);
        transition: all 0.3s ease;
    }
    
    .game-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255, 107, 53, 0.2);
    }
    
    .winner-avatar {
        transition: transform 0.3s ease;
    }
    
    .winner-avatar:hover {
        transform: scale(1.1);
    }
</style>
@endpush

@push('scripts')
<script>
    // Auto-refresh game status every 30 seconds
    setInterval(function() {
        fetch('{{ route("games.status") }}')
            .then(response => response.json())
            .then(data => {
                // Update game cards with new data
                console.log('Game status updated:', data);
                // You can add code here to update the UI with new game data
            })
            .catch(error => console.log('Error fetching game status:', error));
    }, 30000);
</script>
@endpush
@endsection
