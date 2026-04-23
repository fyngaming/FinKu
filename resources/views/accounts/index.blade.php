<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Dompet</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
            @endif

            <div class="flex justify-between items-center mb-6">
                <h3 class="font-semibold text-gray-700 text-lg">Daftar Dompet</h3>
                <a href="{{ route('accounts.create') }}" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors duration-200">+ Tambah Dompet</a>
            </div>

            @if($accounts->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($accounts as /** @var \App\Models\Account $account */ $account)
                        @php
                            $colors = [
                                'emerald' => ['bg' => 'bg-emerald-50', 'border' => 'border-emerald-200', 'text' => 'text-emerald-600', 'badge' => 'bg-emerald-100 text-emerald-700'],
                                'blue'    => ['bg' => 'bg-blue-50', 'border' => 'border-blue-200', 'text' => 'text-blue-600', 'badge' => 'bg-blue-100 text-blue-700'],
                                'purple'  => ['bg' => 'bg-purple-50', 'border' => 'border-purple-200', 'text' => 'text-purple-600', 'badge' => 'bg-purple-100 text-purple-700'],
                                'amber'   => ['bg' => 'bg-amber-50', 'border' => 'border-amber-200', 'text' => 'text-amber-600', 'badge' => 'bg-amber-100 text-amber-700'],
                                'rose'    => ['bg' => 'bg-rose-50', 'border' => 'border-rose-200', 'text' => 'text-rose-600', 'badge' => 'bg-rose-100 text-rose-700'],
                                'gray'    => ['bg' => 'bg-gray-50', 'border' => 'border-gray-200', 'text' => 'text-gray-600', 'badge' => 'bg-gray-100 text-gray-700'],
                            ];
                            $c = $colors[$account->type_color] ?? $colors['gray'];
                            $calculatedBalance = $account->calculatedBalance();
                        @endphp
                        <div class="bg-white rounded-xl shadow-sm border {{ $c['border'] }} hover:shadow-md transition-shadow duration-200 overflow-hidden">
                            {{-- Header with icon --}}
                            <div class="{{ $c['bg'] }} px-5 py-4 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span class="text-3xl">{{ $account->type_icon }}</span>
                                    <div>
                                        <h4 class="font-bold text-gray-800 text-base">{{ $account->name }}</h4>
                                        <div class="flex gap-2">
                                            <span class="inline-block mt-0.5 text-[10px] font-bold px-2 py-0.5 rounded-full {{ $c['badge'] }} uppercase tracking-tighter">{{ $account->type_label }}</span>
                                            @if($account->is_locked)
                                                <span class="inline-block mt-0.5 text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-800 text-white uppercase tracking-tighter flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-2 w-2 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                                    </svg>
                                                    Terkunci
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Balance --}}
                            <div class="px-5 py-4">
                                <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Saldo Saat Ini</p>
                                <p class="text-xl font-bold {{ $calculatedBalance >= 0 ? 'text-gray-800' : 'text-red-600' }}">
                                    Rp {{ number_format($calculatedBalance, 0, ',', '.') }}
                                </p>
                                @if($calculatedBalance < 0)
                                    <p class="text-[10px] text-red-400 mt-1 uppercase font-bold">Saldo Minus!</p>
                                @endif
                            </div>
                            {{-- Actions --}}
                            <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                                <form action="{{ route('accounts.toggle-lock', $account) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-sm {{ $account->is_locked ? 'text-emerald-600 hover:text-emerald-800' : 'text-slate-600 hover:text-slate-800' }} font-medium transition-colors">
                                        {{ $account->is_locked ? 'Buka Kunci' : 'Kunci' }}
                                    </button>
                                </form>
                                <a href="{{ route('accounts.edit', $account) }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors">Edit</a>
                                <form action="{{ route('accounts.destroy', $account) }}" method="POST" class="inline" onsubmit="return confirm('Hapus dompet ini? Semua transaksi terkait juga akan dihapus.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium transition-colors">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                    <div class="text-5xl mb-3">💰</div>
                    <p class="text-gray-500 mb-4">Belum ada dompet. Mulai dengan menambahkan dompet pertama Anda!</p>
                    <a href="{{ route('accounts.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white text-sm px-5 py-2.5 rounded-lg hover:bg-indigo-700 transition-colors">
                        + Tambah Dompet Pertama
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
