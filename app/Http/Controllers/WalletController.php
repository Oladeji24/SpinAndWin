<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\WalletService;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
        $this->middleware('auth');
    }

    /**
     * Display wallet dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $walletSummary = $this->walletService->getWalletSummary($user);
        
        return view('wallet.index', compact('walletSummary'));
    }

    /**
     * Display deposit page.
     */
    public function deposit()
    {
        return view('wallet.deposit');
    }

    /**
     * Process deposit request.
     */
    public function processDeposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100|max:100000',
        ]);

        try {
            $user = Auth::user();
            $amount = $request->amount;
            
            // In a real application, you would integrate with Paystack/Flutterwave here
            // For now, we'll simulate a successful payment
            $paymentReference = 'PAY_' . strtoupper(uniqid());
            
            $transaction = $this->walletService->deposit($user, $amount, $paymentReference, [
                'payment_method' => 'card',
                'gateway' => 'paystack',
            ]);
            
            return response()->json([
                'success' => true,
                'message' => "Successfully deposited ₦" . number_format($amount, 2),
                'transaction' => $transaction,
                'redirect' => route('wallet.index'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Display withdrawal page.
     */
    public function withdraw()
    {
        $user = Auth::user();
        $walletSummary = $this->walletService->getWalletSummary($user);
        
        return view('wallet.withdraw', compact('walletSummary'));
    }

    /**
     * Process withdrawal request.
     */
    public function processWithdrawal(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:500|max:50000',
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:20',
            'account_name' => 'required|string|max:255',
        ]);

        try {
            $user = Auth::user();
            $amount = $request->amount;
            
            $transaction = $this->walletService->withdraw($user, $amount, [
                'bank_name' => $request->bank_name,
                'account_number' => $request->account_number,
                'account_name' => $request->account_name,
            ]);
            
            return response()->json([
                'success' => true,
                'message' => "Withdrawal request submitted successfully. It will be processed within 24 hours.",
                'transaction' => $transaction,
                'redirect' => route('wallet.index'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Display transaction history.
     */
    public function transactions(Request $request)
    {
        $user = Auth::user();
        $type = $request->get('type');
        
        $transactions = $this->walletService->getTransactionHistory($user, 100, $type);
        
        return view('wallet.transactions', compact('transactions', 'type'));
    }

    /**
     * Get wallet balance (AJAX).
     */
    public function getBalance()
    {
        $user = Auth::user();
        $wallet = $user->wallet;
        
        return response()->json([
            'balance' => $wallet->balance,
            'bonus_balance' => $wallet->bonus_balance,
            'total_balance' => $wallet->total_balance,
            'formatted_balance' => '₦' . number_format($wallet->total_balance, 2),
        ]);
    }
}
