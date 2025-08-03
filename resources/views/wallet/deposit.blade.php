@extends('layouts.app')

@section('title', 'Add Money - Spin and Win')
@section('description', 'Add money to your wallet securely and start playing immediately.')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="text-center">
                <h1 class="display-6 fw-bold mb-2">💳 Add Money</h1>
                <p class="text-muted">Add funds to your wallet securely</p>
            </div>
        </div>
    </div>

    <!-- Current Balance -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-info d-flex align-items-center">
                <i class="fas fa-wallet fa-2x me-3"></i>
                <div>
                    <h5 class="mb-1">Current Balance</h5>
                    <p class="mb-0">
                        <strong>₦{{ number_format(Auth::user()->wallet->total_balance, 2) }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <!-- Deposit Form -->
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>
                        Deposit Funds
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form id="deposit-form">
                        @csrf
                        
                        <!-- Amount Input -->
                        <div class="mb-4">
                            <label for="amount" class="form-label fw-bold">Amount to Deposit</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">₦</span>
                                <input type="number" 
                                       class="form-control" 
                                       id="amount" 
                                       name="amount" 
                                       min="100" 
                                       max="100000" 
                                       step="50" 
                                       placeholder="Enter amount"
                                       required>
                            </div>
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Minimum: ₦100 | Maximum: ₦100,000
                            </div>
                        </div>

                        <!-- Quick Amount Buttons -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Quick Select</label>
                            <div class="row g-2">
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-primary w-100 quick-amount" data-amount="500">₦500</button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-primary w-100 quick-amount" data-amount="1000">₦1,000</button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-primary w-100 quick-amount" data-amount="2000">₦2,000</button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-primary w-100 quick-amount" data-amount="5000">₦5,000</button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-primary w-100 quick-amount" data-amount="10000">₦10,000</button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-primary w-100 quick-amount" data-amount="20000">₦20,000</button>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Payment Method</label>
                            <div class="payment-methods">
                                <div class="form-check payment-option">
                                    <input class="form-check-input" type="radio" name="payment_method" id="card" value="card" checked>
                                    <label class="form-check-label w-100" for="card">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-credit-card fa-2x text-primary me-3"></i>
                                            <div>
                                                <strong>Debit/Credit Card</strong>
                                                <small class="d-block text-muted">Visa, Mastercard, Verve</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <div class="form-check payment-option">
                                    <input class="form-check-input" type="radio" name="payment_method" id="bank" value="bank">
                                    <label class="form-check-label w-100" for="bank">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-university fa-2x text-success me-3"></i>
                                            <div>
                                                <strong>Bank Transfer</strong>
                                                <small class="d-block text-muted">Direct bank transfer</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <div class="form-check payment-option">
                                    <input class="form-check-input" type="radio" name="payment_method" id="ussd" value="ussd">
                                    <label class="form-check-label w-100" for="ussd">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-mobile-alt fa-2x text-warning me-3"></i>
                                            <div>
                                                <strong>USSD</strong>
                                                <small class="d-block text-muted">*737# and other USSD codes</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Security Notice -->
                        <div class="alert alert-light border">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-shield-alt fa-2x text-success me-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Secure Payment</h6>
                                    <p class="mb-0 small text-muted">
                                        Your payment is processed securely through Paystack. 
                                        We never store your card details.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg" id="deposit-btn">
                                <i class="fas fa-lock me-2"></i>
                                Proceed to Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Benefits -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0 fw-bold">✨ Why Add Money?</h5>
                </div>
                <div class="card-body">
                    <div class="benefit-item d-flex align-items-start mb-3">
                        <i class="fas fa-bolt text-warning fa-lg me-3 mt-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Instant Deposits</h6>
                            <p class="text-muted small mb-0">Funds are added to your wallet immediately</p>
                        </div>
                    </div>
                    <div class="benefit-item d-flex align-items-start mb-3">
                        <i class="fas fa-shield-alt text-success fa-lg me-3 mt-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1">100% Secure</h6>
                            <p class="text-muted small mb-0">Bank-level security for all transactions</p>
                        </div>
                    </div>
                    <div class="benefit-item d-flex align-items-start mb-3">
                        <i class="fas fa-coins text-primary fa-lg me-3 mt-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Start Playing</h6>
                            <p class="text-muted small mb-0">Join games and win real cash prizes</p>
                        </div>
                    </div>
                    <div class="benefit-item d-flex align-items-start">
                        <i class="fas fa-headset text-info fa-lg me-3 mt-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1">24/7 Support</h6>
                            <p class="text-muted small mb-0">Get help whenever you need it</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0 fw-bold">❓ Frequently Asked</h5>
                </div>
                <div class="card-body">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item border-0 mb-2">
                            <h6 class="accordion-header">
                                <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    How long does it take?
                                </button>
                            </h6>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small">
                                    Deposits are processed instantly. Your wallet will be credited immediately after successful payment.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 mb-2">
                            <h6 class="accordion-header">
                                <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Are there any fees?
                                </button>
                            </h6>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small">
                                    No hidden fees! You pay exactly what you deposit. Payment gateway charges may apply.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0">
                            <h6 class="accordion-header">
                                <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Is it safe?
                                </button>
                            </h6>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small">
                                    Yes! We use industry-standard encryption and trusted payment processors to keep your money safe.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .payment-option {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 10px;
        transition: all 0.3s ease;
    }
    
    .payment-option:hover {
        border-color: #007bff;
        background-color: rgba(0, 123, 255, 0.05);
    }
    
    .payment-option input[type="radio"]:checked + label {
        color: #007bff;
    }
    
    .payment-option input[type="radio"]:checked {
        border-color: #007bff;
    }
    
    .quick-amount {
        transition: all 0.3s ease;
    }
    
    .quick-amount:hover {
        transform: translateY(-2px);
    }
    
    .quick-amount.active {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
    }
    
    .benefit-item {
        transition: all 0.3s ease;
    }
    
    .benefit-item:hover {
        transform: translateX(5px);
    }
</style>
@endpush

@push('scripts')
<script>
    // Quick amount selection
    $('.quick-amount').on('click', function() {
        const amount = $(this).data('amount');
        $('#amount').val(amount);
        
        // Update active state
        $('.quick-amount').removeClass('active');
        $(this).addClass('active');
    });
    
    // Form submission
    $('#deposit-form').on('submit', function(e) {
        e.preventDefault();
        
        const btn = $('#deposit-btn');
        const originalText = btn.html();
        const amount = $('#amount').val();
        
        // Validation
        if (!amount || amount < 100 || amount > 100000) {
            alert('Please enter a valid amount between ₦100 and ₦100,000');
            return;
        }
        
        // Show loading state
        btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Processing...');
        btn.prop('disabled', true);
        
        // Send AJAX request
        $.ajax({
            url: '{{ route("wallet.process-deposit") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    // Show success message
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
</script>
@endpush
@endsection