<x-app-layout>
    <div class="min-h-screen bg-slate-50 font-sans">
        <div class="max-w-7xl mx-auto p-6 space-y-8">

            {{-- Alert Section --}}
            @if (session('success'))
                <div class="flex items-center p-4 mb-4 text-emerald-800 rounded-2xl bg-emerald-50 border border-emerald-100 shadow-sm" role="alert">
                    <svg class="flex-shrink-0 w-5 h-5 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                    </svg>
                    <div class="text-sm font-medium">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            {{-- Header Section --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-slate-500 mb-1">Selamat Datang Kembali,</p>
                    <h1 class="text-3xl font-bold text-slate-800 tracking-tight">Dashboard Admin</h1>
                </div>

                {{-- GROUP TOMBOL: LAPORAN & ORDER BARU --}}
                <div class="flex flex-wrap gap-3">

                    {{-- Tombol Laporan (Baru) --}}
                    <a href="{{ route('laporan.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3 text-sm font-semibold text-slate-700 transition-all bg-white border border-slate-200 rounded-xl hover:bg-slate-50 hover:shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Laporan
                    </a>

                    {{-- Tombol Order Baru --}}
                    <a href="{{ route('orders.pilih') }}"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3 text-sm font-semibold text-white transition-all bg-indigo-600 rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-0.5 shadow-indigo-200 shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Order Baru
                    </a>
                </div>
            </div>

            {{-- Stats Grid --}}
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

                {{-- Card 1: Total Order --}}
                <div class="relative p-6 bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden group hover:shadow-md transition-shadow">
                    <div class="absolute right-0 top-0 h-24 w-24 bg-blue-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                    <div class="relative flex items-center gap-4">
                        <div class="p-3 bg-blue-100 text-blue-600 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Order</p>
                            <p class="text-2xl font-bold text-slate-800">{{ $totalOrder }}</p>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Total Pelanggan --}}
                <div class="relative p-6 bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden group hover:shadow-md transition-shadow">
                    <div class="absolute right-0 top-0 h-24 w-24 bg-purple-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                    <div class="relative flex items-center gap-4">
                        <div class="p-3 bg-purple-100 text-purple-600 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Pelanggan</p>
                            <p class="text-2xl font-bold text-slate-800">{{ $totalPelanggan }}</p>
                        </div>
                    </div>
                </div>

                {{-- Card 3: Pendapatan --}}
                <div class="relative p-6 bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden group hover:shadow-md transition-shadow">
                    <div class="absolute right-0 top-0 h-24 w-24 bg-emerald-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                    <div class="relative flex items-center gap-4">
                        <div class="p-3 bg-emerald-100 text-emerald-600 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Pendapatan (Selesai)</p>
                            <p class="text-2xl font-bold text-slate-800">Rp {{ number_format($pendapatan, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @php
                $tables = [
                    ['title' => 'Order Cuci Komplit', 'data' => $orderKomplit, 'icon_color' => 'text-blue-500'],
                    ['title' => 'Order Dry Clean', 'data' => $orderDry, 'icon_color' => 'text-orange-500'],
                    ['title' => 'Order Cuci Satuan', 'data' => $orderSatuan, 'icon_color' => 'text-purple-500'],
                ];
            @endphp

            {{-- Tables Section --}}
            <div class="space-y-8">
                @foreach ($tables as $t)
                    <div class="bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden">

                        {{-- Table Header --}}
                        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 {{ $t['icon_color'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <h3 class="font-bold text-slate-800 text-lg">{{ $t['title'] }}</h3>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-semibold tracking-wider">
                                    <tr>
                                        <th class="px-6 py-4">Pelanggan</th>
                                        <th class="px-6 py-4">Paket</th>
                                        <th class="px-6 py-4">Masuk</th>
                                        <th class="px-6 py-4">Status</th>
                                        <th class="px-6 py-4 text-right">Total</th>
                                        <th class="px-6 py-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($t['data'] as $o)
                                        <tr class="hover:bg-slate-50/80 transition-colors group">
                                            {{-- Pelanggan --}}
                                            <td class="px-6 py-4">
                                                <div class="font-semibold text-slate-800">{{ $o->pelanggan->nama }}</div>
                                            </td>

                                            {{-- Paket --}}
                                            <td class="px-6 py-4">
                                                <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                                    {{ $o->paket->nama_paket }}
                                                </div>
                                            </td>

                                            {{-- Tgl Masuk --}}
                                            <td class="px-6 py-4 text-slate-500">
                                                {{ $o->tgl_masuk?->format('d M Y, H:i') }}
                                            </td>

                                            {{-- Status Badge --}}
                                            <td class="px-6 py-4">
                                                @php
                                                    $statusClasses = [
                                                        'baru' => 'bg-blue-50 text-blue-700 border-blue-100',
                                                        'proses' => 'bg-amber-50 text-amber-700 border-amber-100',
                                                        'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                                        'diambil' => 'bg-slate-100 text-slate-600 border-slate-200',
                                                    ];
                                                    $currentClass = $statusClasses[$o->status] ?? 'bg-gray-50 text-gray-600';
                                                @endphp
                                                <span class="px-3 py-1 text-xs font-bold rounded-full border {{ $currentClass }}">
                                                    {{ strtoupper($o->status) }}
                                                </span>
                                            </td>

                                            {{-- Total --}}
                                            <td class="px-6 py-4 text-right font-medium text-slate-700">
                                                Rp {{ number_format($o->total_bayar, 0, ',', '.') }}
                                            </td>

                                            {{-- Aksi --}}
                                            <td class="px-6 py-4">
                                                <div class="flex items-center justify-end gap-2">
                                                    @php
                                                        $next = null;
                                                        if ($o->status === 'baru') $next = 'proses';
                                                        elseif ($o->status === 'proses') $next = 'selesai';
                                                        elseif ($o->status === 'selesai') $next = 'diambil';
                                                    @endphp

                                                    @if ($next)
                                                        <form method="POST" action="{{ route('transaksi.status', $o->id) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="{{ $next }}">
                                                            <button class="flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-white transition-colors bg-emerald-500 rounded-lg hover:bg-emerald-600 shadow-sm shadow-emerald-200">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                                </svg>
                                                                {{ strtoupper($next) }}
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <a href="{{ route('transaksi.show', $o->id) }}"
                                                       class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Lihat Detail">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-8 text-center text-slate-400">
                                                <div class="flex flex-col items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mb-2 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                    </svg>
                                                    <p>Belum ada data transaksi.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>
