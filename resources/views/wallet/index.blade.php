@extends('layouts.app')

@section('title', 'My Wallet - Spin and Win')
@section('description', 'Manage your wallet, view balance, deposit funds, and withdraw winnings.')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="display-6 fw-bold mb-2">💰 My Wallet</h1>
                    <p class="text-muted mb-0">Manage your funds and transactions</p>
                </div>
                <div>
                    <a href="{{ route('wallet.deposit') }}" class="btn btn-success me-2">
                        <i class="fas fa-plus-circle me-1"></i>
                        Add Money
                    </a>
                    <a href="{{ route('wallet.withdraw') }}" class="btn btn-warning">
                        <i class="fas fa-money-bill-wave me-1"></i>
                        Withdraw
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Wallet Balance Cards -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 balance-card">
                <div class="card-body text-center text-white">
                    <i class="fas fa-wallet fa-3x mb-3"></i>
                    <h3 class="fw-bold mb-1">₦{{ number_format($walletSummary['total_balance'], 2) }}</h3>
                    <p class="mb-0 opacity-75">Total Balance</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-coins fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold text-primary mb-1">₦{{ number_format($walletSummary['balance'], 2) }}</h3>
                    <p class="text-muted mb-0">Main Balance</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-gift fa-3x text-warning mb-3"></i>
                    <h3 class="fw-bold text-warning mb-1">₦{{ number_format($walletSummary['bonus_balance'], 2) }}</h3>
                    <p class="text-muted mb-0">Bonus Balance</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-3x text-info mb-3"></i>
                    <h3 class="fw-bold text-info mb-1">₦{{ number_format($walletSummary['pending_withdrawals'], 2) }}</h3>
                    <p class="text-muted mb-0">Pending Withdrawals</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Wallet Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-arrow-down fa-2x text-success mb-3"></i>
                    <h4 class="fw-bold text-success mb-1">₦{{ number_format($walletSummary['total_deposited'], 2) }}</h4>
                    <p class="text-muted mb-0">Total Deposited</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-arrow-up fa-2x text-warning mb-3"></i>
                    <h4 class="fw-bold text-warning mb-1">₦{{ number_format($walletSummary['total_withdrawn'], 2) }}</h4>
                    <p class="text-muted mb-0">Total Withdrawn</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-trophy fa-2x text-danger mb-3"></i>
                    <h4 class="fw-bold text-danger mb-1">₦{{ number_format($walletSummary['total_winnings'], 2) }}</h4>
                    <p class="text-muted mb-0">Total Winnings</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0 fw-bold">⚡ Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('wallet.deposit') }}" class="btn btn-success w-100 py-3">
                                <i class="fas fa-plus-circle fa-2x d-block mb-2"></i>
                                <strong>Add Money</strong>
                                <small class="d-block">Deposit funds to your wallet</small>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('wallet.withdraw') }}" class="btn btn-warning w-100 py-3">
                                <i class="fas fa-money-bill-wave fa-2x d-block mb-2"></i>
                                <strong>Withdraw</strong>
                                <small class="d-block">Cash out your winnings</small>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('games.stake') }}" class="btn btn-primary w-100 py-3">
                                <i class="fas fa-coins fa-2x d-block mb-2"></i>
                                <strong>Place Stake</strong>
                                <small class="d-block">Join a game and win</small>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('wallet.transactions') }}" class="btn btn-info w-100 py-3">
                                <i class="fas fa-list fa-2x d-block mb-2"></i>
                                <strong>Transactions</strong>
                                <small class="d-block">View transaction history</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">📊 Recent Transactions</h5>
                    <a href="{{ route('wallet.transactions') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    @if($walletSummary['recent_transactions']->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Description</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($walletSummary['recent_transactions'] as $transaction)
                                        <tr>
                                            <td>
                                                <span class="badge bg-{{ $transaction->type_badge_color }}">
                                                    <i class="fas fa-{{ $transaction->type === 'deposit' ? 'arrow-down' : ($transaction->type === 'withdrawal' ? 'arrow-up' : ($transaction->type === 'stake' ? 'coins' : ($transaction->type === 'winning' ? 'trophy' : 'gift'))) }} me-1"></i>
                                                    {{ ucfirst($transaction->type) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="fw-bold {{ in_array($transaction->type, ['deposit', 'winning', 'bonus', 'refund']) ? 'text-success' : 'text-danger' }}">
                                                    {{ in_array($transaction->type, ['deposit', 'winning', 'bonus', 'refund']) ? '+' : '-' }}{{ $transaction->formatted_amount }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $transaction->status === 'completed' ? 'success' : ($transaction->status === 'pending' ? 'warning' : 'danger') }}">
                                                    {{ ucfirst($transaction->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $transaction->description }}</span>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $transaction->created_at->diffForHumans() }}</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">No transactions yet</h6>
                            <p class="text-muted">Your transaction history will appear here</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .balance-card {
        background: var(--gradient-success);
    }
    
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
    
    .btn {
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-1px);
    }
</style>
@endpush

@push('scripts')
<script>
    // Auto-refresh balance every 30 seconds
    setInterval(function() {
        fetch('{{ route("wallet.balance") }}')
            .then(response => response.json())
            .then(data => {
                // Update balance displays if needed
                console.log('Balance updated:', data);
            })
            .catch(error => console.log('Error updating balance:', error));
    }, 30000);
</script>
@endpush
@endsection