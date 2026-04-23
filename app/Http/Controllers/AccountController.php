<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    /**
     * @return \Illuminate\View\View
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $accounts = $user->accounts()->where('type', '!=', 'savings')->latest()->get();
        return view('accounts.index', compact('accounts'));
    }

    /**
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $types = Account::TYPES;
        return view('accounts.create', compact('types'));
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'type'    => 'required|in:cash,bank,e_wallet,credit_card,savings',
            'icon'    => 'nullable|string|max:10',
            'is_locked' => 'nullable|boolean',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->accounts()->create([
            'name'      => $request->name,
            'type'      => $request->type,
            'icon'      => $request->icon,
            'balance'   => 0,
            'is_locked' => $request->type === 'savings' || $request->is_locked,
        ]);

        return redirect()->route('accounts.index')->with('success', 'Dompet berhasil ditambahkan.');
    }

    /**
     * @return \Illuminate\View\View
     */
    public function edit(Account $account)
    {
        abort_if($account->user_id !== Auth::id(), 403);
        $types = Account::TYPES;
        return view('accounts.edit', compact('account', 'types'));
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Account $account)
    {
        abort_if($account->user_id !== Auth::id(), 403);

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:cash,bank,e_wallet,credit_card,savings',
            'icon' => 'nullable|string|max:10',
        ]);

        // Opsi B: hanya update nama, tipe, dan icon — TIDAK bisa ubah saldo
        $account->update($request->only('name', 'type', 'icon'));

        return redirect()->route('accounts.index')->with('success', 'Dompet berhasil diperbarui.');
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Account $account)
    {
        abort_if($account->user_id !== Auth::id(), 403);
        $account->delete();
        return redirect()->route('accounts.index')->with('success', 'Dompet berhasil dihapus.');
    }

    /**
     * Toggle the lock status of an account.
     */
    public function toggleLock(Account $account)
    {
        abort_if($account->user_id !== Auth::id(), 403);

        $account->update([
            'is_locked' => !$account->is_locked
        ]);

        $status = $account->is_locked ? 'terkunci' : 'terbuka';
        return back()->with('success', "Status dompet {$account->name} sekarang {$status}.");
    }
}
