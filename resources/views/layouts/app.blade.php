<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SEO Meta Tags -->
    <title>@yield('title', 'Spin and Win - Nigeria\'s Premier Stake and Win Game')</title>
    <meta name="description" content="@yield('description', 'Join Nigeria\'s most exciting stake and win game! Stake ₦100-₦500 and win real cash prizes. Fair, transparent, and rewarding gaming experience.')">
    <meta name="keywords" content="stake and win game Nigeria, ₦100 spin game app, online reward game with real money payout, how to win money by spinning wheel in Nigeria, pay to win game app Laravel, stake-based game with earnings, real cash prize game Nigeria">
    <meta name="author" content="Spin and Win">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="@yield('og_title', 'Spin and Win - Nigeria\'s Premier Stake and Win Game')">
    <meta property="og:description" content="@yield('og_description', 'Join Nigeria\'s most exciting stake and win game! Stake ₦100-₦500 and win real cash prizes.')">
    <meta property="og:image" content="@yield('og_image', asset('images/spin-wheel-og.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Spin and Win">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', 'Spin and Win - Nigeria\'s Premier Stake and Win Game')">
    <meta name="twitter:description" content="@yield('twitter_description', 'Join Nigeria\'s most exciting stake and win game! Stake ₦100-₦500 and win real cash prizes.')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/spin-wheel-og.jpg'))">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Fredoka+One:wght@400&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <!-- Custom Styles -->
    <style>
        :root {
            --primary-color: #ff6b35;
            --secondary-color: #f7931e;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --dark-color: #343a40;
            --light-color: #f8f9fa;
            --gradient-primary: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
            --gradient-success: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            --gradient-danger: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%);
            --shadow-sm: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            --shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            --shadow-lg: 0 1rem 3rem rgba(0, 0, 0, 0.175);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .navbar-brand {
            font-family: 'Fredoka One', cursive;
            font-size: 1.8rem;
            color: var(--primary-color) !important;
        }

        .btn-primary {
            background: var(--gradient-primary);
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn-success {
            background: var(--gradient-success);
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .spinner-wheel {
            width: 200px;
            height: 200px;
            border: 10px solid var(--primary-color);
            border-radius: 50%;
            position: relative;
            animation: spin 3s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .game-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.2));
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            color: white;
        }

        .balance-card {
            background: var(--gradient-success);
            color: white;
            border-radius: 20px;
        }

        .winner-badge {
            background: var(--gradient-primary);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>

    @stack('styles')
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-light fixed-top">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                    <i class="fas fa-dice me-2"></i>
                    {{ config('app.name', 'Spin and Win') }}
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('home') }}">
                                    <i class="fas fa-home me-1"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('games.stake') }}">
                                    <i class="fas fa-coins me-1"></i> Stake
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('wallet.index') }}">
                                    <i class="fas fa-wallet me-1"></i> Wallet
                                </a>
                            </li>
                        @endauth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('public.winners') }}">
                                <i class="fas fa-trophy me-1"></i> Winners
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('public.how-to-play') }}">
                                <i class="fas fa-question-circle me-1"></i> How to Play
                            </a>
                        </li>
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        @guest
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt me-1"></i> Login
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="btn btn-primary ms-2" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus me-1"></i> Register
                                </a>
                            </li>
                        @else
                            <!-- Wallet Balance -->
                            <li class="nav-item me-3">
                                <span class="navbar-text balance-card px-3 py-1">
                                    <i class="fas fa-wallet me-1"></i>
                                    <span id="navbar-balance">₦{{ number_format(Auth::user()->wallet->total_balance, 2) }}</span>
                                </span>
                            </li>
                            
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <div class="me-2">
                                        <div class="fw-bold">{{ Auth::user()->display_name }}</div>
                                        <small class="text-muted">{{ Auth::user()->location }}</small>
                                    </div>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('home') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                                    </a>
                                    <a class="dropdown-item" href="{{ route('wallet.index') }}">
                                        <i class="fas fa-wallet me-2"></i> My Wallet
                                    </a>
                                    <a class="dropdown-item" href="{{ route('games.history') }}">
                                        <i class="fas fa-history me-2"></i> Game History
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main style="margin-top: 80px;">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="container">
                    <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="container">
                    <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-dark text-light py-5 mt-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <h5 class="mb-3">
                            <i class="fas fa-dice me-2"></i>
                            {{ config('app.name', 'Spin and Win') }}
                        </h5>
                        <p class="text-muted">Nigeria's premier stake and win gaming platform. Fair, transparent, and rewarding.</p>
                        <div class="social-links">
                            <a href="#" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="text-light"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <h6 class="mb-3">Quick Links</h6>
                        <ul class="list-unstyled">
                            <li><a href="{{ route('public.how-to-play') }}" class="text-muted">How to Play</a></li>
                            <li><a href="{{ route('public.winners') }}" class="text-muted">Winners</a></li>
                            <li><a href="#" class="text-muted">Terms & Conditions</a></li>
                            <li><a href="#" class="text-muted">Privacy Policy</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <h6 class="mb-3">Support</h6>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-muted">Help Center</a></li>
                            <li><a href="#" class="text-muted">Contact Us</a></li>
                            <li><a href="#" class="text-muted">Responsible Gaming</a></li>
                            <li><a href="#" class="text-muted">Report Issue</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <h6 class="mb-3">Contact Info</h6>
                        <p class="text-muted mb-1">
                            <i class="fas fa-envelope me-2"></i>
                            support@spinandwin.ng
                        </p>
                        <p class="text-muted mb-1">
                            <i class="fas fa-phone me-2"></i>
                            +234 800 SPIN WIN
                        </p>
                        <p class="text-muted">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Lagos, Nigeria
                        </p>
                    </div>
                </div>
                <hr class="my-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">&copy; {{ date('Y') }} Spin and Win. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="text-muted mb-0">Play responsibly. 18+ only.</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Update navbar balance periodically
        @auth
        function updateNavbarBalance() {
            fetch('{{ route("wallet.balance") }}')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('navbar-balance').textContent = data.formatted_balance;
                })
                .catch(error => console.log('Error updating balance:', error));
        }

        // Update balance every 30 seconds
        setInterval(updateNavbarBalance, 30000);
        @endauth

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    </script>

    @stack('scripts')
</body>
</html>
