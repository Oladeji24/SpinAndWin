@extends('layouts.app')

@section('title', 'Transaction History - Spin and Win')
@section('description', 'View your complete transaction history including deposits, withdrawals, stakes, and winnings.')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="display-6 fw-bold mb-2">💳 Transaction History</h1>
                    <p class="text-muted mb-0">Track all your financial activities</p>
                </div>
                <div>
                    <a href="{{ route('wallet.index') }}" class="btn btn-outline-primary me-2">
                        <i class="fas fa-wallet me-2"></i>
                        My Wallet
                    </a>
                    <div class="btn-group">
                        <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fas fa-plus me-2"></i>
                            Quick Actions
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('wallet.deposit') }}">
                                <i class="fas fa-plus-circle me-2"></i>Add Money
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('wallet.withdraw') }}">
                                <i class="fas fa-money-bill-wave me-2"></i>Withdraw
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('games.stake') }}">
                                <i class="fas fa-coins me-2"></i>Place Stake
                            </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-arrow-down fa-2x text-success mb-3"></i>
                    <h3 class="fw-bold text-success mb-1">₦{{ number_format($summary['total_deposits'], 2) }}</h3>
                    <p class="text-muted mb-0">Total Deposits</p>
                    <small class="text-muted">{{ $summary['deposit_count'] }} transactions</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-arrow-up fa-2x text-warning mb-3"></i>
                    <h3 class="fw-bold text-warning mb-1">₦{{ number_format($summary['total_withdrawals'], 2) }}</h3>
                    <p class="text-muted mb-0">Total Withdrawals</p>
                    <small class="text-muted">{{ $summary['withdrawal_count'] }} transactions</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-coins fa-2x text-primary mb-3"></i>
                    <h3 class="fw-bold text-primary mb-1">₦{{ number_format($summary['total_stakes'], 2) }}</h3>
                    <p class="text-muted mb-0">Total Stakes</p>
                    <small class="text-muted">{{ $summary['stake_count'] }} games</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-trophy fa-2x text-info mb-3"></i>
                    <h3 class="fw-bold text-info mb-1">₦{{ number_format($summary['total_winnings'], 2) }}</h3>
                    <p class="text-muted mb-0">Total Winnings</p>
                    <small class="text-muted">{{ $summary['winning_count'] }} wins</small>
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
                        <div class="col-md-2">
                            <label for="type" class="form-label">Type</label>
                            <select class="form-select" id="type" name="type">
                                <option value="">All Types</option>
                                <option value="deposit" {{ request('type') == 'deposit' ? 'selected' : '' }}>Deposits</option>
                                <option value="withdrawal" {{ request('type') == 'withdrawal' ? 'selected' : '' }}>Withdrawals</option>
                                <option value="stake" {{ request('type') == 'stake' ? 'selected' : '' }}>Stakes</option>
                                <option value="winning" {{ request('type') == 'winning' ? 'selected' : '' }}>Winnings</option>
                                <option value="bonus" {{ request('type') == 'bonus' ? 'selected' : '' }}>Bonuses</option>
                                <option value="refund" {{ request('type') == 'refund' ? 'selected' : '' }}>Refunds</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">All Status</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="date_from" class="form-label">From Date</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="date_to" class="form-label">To Date</label>
                            <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="amount_min" class="form-label">Min Amount</label>
                            <input type="number" class="form-control" id="amount_min" name="amount_min" placeholder="₦0" value="{{ request('amount_min') }}">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-2"></i>
                                Filter
                            </button>
                        </div>
                    </form>
                    @if(request()->hasAny(['type', 'status', 'date_from', 'date_to', 'amount_min']))
                        <div class="mt-3">
                            <a href="{{ route('wallet.transactions') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-times me-2"></i>
                                Clear Filters
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">💰 Your Transactions</h5>
                    <div class="d-flex align-items-center">
                        <span class="text-muted me-3">{{ $transactions->total() }} total transactions</span>
                        <button class="btn btn-outline-primary btn-sm" onclick="exportTransactions()">
                            <i class="fas fa-download me-2"></i>
                            Export
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($transactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Transaction ID</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Description</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transactions as $transaction)
                                        <tr>
                                            <td>
                                                <span class="fw-bold text-muted">#{{ $transaction->reference }}</span>
                                            </td>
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
                                                @if($transaction->metadata && isset($transaction->metadata['game_id']))
                                                    <small class="d-block text-info">Game #{{ $transaction->metadata['game_id'] }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <div>
                                                    <span class="fw-bold">{{ $transaction->created_at->format('M j, Y') }}</span>
                                                    <small class="d-block text-muted">{{ $transaction->created_at->format('g:i A') }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary view-transaction" 
                                                        data-transaction-id="{{ $transaction->id }}"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#transactionDetailsModal">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($transactions->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $transactions->appends(request()->query())->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-receipt fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No transactions found</h4>
                            <p class="text-muted mb-4">
                                @if(request()->hasAny(['type', 'status', 'date_from', 'date_to', 'amount_min']))
                                    Try adjusting your filters to see more results.
                                @else
                                    Start by adding money to your wallet or placing a stake.
                                @endif
                            </p>
                            @if(!request()->hasAny(['type', 'status', 'date_from', 'date_to', 'amount_min']))
                                <a href="{{ route('wallet.deposit') }}" class="btn btn-success btn-lg me-3">
                                    <i class="fas fa-plus-circle me-2"></i>
                                    Add Money
                                </a>
                                <a href="{{ route('games.stake') }}" class="btn btn-primary btn-lg">
                                    <i class="fas fa-coins me-2"></i>
                                    Place Stake
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transaction Details Modal -->
<div class="modal fade" id="transactionDetailsModal" tabindex="-1" aria-labelledby="transactionDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transactionDetailsModalLabel">
                    <i class="fas fa-receipt me-2"></i>
                    Transaction Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="transactionDetailsContent">
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                    <p class="mt-2">Loading transaction details...</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .table th {
        border-top: none;
        font-weight: 600;
        color: #495057;
        background-color: #f8f9fa;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .table tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
    
    .badge {
        font-size: 0.75rem;
    }
    
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
</style>
@endpush

@push('scripts')
<script>
    // Transaction details modal
    $('.view-transaction').on('click', function() {
        const transactionId = $(this).data('transaction-id');
        
        // Load transaction details via AJAX
        $.ajax({
            url: '{{ route("wallet.transaction-details", ":id") }}'.replace(':id', transactionId),
            method: 'GET',
            success: function(response) {
                $('#transactionDetailsContent').html(response);
            },
            error: function() {
                $('#transactionDetailsContent').html(`
                    <div class="text-center py-4">
                        <i class="fas fa-exclamation-triangle fa-2x text-danger mb-3"></i>
                        <p class="text-danger">Failed to load transaction details. Please try again.</p>
                    </div>
                `);
            }
        });
    });
    
    // Export transactions
    function exportTransactions() {
        const params = new URLSearchParams(window.location.search);
        params.set('export', 'csv');
        window.location.href = '{{ route("wallet.transactions") }}?' + params.toString();
    }
    
    // Auto-refresh pending transactions every 30 seconds
    setInterval(function() {
        const hasPendingTransactions = $('.badge:contains("Pending")').length > 0;
        if (hasPendingTransactions) {
            location.reload();
        }
    }, 30000);
    
    // Set max date to today for date inputs
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date_from').setAttribute('max', today);
    document.getElementById('date_to').setAttribute('max', today);
    
    // Validate date range
    $('#date_from, #date_to').on('change', function() {
        const fromDate = $('#date_from').val();
        const toDate = $('#date_to').val();
        
        if (fromDate && toDate && fromDate > toDate) {
            alert('From date cannot be later than To date');
            $(this).val('');
        }
    });
</script>
@endpush
@endsection