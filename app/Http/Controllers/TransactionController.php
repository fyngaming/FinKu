<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class TransactionController extends Controller
{
    /**
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $query = $user->transactions()->with(['account', 'category', 'detail']);

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $transactions = $query->latest('date')->paginate(15)->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    /**
     * @return \Illuminate\View\View
     */
    public function create()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        // Hanya tampilkan akun yang tidak terkunci untuk transaksi pengeluaran biasa
        // Atau biarkan semua tapi nanti divalidasi di store
        $accounts = $user->accounts()->get();
        $categories = Category::all();
        return view('transactions.create', compact('accounts', 'categories'));
    }

    /**
     * @return \Illuminate\View\View
     */
    public function createSelection()
    {
        return view('transactions.type_selection');
    }

    /**
     * @return \Illuminate\View\View
     */
    public function createSavings()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $wishlists = $user->wishlists()->whereNotNull('account_id')->get();
        return view('transactions.create_savings', compact('wishlists'));
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'account_id'  => 'required|exists:accounts,id',
            'category_id' => 'required|exists:categories,id',
            'wishlist_id' => 'nullable|exists:wishlists,id',
            'type'        => 'required|in:income,expense',
            'amount'      => 'required|numeric|min:1',
            'date'        => 'required|date',
            'description' => 'nullable|string',
        ]);

        $account = Account::findOrFail($request->account_id);
        abort_if($account->user_id !== Auth::id(), 403);

        // Validasi: Akun terkunci tidak boleh melakukan pengeluaran
        if ($account->is_locked && $request->type === 'expense') {
            return back()->withErrors(['account_id' => 'Akun ini sedang terkunci untuk penarikan/pengeluaran.'])->withInput();
        }

        DB::transaction(function () use ($request, $account) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $transaction = $user->transactions()->create($request->only(
                'account_id', 'category_id', 'wishlist_id', 'type', 'amount', 'date'
            ));

            $transaction->detail()->create(['description' => $request->description]);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    /**
     * @return \Illuminate\View\View
     */
    public function edit(Transaction $transaction)
    {
        abort_if($transaction->user_id !== Auth::id(), 403);
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $accounts = $user->accounts()->get();
        $categories = Category::all();
        return view('transactions.edit', compact('transaction', 'accounts', 'categories'));
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Transaction $transaction)
    {
        abort_if($transaction->user_id !== Auth::id(), 403);

        $request->validate([
            'account_id'  => 'required|exists:accounts,id',
            'category_id' => 'required|exists:categories,id',
            'type'        => 'required|in:income,expense',
            'amount'      => 'required|numeric|min:1',
            'date'        => 'required|date',
            'description' => 'nullable|string',
        ]);

        $newAccount = Account::findOrFail($request->account_id);
        abort_if($newAccount->user_id !== Auth::id(), 403);

        DB::transaction(function () use ($request, $transaction, $newAccount) {


            $transaction->update($request->only('account_id', 'category_id', 'type', 'amount', 'date'));
            $transaction->detail()->updateOrCreate(
                ['transaction_id' => $transaction->id],
                ['description' => $request->description]
            );
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Transaction $transaction)
    {
        abort_if($transaction->user_id !== Auth::id(), 403);

        DB::transaction(function () use ($transaction) {

            $transaction->delete();
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Mengekspor semua data transaksi user ke Google Sheets.
     */
    public function exportToGoogleSheets()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $googleSheetUrl = env('GOOGLE_SHEET_WEBAPP_URL');

        if (!$googleSheetUrl) {
            return back()->withErrors(['error' => 'URL Google Sheets belum dikonfigurasi di .env']);
        }

        $transactions = $user->transactions()
            ->with(['account', 'category', 'detail'])
            ->latest('date')
            ->get();

        $data = [
            'action' => 'export',
            'user'   => $user->name,
            'transactions' => $transactions->map(function ($t) {
                return [
                    'id'          => $t->id,
                    'date'        => $t->date->format('Y-m-d'),
                    'account'     => $t->account->name,
                    'category'    => $t->category->name,
                    'amount'      => $t->amount,
                    'type'        => $t->type,
                    'description' => $t->detail?->description ?? '-',
                ];
            })
        ];

        try {
            $response = Http::post($googleSheetUrl, $data);
            
            if ($response->successful()) {
                $sheetUrl = $response->body();
                return redirect()->away($sheetUrl);
            }

            return back()->withErrors(['error' => 'Gagal terhubung ke Google Sheets: ' . $response->body()]);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}
