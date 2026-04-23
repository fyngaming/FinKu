<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Target Wishlist</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 sm:p-8">
                    <form action="{{ route('wishlists.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <!-- Item Name -->
                        <div>
                            <x-input-label for="item_name" value="Nama Barang Impian" class="font-semibold text-slate-700" />
                            <x-text-input id="item_name" name="item_name" type="text" class="mt-2 block w-full bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl" :value="old('item_name')" required placeholder="Contoh: Laptop M2, Sepatu Kets..." autofocus />
                            <x-input-error :messages="$errors->get('item_name')" class="mt-2" />
                        </div>

                        <!-- Price -->
                        <div>
                            <x-input-label for="price" value="Harga Barang (Rp)" class="font-semibold text-slate-700" />
                            <div class="relative mt-2">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-slate-400 font-medium">Rp</span>
                                </div>
                                <x-text-input id="price" name="price" type="number" step="1" class="pl-12 block w-full bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl" :value="old('price')" required placeholder="0" />
                            </div>
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        <hr class="border-slate-100">

                        <!-- Duration -->
                        <div>
                            <h4 class="text-sm font-semibold text-slate-700 mb-2">Target Waktu Tercapai</h4>
                            <div class="flex gap-4">
                                <div class="w-1/3">
                                    <x-text-input id="duration_value" name="duration_value" type="number" min="1" class="block w-full bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl" :value="old('duration_value', 1)" required />
                                </div>
                                <div class="w-2/3">
                                    <select name="duration_unit" id="duration_unit" class="block w-full bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm text-sm">
                                        <option value="days" {{ old('duration_unit') == 'days' ? 'selected' : '' }}>Hari</option>
                                        <option value="weeks" {{ old('duration_unit') == 'weeks' ? 'selected' : '' }}>Minggu</option>
                                        <option value="months" {{ old('duration_unit', 'months') == 'months' ? 'selected' : '' }}>Bulan</option>
                                        <option value="years" {{ old('duration_unit') == 'years' ? 'selected' : '' }}>Tahun</option>
                                    </select>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('duration_value')" class="mt-2" />
                            <x-input-error :messages="$errors->get('duration_unit')" class="mt-2" />
                        </div>

                        <!-- Saving Frequency -->
                        <div>
                            <x-input-label for="saving_frequency" value="Ingin Menabung Setiap..." class="font-semibold text-slate-700" />
                            <select name="saving_frequency" id="saving_frequency" class="mt-2 block w-full bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm text-sm">
                                <option value="daily" {{ old('saving_frequency') == 'daily' ? 'selected' : '' }}>Per Hari</option>
                                <option value="weekly" {{ old('saving_frequency') == 'weekly' ? 'selected' : '' }}>Per Minggu</option>
                                <option value="monthly" {{ old('saving_frequency', 'monthly') == 'monthly' ? 'selected' : '' }}>Per Bulan</option>
                            </select>
                            <x-input-error :messages="$errors->get('saving_frequency')" class="mt-2" />
                            <p class="text-xs text-slate-500 mt-2">Sistem akan secara otomatis menghitung berapa jumlah uang yang harus Anda sisihkan sesuai frekuensi ini.</p>
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-4">
                            <a href="{{ route('wishlists.index') }}" class="text-sm text-slate-500 hover:text-slate-700 font-medium">Batal</a>
                            <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-indigo-700 transition-colors shadow-sm">
                                Simpan Target
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
