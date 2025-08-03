@extends('layouts.app')

@section('title', 'Terms and Conditions - Spin and Win')
@section('description', 'Read our terms and conditions to understand how our fair and transparent gaming platform works.')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="text-center">
                <h1 class="display-5 fw-bold mb-3">📋 Terms and Conditions</h1>
                <p class="lead text-muted">Please read these terms carefully before using our platform</p>
                <small class="text-muted">Last updated: {{ now()->format('F j, Y') }}</small>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    
                    <!-- Introduction -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">1. Introduction</h3>
                        <p>Welcome to Spin and Win ("we," "our," or "us"). These Terms and Conditions ("Terms") govern your use of our gaming platform and services. By accessing or using our platform, you agree to be bound by these Terms.</p>
                        <p>Our platform operates as a skill-based gaming service where players can participate in stake-based games with real money prizes. We are committed to providing a fair, transparent, and secure gaming environment.</p>
                    </section>

                    <!-- Eligibility -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">2. Eligibility</h3>
                        <p>To use our services, you must:</p>
                        <ul>
                            <li>Be at least 18 years old</li>
                            <li>Be a legal resident of Nigeria</li>
                            <li>Have the legal capacity to enter into binding agreements</li>
                            <li>Provide accurate and complete registration information</li>
                            <li>Not be prohibited from using our services under applicable laws</li>
                        </ul>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Age Verification:</strong> We may request proof of age and identity at any time. Accounts found to be operated by minors will be immediately suspended.
                        </div>
                    </section>

                    <!-- How the Game Works -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">3. How the Game Works</h3>
                        
                        <h5 class="fw-bold mb-3">3.1 Game Categories</h5>
                        <p>Our platform offers five stake categories:</p>
                        <ul>
                            <li>₦100 Category</li>
                            <li>₦200 Category</li>
                            <li>₦300 Category</li>
                            <li>₦400 Category</li>
                            <li>₦500 Category</li>
                        </ul>

                        <h5 class="fw-bold mb-3">3.2 Game Process</h5>
                        <ol>
                            <li><strong>Stake Placement:</strong> Players choose a category and place their stake</li>
                            <li><strong>Player Matching:</strong> Each game requires exactly 10 players in the same category</li>
                            <li><strong>Game Initiation:</strong> Once 10 players join, the game begins automatically</li>
                            <li><strong>Winner Selection:</strong> Our system randomly selects 3 winners using a certified random number generator</li>
                            <li><strong>Prize Distribution:</strong> Winners receive their prizes instantly</li>
                        </ol>

                        <h5 class="fw-bold mb-3">3.3 Prize Structure</h5>
                        <p>For each completed game, prizes are distributed as follows:</p>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Position</th>
                                        <th>Percentage</th>
                                        <th>₦100 Game</th>
                                        <th>₦200 Game</th>
                                        <th>₦300 Game</th>
                                        <th>₦400 Game</th>
                                        <th>₦500 Game</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1st Place</td>
                                        <td>45%</td>
                                        <td>₦450</td>
                                        <td>₦900</td>
                                        <td>₦1,350</td>
                                        <td>₦1,800</td>
                                        <td>₦2,250</td>
                                    </tr>
                                    <tr>
                                        <td>2nd Place</td>
                                        <td>25%</td>
                                        <td>₦250</td>
                                        <td>₦500</td>
                                        <td>₦750</td>
                                        <td>₦1,000</td>
                                        <td>₦1,250</td>
                                    </tr>
                                    <tr>
                                        <td>3rd Place</td>
                                        <td>15%</td>
                                        <td>₦150</td>
                                        <td>₦300</td>
                                        <td>₦450</td>
                                        <td>₦600</td>
                                        <td>₦750</td>
                                    </tr>
                                    <tr class="table-light">
                                        <td>House Fee</td>
                                        <td>15%</td>
                                        <td>₦150</td>
                                        <td>₦300</td>
                                        <td>₦450</td>
                                        <td>₦600</td>
                                        <td>₦750</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <!-- Fairness and Transparency -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">4. Fairness and Transparency</h3>
                        
                        <h5 class="fw-bold mb-3">4.1 Random Number Generation</h5>
                        <p>We use a cryptographically secure random number generator to ensure fair winner selection. The system is:</p>
                        <ul>
                            <li>Independently audited for fairness</li>
                            <li>Impossible to predict or manipulate</li>
                            <li>Transparent and verifiable</li>
                        </ul>

                        <h5 class="fw-bold mb-3">4.2 Game Integrity</h5>
                        <p>We guarantee that:</p>
                        <ul>
                            <li>All players have an equal chance of winning</li>
                            <li>No player receives preferential treatment</li>
                            <li>Game outcomes cannot be influenced by external factors</li>
                            <li>All games are recorded and auditable</li>
                        </ul>
                    </section>

                    <!-- Financial Terms -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">5. Financial Terms</h3>
                        
                        <h5 class="fw-bold mb-3">5.1 Deposits</h5>
                        <ul>
                            <li>Minimum deposit: ₦100</li>
                            <li>Maximum deposit: ₦100,000 per transaction</li>
                            <li>Deposits are processed instantly</li>
                            <li>We do not charge deposit fees</li>
                        </ul>

                        <h5 class="fw-bold mb-3">5.2 Withdrawals</h5>
                        <ul>
                            <li>Minimum withdrawal: ₦500</li>
                            <li>Processing time: 24 hours on business days</li>
                            <li>We do not charge withdrawal fees</li>
                            <li>Withdrawals are subject to identity verification</li>
                        </ul>

                        <h5 class="fw-bold mb-3">5.3 Stakes and Refunds</h5>
                        <ul>
                            <li>Stakes are non-refundable once placed</li>
                            <li>If a game cannot be completed due to technical issues, stakes will be refunded</li>
                            <li>Refunds are processed within 24 hours</li>
                        </ul>
                    </section>

                    <!-- Responsible Gaming -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">6. Responsible Gaming</h3>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-shield-alt me-2"></i>
                            <strong>Our Commitment:</strong> We are committed to promoting responsible gaming and preventing gambling addiction.
                        </div>

                        <h5 class="fw-bold mb-3">6.1 Self-Control Measures</h5>
                        <ul>
                            <li>Set daily, weekly, and monthly spending limits</li>
                            <li>Take regular breaks from gaming</li>
                            <li>Never stake more than you can afford to lose</li>
                            <li>Seek help if gaming becomes problematic</li>
                        </ul>

                        <h5 class="fw-bold mb-3">6.2 Warning Signs</h5>
                        <p>Please seek help if you experience:</p>
                        <ul>
                            <li>Spending more money than intended</li>
                            <li>Chasing losses with bigger stakes</li>
                            <li>Neglecting responsibilities to play</li>
                            <li>Lying about gaming activities</li>
                        </ul>

                        <h5 class="fw-bold mb-3">6.3 Support Resources</h5>
                        <p>If you need help with gambling addiction, contact:</p>
                        <ul>
                            <li>National Gambling Addiction Helpline: 0800-GAMBLE</li>
                            <li>Our support team: support@spinandwin.ng</li>
                        </ul>
                    </section>

                    <!-- Account Security -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">7. Account Security</h3>
                        
                        <h5 class="fw-bold mb-3">7.1 Your Responsibilities</h5>
                        <ul>
                            <li>Keep your login credentials secure</li>
                            <li>Use a strong, unique password</li>
                            <li>Log out after each session</li>
                            <li>Report suspicious activity immediately</li>
                        </ul>

                        <h5 class="fw-bold mb-3">7.2 Our Security Measures</h5>
                        <ul>
                            <li>256-bit SSL encryption for all data</li>
                            <li>Two-factor authentication available</li>
                            <li>Regular security audits and updates</li>
                            <li>Secure payment processing</li>
                        </ul>
                    </section>

                    <!-- Prohibited Activities -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">8. Prohibited Activities</h3>
                        <p>The following activities are strictly prohibited:</p>
                        <ul>
                            <li>Creating multiple accounts</li>
                            <li>Using automated systems or bots</li>
                            <li>Attempting to manipulate game outcomes</li>
                            <li>Sharing account credentials</li>
                            <li>Money laundering or fraudulent activities</li>
                            <li>Abusing bonuses or promotions</li>
                        </ul>
                        
                        <div class="alert alert-danger">
                            <i class="fas fa-ban me-2"></i>
                            <strong>Violations:</strong> Accounts found engaging in prohibited activities will be immediately suspended and funds may be forfeited.
                        </div>
                    </section>

                    <!-- Limitation of Liability -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">9. Limitation of Liability</h3>
                        <p>To the maximum extent permitted by law:</p>
                        <ul>
                            <li>We are not liable for any indirect, incidental, or consequential damages</li>
                            <li>Our total liability is limited to the amount in your account</li>
                            <li>We are not responsible for losses due to technical failures beyond our control</li>
                            <li>Players participate at their own risk</li>
                        </ul>
                    </section>

                    <!-- Changes to Terms -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">10. Changes to Terms</h3>
                        <p>We reserve the right to modify these Terms at any time. Changes will be:</p>
                        <ul>
                            <li>Posted on our website</li>
                            <li>Sent to registered users via email</li>
                            <li>Effective 7 days after notification</li>
                        </ul>
                        <p>Continued use of our services after changes constitutes acceptance of the new Terms.</p>
                    </section>

                    <!-- Contact Information -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">11. Contact Information</h3>
                        <p>For questions about these Terms, contact us:</p>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Email:</strong> legal@spinandwin.ng</p>
                                <p><strong>Phone:</strong> +234 (0) 800 SPIN WIN</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Address:</strong> Lagos, Nigeria</p>
                                <p><strong>Support:</strong> support@spinandwin.ng</p>
                            </div>
                        </div>
                    </section>

                    <!-- Acceptance -->
                    <div class="alert alert-primary">
                        <h5 class="fw-bold mb-2">
                            <i class="fas fa-handshake me-2"></i>
                            Acceptance of Terms
                        </h5>
                        <p class="mb-0">By using our platform, you acknowledge that you have read, understood, and agree to be bound by these Terms and Conditions. If you do not agree with any part of these Terms, please do not use our services.</p>
                    </div>

                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 100px;">
                <!-- Quick Navigation -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>
                            Quick Navigation
                        </h5>
                    </div>
                    <div class="card-body">
                        <nav class="nav flex-column">
                            <a class="nav-link" href="#introduction">1. Introduction</a>
                            <a class="nav-link" href="#eligibility">2. Eligibility</a>
                            <a class="nav-link" href="#how-game-works">3. How the Game Works</a>
                            <a class="nav-link" href="#fairness">4. Fairness & Transparency</a>
                            <a class="nav-link" href="#financial">5. Financial Terms</a>
                            <a class="nav-link" href="#responsible">6. Responsible Gaming</a>
                            <a class="nav-link" href="#security">7. Account Security</a>
                            <a class="nav-link" href="#prohibited">8. Prohibited Activities</a>
                            <a class="nav-link" href="#liability">9. Limitation of Liability</a>
                            <a class="nav-link" href="#changes">10. Changes to Terms</a>
                            <a class="nav-link" href="#contact">11. Contact Information</a>
                        </nav>
                    </div>
                </div>

                <!-- Help Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-question-circle fa-3x text-info mb-3"></i>
                        <h5 class="fw-bold mb-3">Need Help?</h5>
                        <p class="text-muted mb-3">Have questions about our terms or need clarification?</p>
                        <a href="mailto:legal@spinandwin.ng" class="btn btn-info">
                            <i class="fas fa-envelope me-2"></i>
                            Contact Legal Team
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .nav-link {
        color: #6c757d;
        padding: 8px 0;
        border-bottom: 1px solid #f8f9fa;
        transition: all 0.3s ease;
    }
    
    .nav-link:hover {
        color: #007bff;
        padding-left: 10px;
    }
    
    section {
        scroll-margin-top: 100px;
    }
    
    .table th {
        background-color: #007bff;
        color: white;
        border-color: #007bff;
    }
</style>
@endpush

@push('scripts')
<script>
    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>
@endpush
@endsection