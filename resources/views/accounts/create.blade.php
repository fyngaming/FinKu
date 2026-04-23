<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Dompet</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-lg mx-auto px-4">
            <div class="bg-white rounded-xl shadow p-6">
                <form action="{{ route('accounts.store') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Nama Dompet --}}
                    <div>
                        <x-input-label for="name" value="Nama Dompet" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" value="{{ old('name') }}" required autofocus placeholder="Contoh: BCA, GoPay, Dompet Tunai" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    {{-- Tipe Dompet --}}
                    <div>
                        <x-input-label for="type" value="Tipe Dompet" />
                        <div class="grid grid-cols-2 gap-3 mt-2">
                            @foreach($types as $key => $typeData)
                                <label class="cursor-pointer">
                                    <input type="radio" name="type" value="{{ $key }}" class="hidden peer" {{ old('type', 'cash') === $key ? 'checked' : '' }}>
                                    <div class="flex items-center gap-3 p-3 rounded-xl border-2 border-gray-200 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 hover:border-gray-300 transition-all duration-200">
                                        <span class="text-2xl">{{ $typeData['icon'] }}</span>
                                        <span class="text-sm font-medium text-gray-700">{{ $typeData['label'] }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>



                    {{-- Actions --}}
                    <div class="flex gap-3 pt-2">
                        <x-primary-button>Simpan Dompet</x-primary-button>
                        <a href="{{ route('accounts.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition-colors">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
