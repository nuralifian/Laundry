<x-app-layout>
    <div class="min-h-screen pb-12 bg-slate-100">
        <div class="max-w-7xl px-4 py-8 mx-auto sm:px-6 lg:px-8">

            {{-- Header & Filter Section --}}
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Laporan Keuangan</h2>
                    <p class="text-slate-500 text-sm">Rekap transaksi (Status: Selesai & Diambil)</p>
                </div>

                {{-- Form Filter Tanggal --}}
                <form action="{{ route('laporan.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2 bg-white p-2 rounded-xl shadow-sm border border-slate-200">
                    <div class="flex items-center gap-2">
                        <input type="date" name="start_date" value="{{ $startDate }}"
                            class="text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-slate-700">
                        <span class="text-slate-400">s/d</span>
                        <input type="date" name="end_date" value="{{ $endDate }}"
                            class="text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-slate-700">
                    </div>
                    <button type="submit" class="px-4 py-2 text-sm font-bold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition shadow-sm">
                        Filter
                    </button>
                    {{-- Tombol Print Browser --}}
                    <button type="button" onclick="window.print()" class="px-4 py-2 text-sm font-bold text-slate-700 bg-slate-100 border border-slate-200 rounded-lg hover:bg-slate-200 transition">
                        <i class="fas fa-print mr-1"></i> Cetak
                    </button>
                </form>
            </div>

            {{-- Ringkasan Cards (Omzet & Jumlah Nota) --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-4 mb-8">
                {{-- Card Omzet --}}
                <div class="p-6 bg-white border border-slate-200 rounded-2xl shadow-sm flex items-center gap-4">
                    <div class="p-3 bg-emerald-100 text-emerald-600 rounded-xl">
                        {{-- Icon Uang --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Omzet</p>
                        <h3 class="text-2xl font-bold text-slate-800">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h3>
                    </div>
                </div>

                {{-- Card Transaksi --}}
                <div class="p-6 bg-white border border-slate-200 rounded-2xl shadow-sm flex items-center gap-4">
                    <div class="p-3 bg-blue-100 text-blue-600 rounded-xl">
                        {{-- Icon Nota --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Transaksi</p>
                        <h3 class="text-2xl font-bold text-slate-800">{{ $totalTransaksi }} <span class="text-sm font-normal text-slate-400">Nota</span></h3>
                    </div>
                </div>
            </div>

            {{-- Tabel Data --}}
            <div class="bg-white border border-slate-200 shadow-sm rounded-2xl overflow-hidden print:border-none print:shadow-none">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center print:hidden">
                    <h3 class="font-bold text-slate-800">Rincian Transaksi</h3>
                    <span class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-bold border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-3">Tgl Masuk</th>
                                <th class="px-6 py-3">Invoice</th>
                                <th class="px-6 py-3">Pelanggan</th>
                                <th class="px-6 py-3">Paket</th>
                                <th class="px-6 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            {{-- Loop Data Pesanan --}}
                            @forelse ($laporan as $row)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-3 text-slate-500">
                                        {{ $row->created_at->format('d/m/Y') }}
                                        <span class="block text-xs">{{ $row->created_at->format('H:i') }}</span>
                                    </td>
                                    <td class="px-6 py-3 font-medium text-indigo-600">
                                        #{{ $row->id }}
                                    </td>
                                    <td class="px-6 py-3 font-semibold text-slate-700">
                                        {{ $row->pelanggan->nama }}
                                    </td>
                                    <td class="px-6 py-3 text-slate-600">
                                        {{ $row->paket->nama_paket }}
                                    </td>
                                    <td class="px-6 py-3 text-right font-bold text-slate-800">
                                        Rp {{ number_format($row->total_bayar, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-400">
                                        Tidak ada data transaksi selesai/diambil pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        {{-- Footer Total --}}
                        @if($laporan->count() > 0)
                            <tfoot class="bg-slate-50 font-bold text-slate-800 border-t border-slate-200">
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-right uppercase tracking-wider text-xs text-slate-500">Total Pendapatan</td>
                                    <td class="px-6 py-4 text-right text-lg text-emerald-600">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- CSS Khusus Saat Print (Menyembunyikan Tombol) --}}
    <style>
        @media print {
            body * { visibility: hidden; }
            .min-h-screen, .min-h-screen * { visibility: visible; }
            .min-h-screen { position: absolute; left: 0; top: 0; width: 100%; }
            form, button, a { display: none !important; } /* Sembunyikan tombol saat print */
        }
    </style>
</x-app-layout>
