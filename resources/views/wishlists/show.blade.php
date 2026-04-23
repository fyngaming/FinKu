<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('wishlists.index') }}" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Checklist Menabung: {{ $wishlist->item_name }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Status Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-8 flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <h3 class="text-2xl font-bold text-slate-800">Rp {{ number_format($wishlist->price, 0, ',', '.') }}</h3>
                    <p class="text-slate-500">Target rutin: <span class="font-semibold text-indigo-600">Rp {{ number_format($wishlist->target_saving, 0, ',', '.') }}</span> / {{ strtolower(match($wishlist->saving_frequency) { 'daily' => 'Hari', 'weekly' => 'Minggu', 'monthly' => 'Bulan', default => $wishlist->saving_frequency }) }}</p>
                </div>
                <div class="w-full md:w-64 text-center">
                    <div class="flex justify-between mb-2 px-1">
                        <span class="text-xs font-bold text-slate-500 uppercase">Progres Streak</span>
                        <span class="text-sm font-black text-indigo-600">{{ round($wishlist->progress_percentage) }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-4 p-1">
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 h-2 rounded-full transition-all duration-1000 shadow-sm" style="width: <?php echo $wishlist->progress_percentage; ?>%;"></div>
                    </div>
                    <p class="text-[11px] font-bold text-slate-400 mt-2 uppercase tracking-tighter">
                        <span class="text-indigo-600">{{ $wishlist->completed_steps }}</span> dari {{ $wishlist->total_steps }} periode selesai
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Frequency Chart --}}
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                        <h4 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                            Frekuensi Menabung (30 Transaksi Terakhir)
                        </h4>
                        <div class="h-64">
                            <canvas id="savingChart"></canvas>
                        </div>
                    </div>

                    {{-- Visual Streak Grid --}}
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
                        <h4 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Runtutan Progress (Streak)
                        </h4>
                        <div class="grid grid-cols-5 sm:grid-cols-8 md:grid-cols-10 gap-2">
                            @for($i = 1; $i <= $wishlist->total_steps; $i++)
                                <div class="aspect-square rounded-lg border flex items-center justify-center text-[10px] font-black transition-all duration-500 {{ $i <= $wishlist->completed_steps ? 'bg-gradient-to-br from-emerald-400 to-teal-500 border-emerald-500 text-white shadow-md shadow-emerald-100 scale-105' : 'bg-slate-50 border-slate-100 text-slate-300' }}">
                                    @if($i <= $wishlist->completed_steps)
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                    @else
                                        {{ $i }}
                                    @endif
                                </div>
                            @endfor
                        </div>
                        <p class="mt-6 text-xs text-slate-400 font-medium italic">
                            * Kotak akan terisi secara otomatis setiap kali Anda menambahkan saldo tabungan sesuai periode ({{ $wishlist->saving_frequency }}).
                        </p>
                    </div>
                </div>

                {{-- Stats Sidebar --}}
                <div class="space-y-6">
                    <div class="bg-indigo-600 rounded-3xl p-6 text-white shadow-xl shadow-indigo-100">
                        <p class="text-xs font-bold uppercase tracking-widest opacity-70 mb-2">Total Terkumpul</p>
                        <h4 class="text-3xl font-black mb-1">Rp {{ number_format($wishlist->amount_saved, 0, ',', '.') }}</h4>
                        <p class="text-xs font-medium opacity-90">Sisa: Rp {{ number_format(max(0, $wishlist->price - $wishlist->amount_saved), 0, ',', '.') }}</p>
                        
                        <div class="mt-8 pt-6 border-t border-indigo-400/30">
                            <a href="{{ route('transactions.create.savings') }}" class="block w-full bg-white text-indigo-600 text-center py-3 rounded-2xl font-bold hover:bg-indigo-50 transition-colors">
                                Tambah Tabungan
                            </a>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
                        <h5 class="font-bold text-slate-800 mb-4">Ringkasan Target</h5>
                        <ul class="space-y-4">
                            <li class="flex justify-between items-center">
                                <span class="text-xs text-slate-500 font-bold uppercase">Frekuensi</span>
                                <span class="text-sm font-bold text-slate-700 uppercase">{{ $wishlist->saving_frequency }}</span>
                            </li>
                            <li class="flex justify-between items-center">
                                <span class="text-xs text-slate-500 font-bold uppercase">Durasi</span>
                                <span class="text-sm font-bold text-slate-700">{{ $wishlist->duration_value }} {{ $wishlist->duration_unit }}</span>
                            </li>
                            <li class="flex justify-between items-center">
                                <span class="text-xs text-slate-500 font-bold uppercase">Total Periode</span>
                                <span class="text-sm font-bold text-slate-700">{{ $wishlist->total_steps }}x</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script id="chart-data-json" type="application/json">@json($chartData)</script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('savingChart').getContext('2d');
            const data = JSON.parse(document.getElementById('chart-data-json').textContent);
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.map(d => d.day),
                    datasets: [{
                        label: 'Jumlah Transaksi',
                        data: data.map(d => d.count),
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#6366f1',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 },
                            grid: { borderDash: [5, 5] }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
