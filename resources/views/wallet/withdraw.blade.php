@extends('layouts.app')

@section('title', 'Withdraw Money - Spin and Win')
@section('description', 'Withdraw your winnings securely to your bank account.')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="text-center">
                <h1 class="display-6 fw-bold mb-2">💸 Withdraw Money</h1>
                <p class="text-muted">Cash out your winnings securely</p>
            </div>
        </div>
    </div>

    <!-- Current Balance -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-success d-flex align-items-center">
                <i class="fas fa-wallet fa-2x me-3"></i>
                <div>
                    <h5 class="mb-1">Available for Withdrawal</h5>
                    <p class="mb-0">
                        <strong>₦{{ number_format(Auth::user()->wallet->balance, 2) }}</strong>
                        <small class="text-muted ms-2">(Bonus balance cannot be withdrawn)</small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <!-- Withdrawal Form -->
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-warning text-white text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-money-bill-wave me-2"></i>
                        Request Withdrawal
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form id="withdrawal-form">
                        @csrf
                        
                        <!-- Amount Input -->
                        <div class="mb-4">
                            <label for="amount" class="form-label fw-bold">Amount to Withdraw</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">₦</span>
                                <input type="number" 
                                       class="form-control" 
                                       id="amount" 
                                       name="amount" 
                                       min="500" 
                                       max="{{ Auth::user()->wallet->balance }}" 
                                       step="50" 
                                       placeholder="Enter amount"
                                       required>
                            </div>
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Minimum: ₦500 | Maximum: ₦{{ number_format(Auth::user()->wallet->balance, 2) }}
                            </div>
                        </div>

                        <!-- Quick Amount Buttons -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Quick Select</label>
                            <div class="row g-2">
                                @php
                                    $quickAmounts = [500, 1000, 2000, 5000, 10000];
                                    $userBalance = Auth::user()->wallet->balance;
                                @endphp
                                @foreach($quickAmounts as $quickAmount)
                                    @if($quickAmount <= $userBalance)
                                        <div class="col-6 col-md-4">
                                            <button type="button" class="btn btn-outline-warning w-100 quick-amount" data-amount="{{ $quickAmount }}">₦{{ number_format($quickAmount) }}</button>
                                        </div>
                                    @endif
                                @endforeach
                                @if($userBalance > 10000)
                                    <div class="col-6 col-md-4">
                                        <button type="button" class="btn btn-outline-warning w-100 quick-amount" data-amount="{{ $userBalance }}">All (₦{{ number_format($userBalance) }})</button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Bank Details -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Bank Details</label>
                            
                            <div class="mb-3">
                                <label for="bank_name" class="form-label">Bank Name</label>
                                <select class="form-select" id="bank_name" name="bank_name" required>
                                    <option value="">Select your bank</option>
                                    <option value="Access Bank">Access Bank</option>
                                    <option value="Citibank">Citibank</option>
                                    <option value="Diamond Bank">Diamond Bank</option>
                                    <option value="Ecobank">Ecobank</option>
                                    <option value="Fidelity Bank">Fidelity Bank</option>
                                    <option value="First Bank">First Bank</option>
                                    <option value="First City Monument Bank">First City Monument Bank (FCMB)</option>
                                    <option value="Guaranty Trust Bank">Guaranty Trust Bank (GTB)</option>
                                    <option value="Heritage Bank">Heritage Bank</option>
                                    <option value="Keystone Bank">Keystone Bank</option>
                                    <option value="Polaris Bank">Polaris Bank</option>
                                    <option value="Providus Bank">Providus Bank</option>
                                    <option value="Stanbic IBTC">Stanbic IBTC</option>
                                    <option value="Standard Chartered">Standard Chartered</option>
                                    <option value="Sterling Bank">Sterling Bank</option>
                                    <option value="Union Bank">Union Bank</option>
                                    <option value="United Bank for Africa">United Bank for Africa (UBA)</option>
                                    <option value="Unity Bank">Unity Bank</option>
                                    <option value="Wema Bank">Wema Bank</option>
                                    <option value="Zenith Bank">Zenith Bank</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="account_number" class="form-label">Account Number</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="account_number" 
                                       name="account_number" 
                                       placeholder="Enter your account number"
                                       pattern="[0-9]{10}"
                                       maxlength="10"
                                       required>
                                <div class="form-text">Enter your 10-digit account number</div>
                            </div>

                            <div class="mb-3">
                                <label for="account_name" class="form-label">Account Name</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="account_name" 
                                       name="account_name" 
                                       placeholder="Account holder name"
                                       required>
                                <div class="form-text">Must match your bank account name exactly</div>
                            </div>
                        </div>

                        <!-- Withdrawal Notice -->
                        <div class="alert alert-warning">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-clock fa-2x text-warning me-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Processing Time</h6>
                                    <p class="mb-0 small">
                                        Withdrawals are processed within 24 hours on business days. 
                                        You'll receive an email confirmation once processed.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning btn-lg" id="withdraw-btn">
                                <i class="fas fa-paper-plane me-2"></i>
                                Request Withdrawal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Withdrawal Info -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0 fw-bold">ℹ️ Withdrawal Info</h5>
                </div>
                <div class="card-body">
                    <div class="info-item d-flex align-items-start mb-3">
                        <i class="fas fa-clock text-primary fa-lg me-3 mt-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Processing Time</h6>
                            <p class="text-muted small mb-0">24 hours on business days</p>
                        </div>
                    </div>
                    <div class="info-item d-flex align-items-start mb-3">
                        <i class="fas fa-money-bill-wave text-success fa-lg me-3 mt-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Minimum Amount</h6>
                            <p class="text-muted small mb-0">₦500 minimum withdrawal</p>
                        </div>
                    </div>
                    <div class="info-item d-flex align-items-start mb-3">
                        <i class="fas fa-shield-alt text-warning fa-lg me-3 mt-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Security</h6>
                            <p class="text-muted small mb-0">All withdrawals are verified</p>
                        </div>
                    </div>
                    <div class="info-item d-flex align-items-start">
                        <i class="fas fa-ban text-danger fa-lg me-3 mt-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1">No Fees</h6>
                            <p class="text-muted small mb-0">We don't charge withdrawal fees</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Withdrawals -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0 fw-bold">📋 Recent Withdrawals</h5>
                </div>
                <div class="card-body">
                    @php
                        $recentWithdrawals = Auth::user()->transactions()
                            ->where('type', 'withdrawal')
                            ->latest()
                            ->take(5)
                            ->get();
                    @endphp
                    
                    @if($recentWithdrawals->count() > 0)
                        @foreach($recentWithdrawals as $withdrawal)
                            <div class="withdrawal-item d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <span class="fw-bold">₦{{ number_format($withdrawal->amount, 2) }}</span>
                                    <small class="d-block text-muted">{{ $withdrawal->created_at->format('M j, Y') }}</small>
                                </div>
                                <span class="badge bg-{{ $withdrawal->status === 'completed' ? 'success' : ($withdrawal->status === 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($withdrawal->status) }}
                                </span>
                            </div>
                            @if(!$loop->last)
                                <hr class="my-2">
                            @endif
                        @endforeach
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-history fa-2x text-muted mb-2"></i>
                            <p class="text-muted small mb-0">No withdrawals yet</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .quick-amount {
        transition: all 0.3s ease;
    }
    
    .quick-amount:hover {
        transform: translateY(-2px);
    }
    
    .quick-amount.active {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #000;
    }
    
    .info-item {
        transition: all 0.3s ease;
    }
    
    .info-item:hover {
        transform: translateX(5px);
    }
    
    .withdrawal-item {
        padding: 10px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .withdrawal-item:hover {
        background-color: rgba(255, 193, 7, 0.1);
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
    
    // Account number validation
    $('#account_number').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10);
        }
    });
    
    // Form submission
    $('#withdrawal-form').on('submit', function(e) {
        e.preventDefault();
        
        const btn = $('#withdraw-btn');
        const originalText = btn.html();
        const amount = $('#amount').val();
        const userBalance = {{ Auth::user()->wallet->balance }};
        
        // Validation
        if (!amount || amount < 500 || amount > userBalance) {
            alert('Please enter a valid amount between ₦500 and ₦' + userBalance.toLocaleString());
            return;
        }
        
        // Show loading state
        btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Processing...');
        btn.prop('disabled', true);
        
        // Send AJAX request
        $.ajax({
            url: '{{ route("wallet.process-withdrawal") }}',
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
                    
                    // Redirect after 3 seconds
                    setTimeout(function() {
                        window.location.href = response.redirect;
                    }, 3000);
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