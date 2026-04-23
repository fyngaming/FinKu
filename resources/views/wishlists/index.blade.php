<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🌟 Wishlist & Target Tabungan
            </h2>
            <a href="{{ route('wishlists.create') }}" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors shadow-sm font-medium">
                + Tambah Target
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Summary Tabungan --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-slate-100">
                    <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest mb-1">Total Menabung</p>
                    <p class="text-2xl font-black text-indigo-600">Rp {{ number_format($totalSavingsIncome, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-slate-100">
                    <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest mb-1">Total Penarikan</p>
                    <p class="text-2xl font-black text-rose-500">Rp {{ number_format($totalSavingsExpense, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-slate-100">
                    <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest mb-1">Saldo Tabungan Aktif</p>
                    <p class="text-2xl font-black text-emerald-500">Rp {{ number_format($totalSavingsBalance, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($wishlists as $wishlist)
                    @php
                        $unitLabel = match($wishlist->duration_unit) {
                            'days' => 'Hari',
                            'weeks' => 'Minggu',
                            'months' => 'Bulan',
                            'years' => 'Tahun',
                            default => $wishlist->duration_unit,
                        };
                        
                        $freqLabel = match($wishlist->saving_frequency) {
                            'daily' => 'Per Hari',
                            'weekly' => 'Per Minggu',
                            'monthly' => 'Per Bulan',
                            default => $wishlist->saving_frequency,
                        };
                    @endphp
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition-all group relative">
                        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-indigo-500 to-purple-500"></div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex-1">
                                    <a href="{{ route('wishlists.show', $wishlist) }}" class="block">
                                        <h3 class="font-bold text-lg text-slate-800 line-clamp-1 group-hover:text-indigo-600 transition-colors" title="{{ $wishlist->item_name }}">{{ $wishlist->item_name }}</h3>
                                        <p class="text-indigo-600 font-semibold mt-1">Rp {{ number_format($wishlist->price, 0, ',', '.') }}</p>
                                    </a>
                                </div>
                                <form action="{{ route('wishlists.destroy', $wishlist) }}" method="POST" onsubmit="return confirm('Hapus target wishlist ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-300 hover:text-red-500 transition-colors p-1 bg-slate-50 hover:bg-red-50 rounded-lg">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>

                            <a href="{{ route('wishlists.show', $wishlist) }}" class="block">
                                <div class="bg-slate-50 rounded-xl p-4 mb-4 border border-slate-100">
                                    <p class="text-xs text-slate-500 uppercase font-semibold tracking-wider mb-1">Target Rutin</p>
                                    <p class="text-2xl font-bold text-slate-800">
                                        Rp {{ number_format($wishlist->target_saving, 0, ',', '.') }}
                                        <span class="text-sm font-medium text-slate-500">/ {{ strtolower(str_replace('Per ', '', $freqLabel)) }}</span>
                                    </p>
                                </div>

                                {{-- Progress Mini --}}
                                <div class="mb-4">
                                    <div class="flex justify-between items-center mb-1.5">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">Progres Streak</span>
                                        <span class="text-[10px] font-bold text-indigo-600">{{ round($wishlist->progress_percentage) }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-1.5">
                                        <div class="bg-indigo-500 h-1.5 rounded-full transition-all duration-500" style="width: <?php echo $wishlist->progress_percentage; ?>%;"></div>
                                    </div>
                                </div>

                                <div class="flex items-center text-[10px] text-slate-500 gap-4">
                                    <div class="flex items-center gap-1.5">
                                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <span>Target <strong>{{ $wishlist->duration_value }} {{ $unitLabel }}</strong></span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        <span><strong>{{ $wishlist->completed_steps }}</strong> / {{ $wishlist->total_steps }} Periode</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-1 md:col-span-2 lg:col-span-3">
                        <div class="bg-white rounded-2xl border-2 border-dashed border-slate-200 p-12 text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-50 mb-4 text-indigo-500">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800 mb-2">Belum ada Wishlist</h3>
                            <p class="text-slate-500 mb-6 max-w-md mx-auto">Anda belum menambahkan target barang impian. Yuk, mulai buat target menabung Anda sekarang!</p>
                            <a href="{{ route('wishlists.create') }}" class="inline-flex bg-indigo-600 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-indigo-700 transition-colors shadow-sm">
                                Buat Wishlist Pertama
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
