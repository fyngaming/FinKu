<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * @return \Illuminate\View\View
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $totalIncome = $user->transactions()
            ->whereHas('account', fn($q) => $q->where('type', '!=', 'savings'))
            ->where('type', 'income')
            ->sum('amount');
        $totalExpense = $user->transactions()
            ->whereHas('account', fn($q) => $q->where('type', '!=', 'savings'))
            ->where('type', 'expense')
            ->sum('amount');
        $initialBalance = $user->accounts()->where('type', '!=', 'savings')->sum('balance');
        $balance = $initialBalance + $totalIncome - $totalExpense;

        $recentTransactions = $user->transactions()
            ->with(['account', 'category', 'detail'])
            ->latest('date')
            ->take(10)
            ->get();

        $wishlists = $user->wishlists()->with('transactions')->latest()->take(3)->get();

        return view('dashboard', compact('totalIncome', 'totalExpense', 'balance', 'recentTransactions', 'wishlists'));
    }
}
