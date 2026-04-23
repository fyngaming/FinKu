<x-guest-layout>
    {{-- Header --}}
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-white tracking-tight">Buat Akun Baru 🚀</h2>
        <p class="text-slate-400 mt-2">Mulai langkah awal untuk kebebasan finansial Anda.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="mb-2 block text-sm font-medium text-slate-300" />
            <x-text-input id="name" class="form-input block w-full px-4 py-3" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs text-red-400" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" class="mb-2 block text-sm font-medium text-slate-300" />
            <x-text-input id="email" class="form-input block w-full px-4 py-3" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-red-400" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="mb-2 block text-sm font-medium text-slate-300" />
            <x-text-input id="password" class="form-input block w-full px-4 py-3" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-red-400" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="mb-2 block text-sm font-medium text-slate-300" />
            <x-text-input id="password_confirmation" class="form-input block w-full px-4 py-3" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs text-red-400" />
        </div>

        <div class="pt-2">
            <button type="submit" class="btn-primary w-full flex justify-center items-center gap-2 py-3.5 px-4 text-white font-bold rounded-xl transition-all duration-300">
                <span>Daftar Sekarang</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </button>
        </div>
    </form>

    {{-- Divider --}}
    <div class="my-8 flex items-center gap-4">
        <div class="flex-1 h-px bg-white/10"></div>
        <span class="text-xs font-medium text-slate-500 uppercase tracking-widest">Atau daftar dengan</span>
        <div class="flex-1 h-px bg-white/10"></div>
    </div>

    {{-- Google Button --}}
    <a href="{{ route('auth.google') }}"
       class="w-full flex items-center justify-center gap-3 py-3 px-4 bg-white/5 border border-white/10 rounded-xl text-sm font-semibold text-white hover:bg-white/10 hover:border-white/20 transition-all duration-300">
        <svg class="w-5 h-5" viewBox="0 0 48 48">
            <path fill="#EA4335" d="M24 9.5c3.14 0 5.95 1.08 8.17 2.85l6.08-6.08C34.46 3.09 29.5 1 24 1 14.82 1 7.07 6.48 3.64 14.22l7.08 5.5C12.43 13.72 17.74 9.5 24 9.5z"/>
            <path fill="#4285F4" d="M46.5 24.5c0-1.64-.15-3.22-.42-4.75H24v9h12.7c-.55 2.97-2.2 5.48-4.67 7.17l7.18 5.57C43.44 37.27 46.5 31.32 46.5 24.5z"/>
            <path fill="#FBBC05" d="M10.72 28.28A14.6 14.6 0 0 1 9.5 24c0-1.49.26-2.93.72-4.28l-7.08-5.5A23.94 23.94 0 0 0 0 24c0 3.87.93 7.53 2.56 10.77l8.16-6.49z"/>
            <path fill="#34A853" d="M24 47c5.5 0 10.12-1.82 13.5-4.95l-7.18-5.57C28.6 38.13 26.42 39 24 39c-6.26 0-11.57-4.22-13.28-9.72l-8.16 6.49C6.07 43.52 14.46 47 24 47z"/>
        </svg>
        <span>Google</span>
    </a>

    <div class="mt-8 text-center text-sm">
        <span class="text-slate-400">Sudah punya akun?</span>
        <a href="{{ route('login') }}" class="ms-1 font-bold text-indigo-400 hover:text-indigo-300 transition-colors">Masuk di sini</a>
    </div>
</x-guest-layout>
