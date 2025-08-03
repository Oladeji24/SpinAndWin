@extends('layouts.app')

@section('title', 'Recent Winners - Spin and Win')
@section('description', 'See our latest winners and their amazing cash prizes. Join thousands of players winning real money daily!')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="text-center">
                <h1 class="display-4 fw-bold mb-3">🏆 Recent Winners</h1>
                <p class="lead text-muted">Join our community of winners! See who's been winning real cash prizes.</p>
                <div class="winner-stats mt-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <h3 class="fw-bold text-primary">{{ $stats['total_winners'] }}</h3>
                                <p class="text-muted mb-0">Total Winners</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <h3 class="fw-bold text-success">₦{{ number_format($stats['total_paid_out'], 2) }}</h3>
                                <p class="text-muted mb-0">Total Paid Out</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <h3 class="fw-bold text-warning">{{ $stats['games_today'] }}</h3>
                                <p class="text-muted mb-0">Games Today</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <h3 class="fw-bold text-info">₦{{ number_format($stats['biggest_win'], 2) }}</h3>
                                <p class="text-muted mb-0">Biggest Win</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <ul class="nav nav-pills justify-content-center" id="winner-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="all-tab" data-bs-toggle="pill" data-bs-target="#all" type="button" role="tab">
                                <i class="fas fa-trophy me-2"></i>All Winners
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="today-tab" data-bs-toggle="pill" data-bs-target="#today" type="button" role="tab">
                                <i class="fas fa-calendar-day me-2"></i>Today
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="week-tab" data-bs-toggle="pill" data-bs-target="#week" type="button" role="tab">
                                <i class="fas fa-calendar-week me-2"></i>This Week
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="big-wins-tab" data-bs-toggle="pill" data-bs-target="#big-wins" type="button" role="tab">
                                <i class="fas fa-star me-2"></i>Big Wins
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Winners Content -->
    <div class="tab-content" id="winner-content">
        <!-- All Winners -->
        <div class="tab-pane fade show active" id="all" role="tabpanel">
            <div class="row g-4">
                @forelse($winners as $winner)
                    <div class="col-lg-4 col-md-6">
                        <div class="card winner-card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="winner-header d-flex align-items-center mb-3">
                                    <div class="winner-avatar me-3">
                                        <i class="fas fa-user-circle fa-3x text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold mb-1">{{ $winner->user->display_name }}</h5>
                                        <p class="text-muted mb-0">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            {{ $winner->user->location }}
                                        </p>
                                    </div>
                                    <div class="position-badge">
                                        @if($winner->position == 1)
                                            <span class="badge bg-warning text-dark fs-6">🥇 1st</span>
                                        @elseif($winner->position == 2)
                                            <span class="badge bg-secondary fs-6">🥈 2nd</span>
                                        @else
                                            <span class="badge bg-danger fs-6">🥉 3rd</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="winner-details">
                                    <div class="row text-center mb-3">
                                        <div class="col-6">
                                            <h4 class="fw-bold text-success mb-1">₦{{ number_format($winner->amount_won, 2) }}</h4>
                                            <small class="text-muted">Amount Won</small>
                                        </div>
                                        <div class="col-6">
                                            <h4 class="fw-bold text-primary mb-1">₦{{ number_format($winner->stake_amount) }}</h4>
                                            <small class="text-muted">Stake Category</small>
                                        </div>
                                    </div>

                                    <div class="winner-meta">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-muted">Game ID:</span>
                                            <span class="fw-bold">#{{ $winner->game_id }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-muted">Won:</span>
                                            <span class="fw-bold">{{ $winner->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-muted">Status:</span>
                                            <span class="badge bg-success">Paid</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="winner-message mt-3 p-3 bg-light rounded">
                                    <p class="mb-0 text-center">
                                        <i class="fas fa-quote-left text-muted me-2"></i>
                                        "Congratulations to <strong>{{ $winner->user->display_name }}</strong> from <strong>{{ $winner->user->location }}</strong> who just won <strong>₦{{ number_format($winner->amount_won, 2) }}</strong> from the ₦{{ number_format($winner->stake_amount) }} spin!"
                                        <i class="fas fa-quote-right text-muted ms-2"></i>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-trophy fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No winners yet</h4>
                            <p class="text-muted">Be the first to win! Join a game now.</p>
                            <a href="{{ route('games.stake') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-coins me-2"></i>
                                Start Playing
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($winners->hasPages())
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-center">
                            {{ $winners->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Today's Winners -->
        <div class="tab-pane fade" id="today" role="tabpanel">
            <div class="row g-4">
                @forelse($todayWinners as $winner)
                    <div class="col-lg-4 col-md-6">
                        <div class="card winner-card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="winner-header d-flex align-items-center mb-3">
                                    <div class="winner-avatar me-3">
                                        <i class="fas fa-user-circle fa-3x text-success"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold mb-1">{{ $winner->user->display_name }}</h5>
                                        <p class="text-muted mb-0">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            {{ $winner->user->location }}
                                        </p>
                                    </div>
                                    <div class="position-badge">
                                        <span class="badge bg-success">Today</span>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <h3 class="fw-bold text-success">₦{{ number_format($winner->amount_won, 2) }}</h3>
                                    <p class="text-muted">Won {{ $winner->created_at->format('g:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-day fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No winners today yet</h4>
                            <p class="text-muted">Be the first winner today!</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- This Week's Winners -->
        <div class="tab-pane fade" id="week" role="tabpanel">
            <div class="row g-4">
                @forelse($weekWinners as $winner)
                    <div class="col-lg-4 col-md-6">
                        <div class="card winner-card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="winner-header d-flex align-items-center mb-3">
                                    <div class="winner-avatar me-3">
                                        <i class="fas fa-user-circle fa-3x text-info"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold mb-1">{{ $winner->user->display_name }}</h5>
                                        <p class="text-muted mb-0">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            {{ $winner->user->location }}
                                        </p>
                                    </div>
                                    <div class="position-badge">
                                        <span class="badge bg-info">This Week</span>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <h3 class="fw-bold text-info">₦{{ number_format($winner->amount_won, 2) }}</h3>
                                    <p class="text-muted">{{ $winner->created_at->format('M j, g:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-week fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No winners this week yet</h4>
                            <p class="text-muted">Be the first winner this week!</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Big Wins -->
        <div class="tab-pane fade" id="big-wins" role="tabpanel">
            <div class="row g-4">
                @forelse($bigWins as $winner)
                    <div class="col-lg-4 col-md-6">
                        <div class="card winner-card border-0 shadow-sm h-100 big-win-card">
                            <div class="card-body p-4">
                                <div class="big-win-badge mb-3">
                                    <span class="badge bg-gradient-warning text-dark fs-5">
                                        <i class="fas fa-star me-1"></i>BIG WIN<i class="fas fa-star ms-1"></i>
                                    </span>
                                </div>
                                
                                <div class="winner-header d-flex align-items-center mb-3">
                                    <div class="winner-avatar me-3">
                                        <i class="fas fa-user-circle fa-3x text-warning"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold mb-1">{{ $winner->user->display_name }}</h5>
                                        <p class="text-muted mb-0">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            {{ $winner->user->location }}
                                        </p>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <h2 class="fw-bold text-warning mb-2">₦{{ number_format($winner->amount_won, 2) }}</h2>
                                    <p class="text-muted">{{ $winner->created_at->diffForHumans() }}</p>
                                    <div class="celebration-emojis">
                                        🎉 🎊 🏆 💰 🎉
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-star fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No big wins yet</h4>
                            <p class="text-muted">Win big and get featured here!</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg cta-card">
                <div class="card-body text-center py-5">
                    <h2 class="fw-bold text-white mb-3">Ready to Be Our Next Winner? 🎯</h2>
                    <p class="lead text-white mb-4">Join thousands of players winning real cash prizes daily!</p>
                    <div class="cta-buttons">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg me-3">
                                <i class="fas fa-user-plus me-2"></i>
                                Join Now
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Login
                            </a>
                        @else
                            <a href="{{ route('games.stake') }}" class="btn btn-light btn-lg">
                                <i class="fas fa-coins me-2"></i>
                                Place Your Stake
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .stat-card {
        text-align: center;
        padding: 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }
    
    .winner-card {
        transition: all 0.3s ease;
        overflow: hidden;
    }
    
    .winner-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
    }
    
    .big-win-card {
        background: linear-gradient(135deg, rgba(255, 193, 7, 0.1), rgba(255, 235, 59, 0.1));
        border: 2px solid rgba(255, 193, 7, 0.3);
    }
    
    .big-win-badge {
        text-align: center;
    }
    
    .celebration-emojis {
        font-size: 1.5rem;
        animation: bounce 2s infinite;
    }
    
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-10px);
        }
        60% {
            transform: translateY(-5px);
        }
    }
    
    .cta-card {
        background: var(--gradient-primary);
    }
    
    .winner-avatar {
        transition: all 0.3s ease;
    }
    
    .winner-card:hover .winner-avatar {
        transform: scale(1.1);
    }
    
    .nav-pills .nav-link {
        border-radius: 25px;
        margin: 0 5px;
        transition: all 0.3s ease;
    }
    
    .nav-pills .nav-link:hover {
        transform: translateY(-2px);
    }
</style>
@endpush

@push('scripts')
<script>
    // Auto-refresh winners every 60 seconds
    setInterval(function() {
        // Only refresh if on the "all" or "today" tab
        const activeTab = $('.nav-link.active').attr('id');
        if (activeTab === 'all-tab' || activeTab === 'today-tab') {
            location.reload();
        }
    }, 60000);
    
    // Add animation when switching tabs
    $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
        const target = $(e.target.getAttribute('data-bs-target'));
        target.find('.winner-card').each(function(index) {
            $(this).css('animation-delay', (index * 0.1) + 's');
            $(this).addClass('animate__animated animate__fadeInUp');
        });
    });
</script>
@endpush
@endsection