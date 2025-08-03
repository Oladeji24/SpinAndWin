@extends('layouts.app')

@section('title', 'Place Your Stake - Spin and Win')
@section('description', 'Choose your stake amount and join the game! Stake ₦100-₦500 and win amazing cash prizes.')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="text-center">
                <h1 class="display-5 fw-bold mb-3">🎯 Place Your Stake</h1>
                <p class="lead text-muted">Choose your stake amount and join the game!</p>
            </div>
        </div>
    </div>

    <!-- Wallet Balance -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-info d-flex align-items-center">
                <i class="fas fa-wallet fa-2x me-3"></i>
                <div>
                    <h5 class="mb-1">Your Wallet Balance</h5>
                    <p class="mb-0">
                        <strong>₦{{ number_format(Auth::user()->wallet->total_balance, 2) }}</strong>
                        <small class="text-muted ms-2">
                            (Main: ₦{{ number_format(Auth::user()->wallet->balance, 2) }} | 
                            Bonus: ₦{{ number_format(Auth::user()->wallet->bonus_balance, 2) }})
                        </small>
                    </p>
                </div>
                <div class="ms-auto">
                    <a href="{{ route('wallet.deposit') }}" class="btn btn-success">
                        <i class="fas fa-plus me-1"></i>
                        Add Money
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Games -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold mb-3">🎮 Active Games</h3>
            <div class="row g-4">
                @foreach($stakeAmounts as $amount)
                    @php
                        $activeGame = $activeGames->firstWhere('stake_amount', $amount);
                        $totalPool = $amount * 10;
                        $firstPrize = $totalPool * 0.45;
                        $secondPrize = $totalPool * 0.25;
                        $thirdPrize = $totalPool * 0.15;
                    @endphp
                    <div class="col-lg-4 col-md-6">
                        <div class="card stake-card h-100 border-0 shadow-sm">
                            <div class="card-header bg-primary text-white text-center">
                                <h4 class="mb-0 fw-bold">₦{{ number_format($amount) }} Game</h4>
                            </div>
                            <div class="card-body">
                                <!-- Game Status -->
                                @if($activeGame)
                                    <div class="game-status mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold">Players:</span>
                                            <span class="badge bg-warning text-dark">
                                                {{ $activeGame['current_players'] }}/{{ $activeGame['max_players'] }}
                                            </span>
                                        </div>
                                        <div class="progress mb-2" style="height: 10px;">
                                            <div class="progress-bar bg-warning" 
                                                 style="width: {{ $activeGame['progress_percentage'] }}%"
                                                 role="progressbar">
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <small class="text-muted">
                                                {{ $activeGame['available_slots'] }} slots remaining
                                            </small>
                                        </div>
                                    </div>
                                @else
                                    <div class="game-status mb-3">
                                        <div class="text-center py-2">
                                            <i class="fas fa-plus-circle fa-2x text-success mb-2"></i>
                                            <p class="text-muted mb-0">No active game</p>
                                            <small class="text-muted">Be the first to start!</small>
                                        </div>
                                    </div>
                                @endif

                                <!-- Prize Structure -->
                                <div class="prize-structure mb-3">
                                    <h6 class="fw-bold mb-2">💰 Prize Structure:</h6>
                                    <div class="prize-item d-flex justify-content-between mb-1">
                                        <span class="text-warning">🥇 1st Place:</span>
                                        <span class="fw-bold">₦{{ number_format($firstPrize) }}</span>
                                    </div>
                                    <div class="prize-item d-flex justify-content-between mb-1">
                                        <span class="text-secondary">🥈 2nd Place:</span>
                                        <span class="fw-bold">₦{{ number_format($secondPrize) }}</span>
                                    </div>
                                    <div class="prize-item d-flex justify-content-between mb-1">
                                        <span class="text-danger">🥉 3rd Place:</span>
                                        <span class="fw-bold">₦{{ number_format($thirdPrize) }}</span>
                                    </div>
                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between">
                                        <span class="fw-bold">Total Pool:</span>
                                        <span class="fw-bold text-primary">₦{{ number_format($totalPool) }}</span>
                                    </div>
                                </div>

                                <!-- Stake Button -->
                                <div class="d-grid">
                                    @if(Auth::user()->wallet->total_balance >= $amount)
                                        <button class="btn btn-primary btn-lg stake-btn" 
                                                data-amount="{{ $amount }}"
                                                @if($activeGame && $activeGame['status'] === 'full') disabled @endif>
                                            <i class="fas fa-coins me-2"></i>
                                            @if($activeGame && $activeGame['status'] === 'full')
                                                Game Full
                                            @else
                                                Stake ₦{{ number_format($amount) }}
                                            @endif
                                        </button>
                                    @else
                                        <button class="btn btn-secondary btn-lg" disabled>
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            Insufficient Balance
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- How It Works -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">❓ How It Works</h5>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="text-center">
                                <i class="fas fa-coins fa-2x text-primary mb-2"></i>
                                <h6 class="fw-bold">1. Choose Stake</h6>
                                <p class="text-muted small">Select your preferred stake amount</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <i class="fas fa-users fa-2x text-success mb-2"></i>
                                <h6 class="fw-bold">2. Wait for Players</h6>
                                <p class="text-muted small">Game starts when 10 players join</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <i class="fas fa-spinner fa-2x text-warning mb-2"></i>
                                <h6 class="fw-bold">3. Spin Begins</h6>
                                <p class="text-muted small">Automatic random selection</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <i class="fas fa-trophy fa-2x text-danger mb-2"></i>
                                <h6 class="fw-bold">4. Winners Announced</h6>
                                <p class="text-muted small">3 winners get instant payouts</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stake Confirmation Modal -->
<div class="modal fade" id="stakeModal" tabindex="-1" aria-labelledby="stakeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="stakeModalLabel">
                    <i class="fas fa-coins me-2"></i>
                    Confirm Your Stake
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-dice fa-3x text-primary mb-3"></i>
                    <h4 class="fw-bold">Stake Amount: <span id="modal-amount" class="text-primary"></span></h4>
                </div>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Important:</strong> Once you place your stake, it cannot be refunded. The game will start automatically when 10 players join.
                </div>
                <div class="row text-center">
                    <div class="col-4">
                        <h6 class="fw-bold text-warning">1st Prize</h6>
                        <p class="mb-0" id="modal-first-prize"></p>
                    </div>
                    <div class="col-4">
                        <h6 class="fw-bold text-secondary">2nd Prize</h6>
                        <p class="mb-0" id="modal-second-prize"></p>
                    </div>
                    <div class="col-4">
                        <h6 class="fw-bold text-danger">3rd Prize</h6>
                        <p class="mb-0" id="modal-third-prize"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    Cancel
                </button>
                <button type="button" class="btn btn-primary" id="confirm-stake-btn">
                    <i class="fas fa-check me-2"></i>
                    Confirm Stake
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .stake-card {
        transition: all 0.3s ease;
    }
    
    .stake-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
    }
    
    .stake-btn {
        transition: all 0.3s ease;
    }
    
    .stake-btn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .game-status {
        background: linear-gradient(135deg, rgba(255, 107, 53, 0.1), rgba(247, 147, 30, 0.1));
        border-radius: 10px;
        padding: 15px;
    }
    
    .prize-structure {
        background: rgba(248, 249, 250, 0.8);
        border-radius: 10px;
        padding: 15px;
    }
</style>
@endpush

@push('scripts')
<script>
    let selectedAmount = 0;
    
    // Handle stake button clicks
    $('.stake-btn').on('click', function() {
        selectedAmount = $(this).data('amount');
        
        // Update modal content
        $('#modal-amount').text('₦' + selectedAmount.toLocaleString());
        
        // Calculate prizes
        const totalPool = selectedAmount * 10;
        const firstPrize = totalPool * 0.45;
        const secondPrize = totalPool * 0.25;
        const thirdPrize = totalPool * 0.15;
        
        $('#modal-first-prize').text('₦' + firstPrize.toLocaleString());
        $('#modal-second-prize').text('₦' + secondPrize.toLocaleString());
        $('#modal-third-prize').text('₦' + thirdPrize.toLocaleString());
        
        // Show modal
        $('#stakeModal').modal('show');
    });
    
    // Handle stake confirmation
    $('#confirm-stake-btn').on('click', function() {
        const btn = $(this);
        const originalText = btn.html();
        
        // Show loading state
        btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Processing...');
        btn.prop('disabled', true);
        
        // Send AJAX request
        $.ajax({
            url: '{{ route("games.place-stake") }}',
            method: 'POST',
            data: {
                stake_amount: selectedAmount,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Show success message
                    $('#stakeModal').modal('hide');
                    
                    // Show success alert
                    $('body').prepend(`
                        <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert" style="position: fixed; top: 80px; left: 50%; transform: translateX(-50%); z-index: 9999; min-width: 300px;">
                            <i class="fas fa-check-circle me-2"></i>
                            ${response.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    
                    // Redirect after 2 seconds
                    setTimeout(function() {
                        window.location.href = response.redirect;
                    }, 2000);
                } else {
                    throw new Error(response.message);
                }
            },
            error: function(xhr) {
                let message = 'An error occurred. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                
                // Show error alert
                $('body').prepend(`
                    <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeInDown" role="alert" style="position: fixed; top: 80px; left: 50%; transform: translateX(-50%); z-index: 9999; min-width: 300px;">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
            },
            complete: function() {
                // Reset button
                btn.html(originalText);
                btn.prop('disabled', false);
            }
        });
    });
    
    // Auto-refresh game status every 10 seconds
    setInterval(function() {
        location.reload();
    }, 10000);
</script>
@endpush
@endsection