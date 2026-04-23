<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pilih Tipe Transaksi</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Opsi Dompet Biasa -->
                <a href="{{ route('transactions.create') }}" class="group relative bg-white rounded-3xl shadow-xl overflow-hidden transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500 to-purple-600 opacity-0 group-hover:opacity-5 transition-opacity duration-300"></div>
                    <div class="p-8 flex flex-col items-center text-center">
                        <div class="w-24 h-24 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 transform transition-transform duration-500 group-hover:rotate-12">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">Dompet Biasa</h3>
                        <p class="text-gray-500 leading-relaxed">
                            Pencatatan uang masuk dan keluar secara langsung dari dompet utama Anda.
                        </p>
                    </div>
                </a>

                <!-- Opsi Tabungan -->
                <a href="{{ route('transactions.create.savings') }}" class="group relative bg-white rounded-3xl shadow-xl overflow-hidden transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl border-2 border-transparent hover:border-emerald-500">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-500 to-teal-600 opacity-0 group-hover:opacity-5 transition-opacity duration-300"></div>
                    <div class="p-8 flex flex-col items-center text-center">
                        <div class="w-24 h-24 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mb-6 transform transition-transform duration-500 group-hover:-rotate-12">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">Tabungan</h3>
                        <p class="text-gray-500 leading-relaxed">
                            Masukkan uang ke dalam tabungan/wishlist. Uang akan "terkunci" sampai Anda mengubah setelannya.
                        </p>
                    </div>
                </a>
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-gray-600 font-medium transition-colors">
                    &larr; Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
