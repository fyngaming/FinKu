<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $query = $user->transactions()->with(['account', 'category', 'detail']);

        if ($request->filled('month')) {
            $query->whereMonth('date', date('m', strtotime($request->month)))
                  ->whereYear('date', date('Y', strtotime($request->month)));
        }

        $transactions = $query->latest('date')->get();

        // Dompet Biasa
        $walletTransactions = $transactions->filter(fn($t) => $t->account->type !== 'savings');
        $totalWalletIncome = $walletTransactions->where('type', 'income')->sum('amount');
        $totalWalletExpense = $walletTransactions->where('type', 'expense')->sum('amount');
        $walletBalance = $totalWalletIncome - $totalWalletExpense;

        // Tabungan
        $savingsTransactions = $transactions->filter(fn($t) => $t->account->type === 'savings');
        $totalSavingsIncome = $savingsTransactions->where('type', 'income')->sum('amount');
        $totalSavingsExpense = $savingsTransactions->where('type', 'expense')->sum('amount');
        $savingsBalance = $totalSavingsIncome - $totalSavingsExpense;

        return view('reports.index', compact(
            'transactions', 
            'totalWalletIncome', 'totalWalletExpense', 'walletBalance',
            'totalSavingsIncome', 'totalSavingsExpense', 'savingsBalance'
        ));
    }
}
