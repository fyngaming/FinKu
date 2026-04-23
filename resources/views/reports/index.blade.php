<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Keuangan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Filter Bulan --}}
            <div class="bg-white rounded-xl shadow p-4 mb-6">
                <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap gap-3 items-end">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Filter Bulan</label>
                        <input type="month" name="month" value="{{ request('month') }}" class="border-gray-300 rounded-md text-sm shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-indigo-700">Tampilkan</button>
                    <a href="{{ route('reports.index') }}" class="text-sm text-gray-500 hover:underline py-2">Reset</a>
                </form>
            </div>

            {{-- Summary Dompet Biasa --}}
            <div class="mb-6">
                <h3 class="text-sm font-bold text-slate-500 uppercase tracking-widest mb-3 flex items-center gap-2">
                    <span class="w-2 h-2 bg-indigo-500 rounded-full"></span>
                    Ringkasan Dompet Biasa
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-emerald-500">
                        <p class="text-xs text-gray-500 uppercase font-bold mb-1">Total Pemasukan</p>
                        <p class="text-2xl font-bold text-emerald-600">Rp {{ number_format($totalWalletIncome, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-rose-500">
                        <p class="text-xs text-gray-500 uppercase font-bold mb-1">Total Pengeluaran</p>
                        <p class="text-2xl font-bold text-rose-600">Rp {{ number_format($totalWalletExpense, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-indigo-500">
                        <p class="text-xs text-gray-500 uppercase font-bold mb-1">Saldo Akhir Dompet</p>
                        <p class="text-2xl font-bold {{ $walletBalance >= 0 ? 'text-indigo-600' : 'text-rose-600' }}">
                            Rp {{ number_format($walletBalance, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Summary Tabungan --}}
            <div class="mb-8">
                <h3 class="text-sm font-bold text-slate-500 uppercase tracking-widest mb-3 flex items-center gap-2">
                    <span class="w-2 h-2 bg-purple-500 rounded-full"></span>
                    Ringkasan Tabungan (Wishlist)
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-purple-400">
                        <p class="text-xs text-gray-500 uppercase font-bold mb-1">Total Menabung</p>
                        <p class="text-2xl font-bold text-purple-600">Rp {{ number_format($totalSavingsIncome, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-orange-400">
                        <p class="text-xs text-gray-500 uppercase font-bold mb-1">Penarikan Tabungan</p>
                        <p class="text-2xl font-bold text-orange-600">Rp {{ number_format($totalSavingsExpense, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-teal-500">
                        <p class="text-xs text-gray-500 uppercase font-bold mb-1">Saldo Tabungan Saat Ini</p>
                        <p class="text-2xl font-bold text-teal-600">
                            Rp {{ number_format($savingsBalance, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Riwayat Transaksi --}}
            <div class="bg-white rounded-xl shadow">
                <div class="px-6 py-4 border-b">
                    <h3 class="font-semibold text-gray-700">Riwayat Transaksi</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3 text-left">Tanggal</th>
                                <th class="px-6 py-3 text-left">Dompet</th>
                                <th class="px-6 py-3 text-left">Kategori</th>
                                <th class="px-6 py-3 text-left">Deskripsi</th>
                                <th class="px-6 py-3 text-left">Tipe</th>
                                <th class="px-6 py-3 text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($transactions as $t)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3">{{ \Carbon\Carbon::parse($t->date)->format('d/m/Y') }}</td>
                                <td class="px-6 py-3">{{ $t->account->name }}</td>
                                <td class="px-6 py-3">{{ $t->category->name }}</td>
                                <td class="px-6 py-3 text-gray-500">{{ $t->detail?->description ?? '-' }}</td>
                                <td class="px-6 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $t->type === 'income' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $t->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-right font-semibold {{ $t->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $t->type === 'income' ? '+' : '-' }} Rp {{ number_format($t->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">Tidak ada transaksi pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
