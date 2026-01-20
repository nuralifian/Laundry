<x-guest-layout>
    <style>
        /* Animasi Putaran Lambat untuk Background */
        @keyframes slow-spin {
            from { transform: translate(-50%, -50%) rotate(0deg); }
            to { transform: translate(-50%, -50%) rotate(360deg); }
        }
        .animate-spin-slow {
            animation: slow-spin 40s linear infinite;
        }

        /* Animasi Partikel Mengapung ke Atas */
        @keyframes float-up-particle {
            0% { transform: translateY(100%) scale(0); opacity: 0; }
            20% { opacity: 0.7; }
            80% { opacity: 0.5; }
            100% { transform: translateY(-20%) scale(1.5); opacity: 0; }
        }
        .particle {
            position: absolute;
            background: radial-gradient(circle, rgba(103, 232, 249, 0.8) 0%, rgba(0,0,0,0) 70%);
            border-radius: 50%;
            pointer-events: none;
            animation: float-up-particle linear infinite;
        }
        /* Variasi kecepatan dan ukuran partikel */
        .p1 { width: 60px; height: 60px; left: 10%; animation-duration: 15s; animation-delay: 0s; }
        .p2 { width: 40px; height: 40px; left: 30%; animation-duration: 12s; animation-delay: 2s; }
        .p3 { width: 80px; height: 80px; left: 60%; animation-duration: 18s; animation-delay: 1s; }
        .p4 { width: 50px; height: 50px; left: 85%; animation-duration: 14s; animation-delay: 4s; }
    </style>

    <div class="relative flex items-center justify-center min-h-screen p-4 bg-[#05050a] font-sans selection:bg-cyan-500/30 selection:text-cyan-100 overflow-hidden">

        <div class="absolute inset-0 overflow-hidden z-0">
            <div class="absolute top-1/2 left-1/2 w-[150vmax] h-[150vmax] bg-[conic-gradient(from_0deg,transparent_0deg,#083344_120deg,#0e7490_180deg,transparent_360deg)] opacity-30 blur-[100px] animate-spin-slow origin-center"></div>

            <div class="absolute inset-0 z-10">
                <div class="particle p1"></div>
                <div class="particle p2"></div>
                <div class="particle p3"></div>
                <div class="particle p4"></div>
            </div>

            <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-10 z-20 mix-blend-soft-light"></div>
        </div>


        <div class="relative w-full max-w-[1000px] flex flex-col md:flex-row min-h-[650px] bg-[#0a0a0f]/60 backdrop-blur-xl border border-white/5 rounded-3xl shadow-[0_0_70px_-20px_rgba(8,145,178,0.4)] overflow-hidden z-30">

            <div class="relative hidden md:flex md:w-[45%] flex-col justify-between p-10 overflow-hidden group">
                 <div class="absolute inset-0 z-0">
                    <img src="https://images.unsplash.com/photo-1604335399105-a0c585fd81a1?q=80&w=2574&auto=format&fit=crop"
                         alt="Industrial Dark Laundry"
                         class="object-cover w-full h-full opacity-50 transition-transform duration-[10s] ease-in-out group-hover:scale-110 filter grayscale contrast-125 brightness-75">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#05050a] via-[#05050a]/70 to-[#083344]/30 mix-blend-multiply"></div>
                </div>

                <div class="relative z-10">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-black/40 backdrop-blur-md border border-cyan-500/20 rounded-full shadow-[0_0_15px_-3px_rgba(6,182,212,0.3)]">
                        <div class="relative flex h-3 w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-gradient-to-r from-cyan-500 to-blue-500"></span>
                        </div>
                        <span class="text-[11px] font-mono text-cyan-100 tracking-[0.2em] uppercase">System Online</span>
                    </div>
                </div>

                <div class="relative z-10 mb-6">
                    <h2 class="text-5xl font-extrabold text-white leading-tight tracking-tight mb-4 drop-shadow-lg">
                        Future <br/>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-500 to-purple-600 animate-pulse">Washing.</span>
                    </h2>
                    <p class="text-sm text-slate-300 font-light leading-relaxed border-l-[3px] border-cyan-500/50 pl-5 opacity-90">
                        Platform manajemen laundry berbasis teknologi presisi. Efisiensi maksimal dalam setiap putaran.
                    </p>
                </div>
            </div>

            <div class="flex flex-col justify-center w-full p-8 md:w-[55%] lg:p-14 bg-[#0a0a0f]/80 relative relative">

                <div class="mb-12">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="p-2 bg-cyan-950/50 rounded-lg border border-cyan-800/50">
                            <svg class="w-6 h-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-cyan-100/80 tracking-[0.3em] uppercase">Admin Access</span>
                    </div>
                    <h3 class="text-3xl font-bold text-white tracking-tight">Otorisasi Sistem</h3>
                </div>

                <x-auth-session-status class="mb-6" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-7">
                    @csrf

                    <div class="group">
                        <label for="username" class="block text-[11px] font-bold tracking-widest text-slate-400 uppercase mb-2.5 group-focus-within:text-cyan-400 transition-colors duration-300">
                            ID Pengguna
                        </label>
                        <div class="relative transition-all duration-300 transform group-focus-within:-translate-y-1">
                            <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                                   class="w-full px-5 py-4 bg-[#05050a] border border-white/10 text-cyan-50 text-sm rounded-xl focus:border-cyan-500/80 focus:bg-[#0a0a0f] focus:shadow-[0_0_25px_-5px_rgba(6,182,212,0.3)] transition-all duration-300 outline-none placeholder:text-slate-600/80"
                                   placeholder="Masukkan ID Admin" />

                            <div class="absolute right-5 top-1/2 transform -translate-y-1/2 text-slate-600 group-focus-within:text-cyan-400 transition-colors duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('username')" class="mt-1 text-xs text-red-400 font-mono" />
                    </div>

                    <div class="group">
                        <div class="flex justify-between items-center mb-2.5">
                            <label for="password" class="block text-[11px] font-bold tracking-widest text-slate-400 uppercase group-focus-within:text-cyan-400 transition-colors duration-300">
                                Kata Sandi
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[11px] text-slate-500 hover:text-cyan-400 transition-colors duration-300">Recovery Akses?</a>
                            @endif
                        </div>
                        <div class="relative transition-all duration-300 transform group-focus-within:-translate-y-1">
                            <input id="password" name="password" type="password" required
                                   class="w-full px-5 py-4 bg-[#05050a] border border-white/10 text-cyan-50 text-sm rounded-xl focus:border-cyan-500/80 focus:bg-[#0a0a0f] focus:shadow-[0_0_25px_-5px_rgba(6,182,212,0.3)] transition-all duration-300 outline-none placeholder:text-slate-600/80"
                                   placeholder="••••••••" />

                            <div class="absolute right-5 top-1/2 transform -translate-y-1/2 text-slate-600 group-focus-within:text-cyan-400 transition-colors duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-400 font-mono" />
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <label class="flex items-center cursor-pointer select-none group">
                            <div class="relative">
                                <input type="checkbox" name="remember" class="sr-only peer">
                                <div class="w-10 h-6 bg-[#05050a] border border-white/10 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:bg-white after:content-[''] after:absolute after:top-[3px] after:left-[3px] after:bg-slate-500 after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-gradient-to-r peer-checked:from-cyan-600 peer-checked:to-blue-600 peer-checked:border-transparent transition-all duration-300"></div>
                            </div>
                            <span class="ml-3 text-[12px] font-medium text-slate-400 group-hover:text-slate-300 transition-colors">Tetap Masuk</span>
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full group relative flex justify-center py-4 px-4 border border-cyan-500/30 text-sm font-bold rounded-xl text-white overflow-hidden transition-all duration-500 hover:scale-[1.02] hover:shadow-[0_0_35px_-5px_rgba(6,182,212,0.5)] focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:ring-offset-2 focus:ring-offset-[#09090b]">

                        <div class="absolute inset-0 bg-gradient-to-r from-cyan-950 to-blue-900 opacity-80 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-cyan-400/20 to-transparent -translate-x-[100%] group-hover:translate-x-[100%] transition-transform duration-1000 ease-in-out"></div>

                        <span class="relative flex items-center z-10 tracking-wider">
                            <svg class="h-5 w-5 text-cyan-400 mr-3 group-hover:text-white transition-colors duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            AKSES KONTROL PANEL
                        </span>
                    </button>
                </form>

                <div class="mt-12 pt-6 border-t border-white/5 flex flex-col md:flex-row gap-4 justify-between items-center text-[10px] text-slate-500 font-mono uppercase tracking-wider">
                    <span class="flex items-center gap-1.5">
                        <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
                        Encrypted Connection v.2.5.0
                    </span>
                    <span class="opacity-70">© {{ date('Y') }} Smart Laundry Systems</span>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
