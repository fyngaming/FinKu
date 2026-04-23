<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($errors->has('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative" role="alert">
                    <span class="block sm:inline">{{ $errors->first('error') }}</span>
                </div>
            @endif

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
                    <p class="text-sm text-gray-500">Total Pemasukan</p>
                    <p class="text-2xl font-bold text-green-600">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-6 border-l-4 border-red-500">
                    <p class="text-sm text-gray-500">Total Pengeluaran</p>
                    <p class="text-2xl font-bold text-red-600">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow p-6 border-l-4 border-indigo-500">
                    <p class="text-sm text-gray-500">Saldo Akhir</p>
                    <p class="text-2xl font-bold text-indigo-600">Rp {{ number_format($balance, 0, ',', '.') }}</p>
                </div>
            </div>

            {{-- Wishlist Summary --}}
            <div class="mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-gray-700">Wishlist & Target Saya</h3>
                    <a href="{{ route('wishlists.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat Semua</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @php /** @var \App\Models\Wishlist[] $wishlists */ @endphp
                    @forelse($wishlists as $wishlist)
                        <div class="bg-white rounded-xl shadow p-5 border-t-4 border-purple-500">
                            <h4 class="font-bold text-slate-800 line-clamp-1">{{ $wishlist->item_name }}</h4>
                            <p class="text-indigo-600 font-semibold mb-3">Rp {{ number_format($wishlist->price, 0, ',', '.') }}</p>
                            
                            <div class="mb-4">
                                <div class="flex justify-between items-end mb-1">
                                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Progres Tabungan</p>
                                    <p class="text-xs font-bold text-indigo-600">{{ number_format($wishlist->progress_percentage, 1) }}%</p>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2">
                                    <div class="bg-indigo-600 h-2 rounded-full transition-all duration-500" style="width: <?php echo $wishlist->progress_percentage; ?>%;"></div>
                                </div>
                                <div class="flex justify-between mt-1">
                                    <p class="text-[10px] text-slate-500">Terkumpul: <span class="font-bold">Rp {{ number_format($wishlist->amount_saved, 0, ',', '.') }}</span></p>
                                    <p class="text-[10px] text-slate-400">Sisa: Rp {{ number_format(max(0, $wishlist->price - $wishlist->amount_saved), 0, ',', '.') }}</p>
                                </div>
                            </div>
                            
                            <div class="bg-indigo-50 rounded-lg p-3">
                                <p class="text-[10px] text-indigo-400 uppercase font-bold tracking-wider mb-1">Target Rutin</p>
                                <p class="text-lg font-bold text-slate-800">
                                    Rp {{ number_format($wishlist->target_saving, 0, ',', '.') }}
                                    <span class="text-[10px] font-medium text-slate-500">/ 
                                        {{ strtolower(match($wishlist->saving_frequency) {
                                            'daily' => 'Hari',
                                            'weekly' => 'Minggu',
                                            'monthly' => 'Bulan',
                                            default => $wishlist->saving_frequency,
                                        }) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-1 md:col-span-3 bg-white rounded-xl shadow p-8 text-center border-2 border-dashed border-gray-200">
                            <p class="text-gray-500 mb-4">Belum ada target wishlist. Mulai buat rencana menabungmu!</p>
                            <a href="{{ route('wishlists.create') }}" class="inline-flex bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700">+ Buat Target</a>
                        </div>
                    @endforelse
                </div>
            </div>
            
            {{-- Recent Transactions --}}
            <div class="bg-white rounded-xl shadow">
                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <h3 class="font-semibold text-gray-700">Transaksi Terbaru</h3>
                    <div class="flex gap-2">
                        <form action="{{ route('transactions.export.google-sheets') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-emerald-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-emerald-700 transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 014-4h4m-4 4l-4-4m4 4l4-4M12 3v12a9 9 0 110 18 9 9 0 010-18z"></path></svg>
                                Cetak Spreadsheet
                            </button>
                        </form>
                        <a href="{{ route('transactions.create.choice') }}" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-indigo-700">+ Tambah</a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3 text-left">Tanggal</th>
                                <th class="px-6 py-3 text-left">Dompet</th>
                                <th class="px-6 py-3 text-left">Kategori</th>
                                <th class="px-6 py-3 text-left">Deskripsi</th>
                                <th class="px-6 py-3 text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @php /** @var \App\Models\Transaction[] $recentTransactions */ @endphp
                            @forelse($recentTransactions as $t)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3">{{ $t->date->format('d/m/Y') }}</td>
                                <td class="px-6 py-3">{{ $t->account->name }}</td>
                                <td class="px-6 py-3">{{ $t->category->name }}</td>
                                <td class="px-6 py-3 text-gray-500">{{ $t->detail?->description ?? '-' }}</td>
                                <td class="px-6 py-3 text-right font-semibold {{ $t->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $t->type === 'income' ? '+' : '-' }} Rp {{ number_format($t->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada transaksi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
