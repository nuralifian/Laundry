<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Express Laundry') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Sidebar Styling */
        .sidebar-glass {
            background: rgba(15, 23, 42, 0.98);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .main-content {
            margin-left: 18rem; /* Lebar sidebar */
            transition: all 0.3s ease;
        }

        @media (max-width: 1024px) {
            .sidebar-container { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body class="font-sans antialiased bg-slate-50">

    <div class="min-h-screen flex">
        <aside class="sidebar-container fixed inset-y-0 left-0 w-72 sidebar-glass z-50 shadow-2xl overflow-y-auto">
            <div class="flex flex-col h-full px-6 py-8">

                {{-- Logo Section --}}
                <div class="flex items-center gap-3 mb-10 group">
                    <div class="bg-gradient-to-br from-cyan-400 to-blue-600 p-2 rounded-xl shadow-lg relative overflow-hidden">
                        {{-- Efek Gelembung Background (Opsional) --}}
                        <div class="absolute top-0 right-0 -mt-1 -mr-1 w-3 h-3 bg-white/30 rounded-full"></div>

                        {{-- Icon Mesin Cuci --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            {{-- Kotak Mesin --}}
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 6v13a2 2 0 002 2h12a2 2 0 002-2V6M4 6l2-2h12l2 2" />
                            {{-- Jendela Bulat --}}
                            <circle cx="12" cy="14" r="4" />
                            {{-- Tombol Kecil --}}
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 6h.01M17 6h.01" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold tracking-tight text-white leading-tight">WANLIP</h2>
                        <p class="text-[10px] font-bold tracking-[0.3em] text-cyan-400 leading-none">LAUNDRY</p>
                    </div>
                </div>

                {{-- Navigation Menu --}}
                <nav class="flex-1 space-y-2">
                    <p class="px-2 text-[10px] font-semibold text-slate-500 uppercase tracking-widest mb-4">Menu Utama</p>

                    {{-- Dashboard --}}
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-cyan-600/10 text-cyan-400 border-r-2 border-cyan-400' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="font-medium text-sm">Dashboard</span>
                    </a>

                    {{-- Transaksi --}}
                    <a href="{{ route('transaksi.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('transaksi.*') ? 'bg-cyan-600/10 text-cyan-400 border-r-2 border-cyan-400' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span class="font-medium text-sm">Transaksi</span>
                    </a>

                    {{-- Data Paket (BARU) --}}
                    {{-- Pastikan route 'paket.index' sudah ada di web.php --}}
                    <a href="{{ route('paket.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('paket.*') ? 'bg-cyan-600/10 text-cyan-400 border-r-2 border-cyan-400' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span class="font-medium text-sm">Data Paket</span>
                    </a>

                    {{-- Data Karyawan --}}
                    <a href="{{ route('admin.karyawan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.karyawan.*') ? 'bg-cyan-600/10 text-cyan-400 border-r-2 border-cyan-400' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 15.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197" />
                        </svg>
                        <span class="font-medium text-sm">Data Karyawan</span>
                    </a>

                    {{-- Laporan --}}
                    {{-- Pastikan route 'laporan.index' sudah dibuat di web.php --}}
                    <a href="{{ route('laporan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('laporan.*') ? 'bg-cyan-600/10 text-cyan-400 border-r-2 border-cyan-400' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="font-medium text-sm">Laporan</span>
                    </a>

                </nav>

{{-- User Profile & Logout --}}
                <div class="mt-auto pt-6 border-t border-white/10">
                    <div class="flex items-center gap-3 px-2 mb-4">

                        {{-- Icon Avatar Profile --}}
                        <div class="h-10 w-10 rounded-full bg-cyan-500 flex items-center justify-center text-white shadow-lg shadow-cyan-500/30 overflow-hidden">
                            {{-- Menggunakan SVG User Solid --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                        </div>

                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-white">{{ Auth::user()->name }}</span>

                            {{-- Role Label dengan Icon Shield --}}
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-cyan-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Admin Laundry</span>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="flex items-center gap-3 w-full px-4 py-3 rounded-xl bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white transition-all duration-200">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span class="text-sm font-medium">Keluar</span>
                        </button>
                    </form>
                </div>
        </aside>

        <main class="main-content flex-1 p-8 lg:p-12">
            <header class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">@yield('title', 'Dashboard')</h1>
                    <p class="text-slate-500 mt-1">Selamat datang kembali, siapkan layanan terbaik hari ini.</p>
                </div>

                <div class="flex items-center gap-4">
                    <div class="bg-white px-5 py-2.5 rounded-2xl shadow-sm border border-slate-200 flex items-center gap-3">
                        <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                        <span class="text-sm font-semibold text-slate-700">{{ now()->translatedFormat('d F Y') }}</span>
                    </div>
                </div>
            </header>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 min-h-[500px]">
                @yield('content')
                {{ $slot ?? '' }}
            </div>
        </main>
    </div>

</body>
</html>
