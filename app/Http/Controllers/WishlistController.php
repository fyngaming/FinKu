<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $wishlists = $user->wishlists()->with('transactions')->latest()->get();
        
        // Ringkasan Tabungan Khusus
        $savingsTransactions = $user->transactions()
            ->whereHas('account', fn($q) => $q->where('type', 'savings'))
            ->get();
            
        $totalSavingsIncome = $savingsTransactions->where('type', 'income')->sum('amount');
        $totalSavingsExpense = $savingsTransactions->where('type', 'expense')->sum('amount');
        $totalSavingsBalance = $totalSavingsIncome - $totalSavingsExpense;

        return view('wishlists.index', compact(
            'wishlists', 
            'totalSavingsIncome', 
            'totalSavingsExpense', 
            'totalSavingsBalance'
        ));
    }

    /**
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('wishlists.create');
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_value' => 'required|integer|min:1',
            'duration_unit' => 'required|in:days,weeks,months,years',
            'saving_frequency' => 'required|in:daily,weekly,monthly',
        ]);

        /** @var \App\Models\User $user */
        $user = $request->user();

        \Illuminate\Support\Facades\DB::transaction(function () use ($user, $validated) {
            // 1. Buat Akun Tabungan otomatis untuk wishlist ini
            $account = $user->accounts()->create([
                'name' => 'Tabungan: ' . $validated['item_name'],
                'type' => 'savings',
                'icon' => '🐷',
                'balance' => 0,
                'is_locked' => true,
            ]);

            // 2. Simpan Wishlist dengan referensi account_id
            $validated['account_id'] = $account->id;
            $user->wishlists()->create($validated);
        });

        return redirect()->route('wishlists.index')->with('success', 'Wishlist berhasil ditambahkan!');
    }

    /**
     * @return \Illuminate\View\View
     */
    public function show(Wishlist $wishlist)
    {
        if ($wishlist->user_id !== Auth::id()) {
            abort(403);
        }

        // Ambil data untuk chart (misal: jumlah transaksi per tanggal dalam 30 hari terakhir)
        $chartData = $wishlist->transactions()
            ->where('type', 'income')
            ->selectRaw('DATE(date) as day, COUNT(*) as count')
            ->groupBy('day')
            ->orderBy('day', 'asc')
            ->take(30)
            ->get();

        return view('wishlists.show', compact('wishlist', 'chartData'));
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Wishlist $wishlist)
    {
        if ($wishlist->user_id !== Auth::id()) {
            abort(403);
        }

        $wishlist->delete();

        return redirect()->route('wishlists.index')->with('success', 'Wishlist berhasil dihapus!');
    }
}
