@extends('layouts.app')

@section('title', 'Admin Dashboard - Spin and Win')
@section('description', 'Administrative dashboard for managing the Spin and Win gaming platform.')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="display-6 fw-bold mb-2">🛠️ Admin Dashboard</h1>
                    <p class="text-muted mb-0">Manage your gaming platform</p>
                </div>
                <div>
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fas fa-cog me-2"></i>
                            Quick Actions
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" onclick="triggerSpin()">
                                <i class="fas fa-play me-2"></i>Trigger Manual Spin
                            </a></li>
                            <li><a class="dropdown-item" href="#" onclick="exportData()">
                                <i class="fas fa-download me-2"></i>Export Data
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" onclick="refreshStats()">
                                <i class="fas fa-sync me-2"></i>Refresh Stats
                            </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 metric-card">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold text-primary mb-1">{{ $stats['total_users'] }}</h3>
                    <p class="text-muted mb-0">Total Users</p>
                    <small class="text-success">+{{ $stats['new_users_today'] }} today</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 metric-card">
                <div class="card-body text-center">
                    <i class="fas fa-gamepad fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold text-success mb-1">{{ $stats['total_games'] }}</h3>
                    <p class="text-muted mb-0">Total Games</p>
                    <small class="text-info">{{ $stats['active_games'] }} active</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 metric-card">
                <div class="card-body text-center">
                    <i class="fas fa-money-bill-wave fa-3x text-warning mb-3"></i>
                    <h3 class="fw-bold text-warning mb-1">₦{{ number_format($stats['total_revenue'], 2) }}</h3>
                    <p class="text-muted mb-0">Total Revenue</p>
                    <small class="text-success">₦{{ number_format($stats['revenue_today'], 2) }} today</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 metric-card">
                <div class="card-body text-center">
                    <i class="fas fa-trophy fa-3x text-info mb-3"></i>
                    <h3 class="fw-bold text-info mb-1">₦{{ number_format($stats['total_payouts'], 2) }}</h3>
                    <p class="text-muted mb-0">Total Payouts</p>
                    <small class="text-warning">{{ $stats['total_winners'] }} winners</small>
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
                    <button class="btn btn-sm btn-outline-primary" onclick="refreshActiveGames()">
                        <i class="fas fa-sync me-1"></i>
                        Refresh
                    </button>
                </div>
                <div class="card-body">
                    @if($activeGames->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Game ID</th>
                                        <th>Stake Amount</th>
                                        <th>Players</th>
                                        <th>Progress</th>
                                        <th>Started</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activeGames as $game)
                                        <tr>
                                            <td><span class="fw-bold">#{{ $game->id }}</span></td>
                                            <td><span class="badge bg-primary">₦{{ number_format($game->stake_amount) }}</span></td>
                                            <td>
                                                <span class="fw-bold">{{ $game->current_players }}/{{ $game->max_players }}</span>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar bg-warning" 
                                                         style="width: {{ ($game->current_players / $game->max_players) * 100 }}%">
                                                    </div>
                                                </div>
                                                <small class="text-muted">{{ $game->max_players - $game->current_players }} slots left</small>
                                            </td>
                                            <td>
                                                @if($game->started_at)
                                                    {{ $game->started_at->diffForHumans() }}
                                                @else
                                                    <span class="text-muted">Not started</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($game->current_players >= $game->max_players && $game->status === 'waiting')
                                                    <button class="btn btn-sm btn-success" onclick="triggerGameSpin({{ $game->id }})">
                                                        <i class="fas fa-play me-1"></i>
                                                        Spin Now
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-outline-secondary" onclick="viewGameDetails({{ $game->id }})">
                                                        <i class="fas fa-eye me-1"></i>
                                                        View
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-dice fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">No active games</h6>
                            <p class="text-muted">All games are completed or no games have been started yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">💳 Recent Transactions</h5>
                    <a href="{{ route('admin.transactions') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    @if($recentTransactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentTransactions as $transaction)
                                        <tr>
                                            <td>{{ $transaction->user->display_name }}</td>
                                            <td>
                                                <span class="badge bg-{{ $transaction->type_badge_color }} badge-sm">
                                                    {{ ucfirst($transaction->type) }}
                                                </span>
                                            </td>
                                            <td class="fw-bold">₦{{ number_format($transaction->amount, 2) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $transaction->status === 'completed' ? 'success' : ($transaction->status === 'pending' ? 'warning' : 'danger') }} badge-sm">
                                                    {{ ucfirst($transaction->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $transaction->created_at->diffForHumans() }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <p class="text-muted mb-0">No recent transactions</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- System Status -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0 fw-bold">⚡ System Status</h5>
                </div>
                <div class="card-body">
                    <div class="status-item d-flex justify-content-between align-items-center mb-3">
                        <span>Platform Status</span>
                        <span class="badge bg-success">Online</span>
                    </div>
                    <div class="status-item d-flex justify-content-between align-items-center mb-3">
                        <span>Payment Gateway</span>
                        <span class="badge bg-success">Connected</span>
                    </div>
                    <div class="status-item d-flex justify-content-between align-items-center mb-3">
                        <span>Database</span>
                        <span class="badge bg-success">Healthy</span>
                    </div>
                    <div class="status-item d-flex justify-content-between align-items-center">
                        <span>Last Backup</span>
                        <span class="text-muted">2 hours ago</span>
                    </div>
                </div>
            </div>

            <!-- Recent Winners -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0 fw-bold">🏆 Recent Winners</h5>
                </div>
                <div class="card-body">
                    @if($recentWinners->count() > 0)
                        @foreach($recentWinners as $winner)
                            <div class="winner-item d-flex align-items-center mb-3">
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
                    @else
                        <div class="text-center py-3">
                            <p class="text-muted mb-0">No recent winners</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0 fw-bold">📈 Today's Stats</h5>
                </div>
                <div class="card-body">
                    <div class="stat-row d-flex justify-content-between mb-2">
                        <span class="text-muted">New Users:</span>
                        <span class="fw-bold">{{ $stats['new_users_today'] }}</span>
                    </div>
                    <div class="stat-row d-flex justify-content-between mb-2">
                        <span class="text-muted">Games Played:</span>
                        <span class="fw-bold">{{ $stats['games_today'] }}</span>
                    </div>
                    <div class="stat-row d-flex justify-content-between mb-2">
                        <span class="text-muted">Revenue:</span>
                        <span class="fw-bold text-success">₦{{ number_format($stats['revenue_today'], 2) }}</span>
                    </div>
                    <div class="stat-row d-flex justify-content-between mb-2">
                        <span class="text-muted">Payouts:</span>
                        <span class="fw-bold text-warning">₦{{ number_format($stats['payouts_today'], 2) }}</span>
                    </div>
                    <div class="stat-row d-flex justify-content-between">
                        <span class="text-muted">Profit:</span>
                        <span class="fw-bold text-info">₦{{ number_format($stats['profit_today'], 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .metric-card {
        transition: all 0.3s ease;
    }
    
    .metric-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
    }
    
    .status-item {
        padding: 8px 0;
        border-bottom: 1px solid #f8f9fa;
    }
    
    .status-item:last-child {
        border-bottom: none;
    }
    
    .winner-item {
        transition: all 0.3s ease;
    }
    
    .winner-item:hover {
        transform: translateX(5px);
    }
    
    .stat-row {
        padding: 5px 0;
    }
    
    .badge-sm {
        font-size: 0.7rem;
    }
    
    .table th {
        border-top: none;
        font-weight: 600;
        color: #495057;
    }
</style>
@endpush

@push('scripts')
<script>
    // Refresh stats
    function refreshStats() {
        location.reload();
    }
    
    // Refresh active games
    function refreshActiveGames() {
        location.reload();
    }
    
    // Trigger manual spin for a specific game
    function triggerGameSpin(gameId) {
        if (confirm('Are you sure you want to trigger the spin for this game?')) {
            $.ajax({
                url: '{{ route("admin.trigger-spin", ":id") }}'.replace(':id', gameId),
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        alert('Game spin triggered successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                }
            });
        }
    }
    
    // Trigger manual spin (general)
    function triggerSpin() {
        if (confirm('This will trigger spins for all eligible games. Continue?')) {
            $.ajax({
                url: '{{ route("admin.trigger-all-spins") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    alert(response.message);
                    location.reload();
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                }
            });
        }
    }
    
    // View game details
    function viewGameDetails(gameId) {
        window.open('{{ route("admin.game-details", ":id") }}'.replace(':id', gameId), '_blank');
    }
    
    // Export data
    function exportData() {
        const exportType = prompt('What would you like to export?\n1. Users\n2. Games\n3. Transactions\n4. Winners\n\nEnter number (1-4):');
        
        const exportMap = {
            '1': 'users',
            '2': 'games', 
            '3': 'transactions',
            '4': 'winners'
        };
        
        if (exportMap[exportType]) {
            window.location.href = '{{ route("admin.export", ":type") }}'.replace(':type', exportMap[exportType]);
        }
    }
    
    // Auto-refresh every 30 seconds
    setInterval(function() {
        // Only refresh if there are active games
        const hasActiveGames = $('.progress-bar').length > 0;
        if (hasActiveGames) {
            location.reload();
        }
    }, 30000);
</script>
@endpush
@endsection