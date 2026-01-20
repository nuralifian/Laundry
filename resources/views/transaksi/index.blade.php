<x-app-layout>
    <div class="bg-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto p-6 space-y-5">
            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h1 class="text-lg font-bold text-slate-900">Riwayat Transaksi</h1>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="text-left px-6 py-3">Pelanggan</th>
                                <th class="text-left px-6 py-3">Paket</th>
                                <th class="text-left px-6 py-3">Masuk</th>
                                <th class="text-left px-6 py-3">Status</th>
                                <th class="text-left px-6 py-3">Bayar</th>
                                <th class="text-right px-6 py-3">Total</th>
                                <th class="text-right px-6 py-3" style="width:140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($pesanans as $p)
                                @php
                                    $paid = $p->pembayaran?->jumlah_bayar ?? 0;
                                    $lunas = $paid >= $p->total_bayar && $p->total_bayar > 0;
                                @endphp
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-3">{{ $p->pelanggan->nama }}</td>
                                    <td class="px-6 py-3">{{ $p->paket->nama_paket }}</td>
                                    <td class="px-6 py-3">{{ $p->tgl_masuk?->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-3">
                                        <span
                                            class="px-2 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                                            {{ strtoupper($p->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3">
                                        @if ($lunas)
                                            <span
                                                class="px-2 py-1 rounded-lg bg-emerald-100 text-emerald-700 text-xs font-semibold">LUNAS</span>
                                        @else
                                            <span
                                                class="px-2 py-1 rounded-lg bg-amber-100 text-amber-700 text-xs font-semibold">BELUM</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-right">Rp {{ number_format($p->total_bayar, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <a href="{{ route('transaksi.show', $p->id) }}"
                                            class="px-3 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-6 text-center text-slate-500">Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4">
                    {{ $pesanans->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
