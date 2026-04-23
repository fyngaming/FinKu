<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Isi Tabungan / Wishlist</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-lg mx-auto px-4">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-emerald-500 to-teal-600 px-6 py-4">
                    <h3 class="text-white font-bold flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Menabung untuk Masa Depan
                    </h3>
                </div>

                <form action="{{ route('transactions.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    <input type="hidden" name="type" value="income">
                    <input type="hidden" name="account_id" id="hidden_account_id" value="">
                    
                    {{-- Pilih Wishlist --}}
                    <div>
                        <x-input-label for="wishlist_id" value="Pilih Wishlist" />
                        <select id="wishlist_id" name="wishlist_id" class="mt-1 block w-full border-gray-300 rounded-2xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200" required>
                            <option value="">-- Pilih Wishlist --</option>
                            @foreach($wishlists as $wishlist)
                                <option value="{{ $wishlist->id }}" data-target="{{ $wishlist->target_saving }}" data-account-id="{{ $wishlist->account_id }}">
                                    {{ $wishlist->item_name }} (Target: Rp {{ number_format($wishlist->price, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('wishlist_id')" class="mt-2" />
                    </div>

                    {{-- Info Akun Otomatis --}}
                    <div id="account-info" class="hidden">
                        <div class="flex items-center gap-2 p-3 bg-slate-50 rounded-2xl border border-slate-100">
                            <span class="text-xl">🐷</span>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Disimpan ke</p>
                                <p class="text-xs font-semibold text-slate-700" id="account-name">Akun Tabungan</p>
                            </div>
                        </div>
                    </div>

                    {{-- Jumlah --}}
                    <div class="relative">
                        <x-input-label for="amount" value="Jumlah Setoran (Rp)" />
                        <div class="mt-1 relative rounded-2xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm font-bold">Rp</span>
                            </div>
                            <input type="number" name="amount" id="amount" class="pl-12 block w-full border-gray-300 rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 text-lg font-bold text-slate-800" placeholder="0" required>
                        </div>
                        <div id="target-info" class="mt-2 hidden">
                            <span class="text-xs bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full font-medium">
                                Rekomendasi target: Rp <span id="target-amount">0</span>
                            </span>
                        </div>
                        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                    </div>

                    {{-- Tanggal --}}
                    <div>
                        <x-input-label for="date" value="Tanggal" />
                        <x-text-input id="date" name="date" type="date" class="mt-1 block w-full rounded-2xl" value="{{ old('date', date('Y-m-d')) }}" required />
                        <x-input-error :messages="$errors->get('date')" class="mt-2" />
                    </div>

                    {{-- Kategori (Hidden - Tabungan) --}}
                    @php
                        $savingCategory = \App\Models\Category::where('name', 'Tabungan')->where('type', 'income')->first();
                    @endphp
                    <input type="hidden" name="category_id" value="{{ $savingCategory->id ?? 1 }}">

                    <div class="flex gap-4 pt-4">
                        <button type="submit" class="flex-1 bg-emerald-600 text-white font-bold py-3 px-6 rounded-2xl hover:bg-emerald-700 transform transition-all active:scale-95 shadow-lg hover:shadow-emerald-200">
                            Simpan Tabungan
                        </button>
                        <a href="{{ route('transactions.create.choice') }}" class="px-6 py-3 bg-gray-100 text-gray-500 font-medium rounded-2xl hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const wishlistSelect = document.getElementById('wishlist_id');
            const amountInput = document.getElementById('amount');
            const targetInfo = document.getElementById('target-info');
            const targetAmountSpan = document.getElementById('target-amount');
            const hiddenAccountId = document.getElementById('hidden_account_id');
            const accountInfo = document.getElementById('account-info');
            const accountNameSpan = document.getElementById('account-name');

            wishlistSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const targetValue = selectedOption.getAttribute('data-target');
                const accountId = selectedOption.getAttribute('data-account-id');
                const itemName = selectedOption.text.split(' (Target:')[0];

                if (targetValue) {
                    const amount = Math.ceil(parseFloat(targetValue));
                    amountInput.value = amount;
                    targetAmountSpan.textContent = new Intl.NumberFormat('id-ID').format(amount);
                    targetInfo.classList.remove('hidden');

                    // Update hidden account id
                    hiddenAccountId.value = accountId;
                    accountNameSpan.textContent = "Tabungan: " + itemName.trim();
                    accountInfo.classList.remove('hidden');
                } else {
                    targetInfo.classList.add('hidden');
                    accountInfo.classList.add('hidden');
                    hiddenAccountId.value = "";
                }
            });
        });
    </script>
</x-app-layout>
