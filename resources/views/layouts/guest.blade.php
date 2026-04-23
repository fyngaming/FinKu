<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Finance Traker — Kelola keuangan pribadi Anda dengan mudah dan cerdas.">
        <meta name="theme-color" content="#4f46e5">
        <link rel="manifest" href="{{ asset('manifest.json') }}">

        <title>{{ config('app.name', 'Finance Traker') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            *, *::before, *::after { font-family: 'Inter', sans-serif; }

            .auth-bg {
                background-color: #020617;
                background-image: 
                    radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                    radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                    radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%), 
                    radial-gradient(at 0% 100%, hsla(321,100%,78%,0.1) 0, transparent 50%), 
                    radial-gradient(at 100% 100%, hsla(160,100%,75%,0.1) 0, transparent 50%);
                min-height: 100vh;
                position: relative;
                overflow: hidden;
            }

            /* Animated background elements */
            .orb {
                position: absolute;
                border-radius: 50%;
                filter: blur(80px);
                z-index: 0;
                opacity: 0.4;
                animation: pulse 10s infinite alternate;
            }

            .orb-1 {
                top: -10%;
                left: -10%;
                width: 40vw;
                height: 40vw;
                background: linear-gradient(135deg, #6366f1, #a855f7);
            }

            .orb-2 {
                bottom: -10%;
                right: -10%;
                width: 35vw;
                height: 35vw;
                background: linear-gradient(135deg, #10b981, #3b82f6);
                animation-delay: -5s;
            }

            @keyframes pulse {
                0% { transform: scale(1) translate(0, 0); }
                100% { transform: scale(1.1) translate(20px, 20px); }
            }

            /* Grid pattern overlay */
            .grid-pattern {
                position: absolute;
                inset: 0;
                background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2v-4h4v-2h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2v-4h4v-2H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
                pointer-events: none;
                z-index: 1;
            }

            /* Glassmorphism card */
            .glass-card {
                background: rgba(15, 23, 42, 0.6);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 2rem;
                box-shadow: 
                    0 25px 50px -12px rgba(0, 0, 0, 0.5),
                    inset 0 0 24px rgba(255, 255, 255, 0.05);
                position: relative;
                z-index: 10;
            }

            /* Form elements */
            .form-input {
                background: rgba(255, 255, 255, 0.03) !important;
                border: 1px solid rgba(255, 255, 255, 0.1) !important;
                color: #f8fafc !important;
                border-radius: 1rem !important;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .form-input:focus {
                background: rgba(255, 255, 255, 0.06) !important;
                border-color: #6366f1 !important;
                box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1) !important;
                transform: translateY(-1px);
            }

            .btn-primary {
                background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
                box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 20px 25px -5px rgba(79, 70, 229, 0.4);
            }

            /* Entrance animation */
            .fade-in {
                animation: fadeIn 0.8s ease-out forwards;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="auth-bg flex items-center justify-center min-h-screen px-4">
            <!-- Background Elements -->
            <div class="grid-pattern"></div>
            <div class="orb orb-1"></div>
            <div class="orb orb-2"></div>

            <div class="flex flex-col lg:flex-row w-full max-w-6xl gap-8 lg:gap-16 items-center justify-center py-12 relative z-10">
                
                <!-- Branding Section (Visible on LG) -->
                <div class="hidden lg:flex flex-col w-1/2 fade-in">
                    <div class="mb-10">
                        <a href="/" class="inline-flex items-center gap-4 group">
                            <div class="p-3 rounded-2xl bg-white/5 border border-white/10 group-hover:border-indigo-500/50 transition-all duration-500">
                                <x-application-logo class="w-16 h-16" />
                            </div>
                            <div>
                                <h1 class="text-4xl font-bold text-white tracking-tight">Finance <span class="text-indigo-400">Traker</span></h1>
                                <p class="text-lg text-slate-400 mt-1">Cerdas mengelola, bijak berencana.</p>
                            </div>
                        </a>
                    </div>
                    
                    <div class="space-y-8">
                        <div class="flex gap-4 items-start p-6 rounded-2xl bg-white/5 border border-white/10">
                            <div class="p-2 rounded-lg bg-indigo-500/20 text-indigo-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            </div>
                            <div>
                                <h3 class="text-white font-semibold">Pantau Pertumbuhan</h3>
                                <p class="text-slate-400 text-sm">Visualisasikan arus kas Anda dengan grafik interaktif yang memukau.</p>
                            </div>
                        </div>
                        <div class="flex gap-4 items-start p-6 rounded-2xl bg-white/5 border border-white/10">
                            <div class="p-2 rounded-lg bg-emerald-500/20 text-emerald-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-white font-semibold">Keamanan Terjamin</h3>
                                <p class="text-slate-400 text-sm">Data keuangan Anda aman dengan enkripsi standar industri.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Section -->
                <div class="w-full sm:max-w-md lg:w-1/2 fade-in" style="animation-delay: 0.2s;">
                    <!-- Mobile Logo -->
                    <div class="lg:hidden text-center mb-8">
                        <a href="/" class="inline-flex flex-col items-center gap-3">
                            <x-application-logo class="w-16 h-16" />
                            <h1 class="text-2xl font-bold text-white">Finance Traker</h1>
                        </a>
                    </div>

                    <div class="glass-card p-8 sm:p-10">
                        {{ $slot }}
                    </div>

                    <!-- Footer -->
                    <p class="mt-8 text-center text-xs text-slate-500">
                        &copy; {{ date('Y') }} Finance Traker. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', function() {
                    navigator.serviceWorker.register('/sw.js').then(function(registration) {
                        console.log('ServiceWorker registration successful with scope: ', registration.scope);
                    }, function(err) {
                        console.log('ServiceWorker registration failed: ', err);
                    });
                });
            }
        </script>
    </body>
</html>
