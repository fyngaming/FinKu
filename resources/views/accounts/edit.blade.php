<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Dompet</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-lg mx-auto px-4">
            <div class="bg-white rounded-xl shadow p-6">
                <form action="{{ route('accounts.update', $account) }}" method="POST" class="space-y-5">
                    @csrf @method('PUT')

                    {{-- Nama Dompet --}}
                    <div>
                        <x-input-label for="name" value="Nama Dompet" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" value="{{ old('name', $account->name) }}" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    {{-- Tipe Dompet --}}
                    <div>
                        <x-input-label for="type" value="Tipe Dompet" />
                        <div class="grid grid-cols-2 gap-3 mt-2">
                            @foreach($types as $key => $typeData)
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="{{ $key }}" class="hidden peer" {{ old('type', $account->type) === $key ? 'checked' : '' }}>
                                    <div class="flex items-center gap-3 p-3 rounded-xl border-2 border-gray-200 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 hover:border-gray-300 transition-all duration-200">
                                        <span class="text-2xl">{{ $typeData['icon'] }}</span>
                                        <span class="text-sm font-medium text-gray-700">{{ $typeData['label'] }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>

                    {{-- Info Saldo (read-only) --}}
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Informasi Saldo</p>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500">Saldo Awal</p>
                                <p class="text-sm font-semibold text-gray-700">Rp {{ number_format($account->balance, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Saldo Saat Ini</p>
                                <p class="text-sm font-semibold {{ $account->calculatedBalance() >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    Rp {{ number_format($account->calculatedBalance(), 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mt-3 italic">💡 Saldo berubah otomatis berdasarkan transaksi. Tidak dapat diedit secara manual.</p>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-3 pt-2">
                        <x-primary-button>Update Dompet</x-primary-button>
                        <a href="{{ route('accounts.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition-colors">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
