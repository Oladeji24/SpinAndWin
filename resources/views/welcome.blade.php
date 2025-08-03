@extends('layouts.app')

@section('title', 'Spin and Win - Nigeria\'s Premier Stake and Win Game')
@section('description', 'Join Nigeria\'s most exciting stake and win game! Stake ₦100-₦500 and win real cash prizes. Fair, transparent, and rewarding gaming experience.')

@section('content')
<!-- Hero Section -->
<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6">
                <div class="hero-content text-white animate__animated animate__fadeInLeft">
                    <h1 class="display-3 fw-bold mb-4">
                        🎯 Spin & Win 
                        <span class="text-warning">Real Cash!</span>
                    </h1>
                    <p class="lead mb-4">
                        Nigeria's most exciting stake and win game! Join thousands of players who stake as low as ₦100 and win up to ₦2,250 instantly!
                    </p>
                    <div class="hero-features mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Fair & Transparent Gaming</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Instant Payouts</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>24/7 Customer Support</span>
                        </div>
                    </div>
                    <div class="hero-cta">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-3 pulse">
                                <i class="fas fa-user-plus me-2"></i>
                                Start Playing Now
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Login
                            </a>
                        @else
                            <a href="{{ route('games.stake') }}" class="btn btn-primary btn-lg me-3 pulse">
                                <i class="fas fa-coins me-2"></i>
                                Place Your Stake
                            </a>
                            <a href="{{ route('home') }}" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Dashboard
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-visual text-center animate__animated animate__fadeInRight">
                    <div class="spinner-wheel mx-auto mb-4">
                        <div class="wheel-center d-flex align-items-center justify-content-center">
                            <i class="fas fa-star text-warning" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                    <h3 class="text-white mb-3">🎰 Spin the Wheel of Fortune!</h3>
                    <p class="text-light">Join 10 players, spin the wheel, and win amazing cash prizes!</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">How It Works</h2>
            <p class="lead text-muted">Simple, fair, and rewarding in just 3 steps!</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 text-center border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="step-icon mb-3">
                            <i class="fas fa-coins fa-3x text-primary"></i>
                        </div>
                        <h4 class="fw-bold mb-3">1. Choose Your Stake</h4>
                        <p class="text-muted">Select from ₦100, ₦200, ₦300, ₦400, or ₦500. Each amount has its own game pool.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="step-icon mb-3">
                            <i class="fas fa-users fa-3x text-success"></i>
                        </div>
                        <h4 class="fw-bold mb-3">2. Wait for 10 Players</h4>
                        <p class="text-muted">Once 10 players join your stake category, the spin automatically begins!</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="step-icon mb-3">
                            <i class="fas fa-trophy fa-3x text-warning"></i>
                        </div>
                        <h4 class="fw-bold mb-3">3. Win Cash Prizes</h4>
                        <p class="text-muted">3 lucky winners are selected randomly. 1st place gets 45%, 2nd gets 25%, 3rd gets 15%!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Prize Structure Section -->
<section class="py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">💰 Prize Structure</h2>
            <p class="lead text-muted">See how much you can win in each category!</p>
        </div>
        <div class="row g-4">
            @php
                $stakes = [100, 200, 300, 400, 500];
            @endphp
            @foreach($stakes as $stake)
                @php
                    $totalPool = $stake * 10;
                    $firstPrize = $totalPool * 0.45;
                    $secondPrize = $totalPool * 0.25;
                    $thirdPrize = $totalPool * 0.15;
                @endphp
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header bg-primary text-white text-center">
                            <h5 class="mb-0">₦{{ number_format($stake) }} Game</h5>
                        </div>
                        <div class="card-body p-3">
                            <div class="prize-item mb-2">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold text-warning">🥇 1st Place:</span>
                                    <span class="fw-bold">₦{{ number_format($firstPrize) }}</span>
                                </div>
                            </div>
                            <div class="prize-item mb-2">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold text-secondary">🥈 2nd Place:</span>
                                    <span class="fw-bold">₦{{ number_format($secondPrize) }}</span>
                                </div>
                            </div>
                            <div class="prize-item mb-2">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold text-danger">🥉 3rd Place:</span>
                                    <span class="fw-bold">₦{{ number_format($thirdPrize) }}</span>
                                </div>
                            </div>
                            <hr>
                            <div class="text-center">
                                <small class="text-muted">Total Pool: ₦{{ number_format($totalPool) }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Recent Winners Section -->
@if($recentWinners->count() > 0)
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">🏆 Recent Winners</h2>
            <p class="lead text-muted">Join our community of winners!</p>
        </div>
        <div class="row g-4">
            @foreach($recentWinners->take(6) as $winner)
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="winner-avatar me-3">
                                    <i class="fas fa-user-circle fa-2x text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $winner->user->display_name }}</h6>
                                    <small class="text-muted">{{ $winner->user->location }}</small>
                                </div>
                                <div class="ms-auto">
                                    <span class="winner-badge">{{ $winner->position_text }} Place</span>
                                </div>
                            </div>
                            <div class="winner-details">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Amount Won:</span>
                                    <span class="fw-bold text-success">₦{{ number_format($winner->amount_won, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Game Category:</span>
                                    <span class="fw-bold">₦{{ number_format($winner->stake_amount) }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Won:</span>
                                    <span class="text-muted">{{ $winner->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('public.winners') }}" class="btn btn-outline-primary">
                <i class="fas fa-trophy me-2"></i>
                View All Winners
            </a>
        </div>
    </div>
</section>
@endif

<!-- Features Section -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-white mb-3">Why Choose Spin and Win?</h2>
            <p class="lead text-light">Experience the best gaming platform in Nigeria</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center text-white">
                    <i class="fas fa-shield-alt fa-3x mb-3"></i>
                    <h5 class="fw-bold mb-3">100% Secure</h5>
                    <p>Your money and data are protected with bank-level security.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center text-white">
                    <i class="fas fa-bolt fa-3x mb-3"></i>
                    <h5 class="fw-bold mb-3">Instant Payouts</h5>
                    <p>Winners receive their cash prizes immediately after each spin.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center text-white">
                    <i class="fas fa-balance-scale fa-3x mb-3"></i>
                    <h5 class="fw-bold mb-3">Fair Gaming</h5>
                    <p>Our random selection system ensures every player has an equal chance.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center text-white">
                    <i class="fas fa-headset fa-3x mb-3"></i>
                    <h5 class="fw-bold mb-3">24/7 Support</h5>
                    <p>Our customer support team is always ready to help you.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="display-6 fw-bold mb-3">Ready to Start Winning?</h2>
                <p class="lead mb-0">Join thousands of players who are already winning real cash prizes daily!</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-rocket me-2"></i>
                        Get Started Now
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
</section>

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
    }
    
    .wheel-center {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 80px;
        height: 80px;
        background: white;
        border-radius: 50%;
        box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }
    
    .feature-card {
        padding: 2rem;
        transition: transform 0.3s ease;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
    }
    
    .step-icon {
        transition: transform 0.3s ease;
    }
    
    .card:hover .step-icon {
        transform: scale(1.1);
    }
</style>
@endpush
@endsection