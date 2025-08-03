@extends('layouts.app')

@section('title', 'Game History - Spin and Win')
@section('description', 'View your complete gaming history, stakes placed, and winnings earned.')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="display-6 fw-bold mb-2">📊 Game History</h1>
                    <p class="text-muted mb-0">Track your gaming activity and performance</p>
                </div>
                <div>
                    <a href="{{ route('games.stake') }}" class="btn btn-primary">
                        <i class="fas fa-coins me-2"></i>
                        Place New Stake
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-gamepad fa-2x text-primary mb-3"></i>
                    <h3 class="fw-bold text-primary mb-1">{{ $summary['total_games'] }}</h3>
                    <p class="text-muted mb-0">Total Games</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-trophy fa-2x text-warning mb-3"></i>
                    <h3 class="fw-bold text-warning mb-1">{{ $summary['total_wins'] }}</h3>
                    <p class="text-muted mb-0">Games Won</p>
                    <small class="text-muted">{{ $summary['win_rate'] }}% win rate</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-coins fa-2x text-success mb-3"></i>
                    <h3 class="fw-bold text-success mb-1">₦{{ number_format($summary['total_staked'], 2) }}</h3>
                    <p class="text-muted mb-0">Total Staked</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-money-bill-wave fa-2x text-info mb-3"></i>
                    <h3 class="fw-bold text-info mb-1">₦{{ number_format($summary['total_winnings'], 2) }}</h3>
                    <p class="text-muted mb-0">Total Winnings</p>
                    <small class="text-muted {{ $summary['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                        Net: {{ $summary['net_profit'] >= 0 ? '+' : '' }}₦{{ number_format($summary['net_profit'], 2) }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="stake_amount" class="form-label">Stake Amount</label>
                            <select class="form-select" id="stake_amount" name="stake_amount">
                                <option value="">All Amounts</option>
                                <option value="100" {{ request('stake_amount') == '100' ? 'selected' : '' }}>₦100</option>
                                <option value="200" {{ request('stake_amount') == '200' ? 'selected' : '' }}>₦200</option>
                                <option value="300" {{ request('stake_amount') == '300' ? 'selected' : '' }}>₦300</option>
                                <option value="400" {{ request('stake_amount') == '400' ? 'selected' : '' }}>₦400</option>
                                <option value="500" {{ request('stake_amount') == '500' ? 'selected' : '' }}>₦500</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="result" class="form-label">Result</label>
                            <select class="form-select" id="result" name="result">
                                <option value="">All Results</option>
                                <option value="won" {{ request('result') == 'won' ? 'selected' : '' }}>Won</option>
                                <option value="lost" {{ request('result') == 'lost' ? 'selected' : '' }}>Lost</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-2"></i>
                                Apply Filters
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Game History Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">🎮 Your Games</h5>
                    <div class="d-flex align-items-center">
                        <span class="text-muted me-3">{{ $gameHistory->total() }} total games</span>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-secondary active" id="table-view">
                                <i class="fas fa-table"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="card-view">
                                <i class="fas fa-th-large"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($gameHistory->count() > 0)
                        <!-- Table View -->
                        <div id="table-view-content">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Game ID</th>
                                            <th>Stake Amount</th>
                                            <th>Status</th>
                                            <th>Players</th>
                                            <th>Result</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($gameHistory as $history)
                                            <tr>
                                                <td>
                                                    <span class="fw-bold">#{{ $history['stake']->game_id }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">₦{{ number_format($history['stake']->amount) }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-{{ $history['stake']->status === 'completed' ? 'success' : ($history['stake']->status === 'active' ? 'warning' : 'secondary') }}">
                                                        {{ ucfirst($history['stake']->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="text-muted">
                                                        {{ $history['stake']->game->current_players }}/{{ $history['stake']->game->max_players }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($history['is_winner'])
                                                        <div class="d-flex align-items-center">
                                                            <i class="fas fa-trophy text-warning me-2"></i>
                                                            <div>
                                                                <span class="fw-bold text-success">Won ₦{{ number_format($history['amount_won'], 2) }}</span>
                                                                <small class="d-block text-muted">{{ $history['position'] }} Place</small>
                                                            </div>
                                                        </div>
                                                    @elseif($history['stake']->status === 'completed')
                                                        <span class="text-muted">No win</span>
                                                    @else
                                                        <span class="text-info">Pending</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div>
                                                        <span class="fw-bold">{{ $history['stake']->created_at->format('M j, Y') }}</span>
                                                        <small class="d-block text-muted">{{ $history['stake']->created_at->format('g:i A') }}</small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary view-details" 
                                                            data-game-id="{{ $history['stake']->game_id }}"
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#gameDetailsModal">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Card View -->
                        <div id="card-view-content" style="display: none;">
                            <div class="row g-3">
                                @foreach($gameHistory as $history)
                                    <div class="col-lg-4 col-md-6">
                                        <div class="card game-history-card border-0 shadow-sm h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h6 class="fw-bold mb-0">Game #{{ $history['stake']->game_id }}</h6>
                                                    <span class="badge bg-{{ $history['stake']->status === 'completed' ? 'success' : ($history['stake']->status === 'active' ? 'warning' : 'secondary') }}">
                                                        {{ ucfirst($history['stake']->status) }}
                                                    </span>
                                                </div>
                                                
                                                <div class="game-details mb-3">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span class="text-muted">Stake:</span>
                                                        <span class="fw-bold">₦{{ number_format($history['stake']->amount) }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span class="text-muted">Players:</span>
                                                        <span>{{ $history['stake']->game->current_players }}/{{ $history['stake']->game->max_players }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span class="text-muted">Date:</span>
                                                        <span>{{ $history['stake']->created_at->format('M j, Y') }}</span>
                                                    </div>
                                                </div>

                                                <div class="game-result text-center">
                                                    @if($history['is_winner'])
                                                        <div class="winner-badge mb-2">
                                                            <i class="fas fa-trophy fa-2x text-warning"></i>
                                                        </div>
                                                        <h5 class="fw-bold text-success">Won ₦{{ number_format($history['amount_won'], 2) }}</h5>
                                                        <p class="text-muted mb-0">{{ $history['position'] }} Place</p>
                                                    @elseif($history['stake']->status === 'completed')
                                                        <div class="no-win-badge mb-2">
                                                            <i class="fas fa-times-circle fa-2x text-muted"></i>
                                                        </div>
                                                        <p class="text-muted mb-0">No win this time</p>
                                                    @else
                                                        <div class="pending-badge mb-2">
                                                            <i class="fas fa-clock fa-2x text-info"></i>
                                                        </div>
                                                        <p class="text-info mb-0">Game in progress</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Pagination -->
                        @if($gameHistory->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $gameHistory->appends(request()->query())->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-history fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No game history yet</h4>
                            <p class="text-muted mb-4">Start playing to see your game history here!</p>
                            <a href="{{ route('games.stake') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-coins me-2"></i>
                                Place Your First Stake
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Game Details Modal -->
<div class="modal fade" id="gameDetailsModal" tabindex="-1" aria-labelledby="gameDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="gameDetailsModalLabel">
                    <i class="fas fa-gamepad me-2"></i>
                    Game Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="gameDetailsContent">
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                    <p class="mt-2">Loading game details...</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .game-history-card {
        transition: all 0.3s ease;
    }
    
    .game-history-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
    }
    
    .winner-badge, .no-win-badge, .pending-badge {
        transition: all 0.3s ease;
    }
    
    .game-history-card:hover .winner-badge i,
    .game-history-card:hover .no-win-badge i,
    .game-history-card:hover .pending-badge i {
        transform: scale(1.2);
    }
    
    .btn-group .btn.active {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
    }
    
    .table th {
        border-top: none;
        font-weight: 600;
        color: #495057;
    }
    
    .table td {
        vertical-align: middle;
    }
</style>
@endpush

@push('scripts')
<script>
    // View toggle functionality
    $('#table-view').on('click', function() {
        $(this).addClass('active');
        $('#card-view').removeClass('active');
        $('#table-view-content').show();
        $('#card-view-content').hide();
    });
    
    $('#card-view').on('click', function() {
        $(this).addClass('active');
        $('#table-view').removeClass('active');
        $('#table-view-content').hide();
        $('#card-view-content').show();
    });
    
    // Game details modal
    $('.view-details').on('click', function() {
        const gameId = $(this).data('game-id');
        
        // Load game details via AJAX
        $.ajax({
            url: '{{ route("games.details", ":id") }}'.replace(':id', gameId),
            method: 'GET',
            success: function(response) {
                $('#gameDetailsContent').html(response);
            },
            error: function() {
                $('#gameDetailsContent').html(`
                    <div class="text-center py-4">
                        <i class="fas fa-exclamation-triangle fa-2x text-danger mb-3"></i>
                        <p class="text-danger">Failed to load game details. Please try again.</p>
                    </div>
                `);
            }
        });
    });
    
    // Auto-refresh active games every 30 seconds
    setInterval(function() {
        const hasActiveGames = $('.badge:contains("Active")').length > 0;
        if (hasActiveGames) {
            location.reload();
        }
    }, 30000);
</script>
@endpush
@endsection