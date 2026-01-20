<x-app-layout>
    <div class="min-h-screen pb-12 bg-slate-100">
        {{-- Header Section --}}
        <div class="bg-white border-b border-slate-200">
            <div class="max-w-6xl px-4 py-4 mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-bold text-slate-900 md:text-2xl">Detail Transaksi</h1>
                        <div class="flex items-center gap-2 text-sm text-slate-500">
                            <span>Order #{{ $pesanan->id }}</span>
                            <span class="text-slate-300">|</span>
                            <span>{{ $pesanan->created_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('transaksi.index') }}"
                            class="px-4 py-2 text-sm font-semibold transition bg-white border shadow-sm rounded-xl border-slate-300 text-slate-700 hover:bg-slate-50">
                            Kembali
                        </a>
                        <a href="{{ route('transaksi.struk', $pesanan->id) }}" target="_blank"
                            class="px-4 py-2 text-sm font-semibold text-white transition shadow-sm rounded-xl bg-slate-900 hover:bg-slate-800">
                            <i class="mr-1 fas fa-print"></i> Cetak Struk
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-6xl px-4 mx-auto mt-6 sm:px-6 lg:px-8">
            {{-- Alerts --}}
            <div class="mb-6 space-y-3">
                @if (session('success'))
                    <div class="flex items-center gap-3 px-4 py-3 border shadow-sm rounded-xl bg-emerald-50 border-emerald-200 text-emerald-700">
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif
                @if ($errors->has('error'))
                    <div class="flex items-center gap-3 px-4 py-3 border shadow-sm rounded-xl bg-rose-50 border-rose-200 text-rose-700">
                        <span class="font-medium">{{ $errors->first('error') }}</span>
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- KOLOM KIRI: Detail Pesanan --}}
                <div class="space-y-6 lg:col-span-2">

                    {{-- Kartu Informasi --}}
                    <div class="overflow-hidden bg-white border shadow-sm rounded-2xl border-slate-200">
                        <div class="px-6 py-4 border-b bg-slate-50/50 border-slate-100">
                            <h3 class="font-semibold text-slate-800">Informasi Pesanan</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                                {{-- Pelanggan --}}
                                <div class="relative pl-4 border-l-4 border-blue-500">
                                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Pelanggan</div>
                                    <div class="text-lg font-bold text-slate-900">{{ $pesanan->pelanggan->nama }}</div>
                                    <div class="text-slate-600">{{ $pesanan->pelanggan->telepon }}</div>
                                    <div class="text-sm text-slate-500 mt-1">{{ $pesanan->pelanggan->alamat }}</div>
                                </div>

                                {{-- Paket --}}
                                <div class="relative pl-4 border-l-4 border-purple-500">
                                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Layanan</div>
                                    <div class="text-lg font-bold text-slate-900">{{ $pesanan->paket->nama_paket }}</div>
                                    <div class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-800 mt-1">
                                        {{ $pesanan->paket->jenis }}
                                    </div>
                                    <div class="mt-2 text-sm text-slate-600 space-y-1">
                                        <div class="flex justify-between">
                                            <span>Masuk:</span>
                                            <span class="font-medium">{{ $pesanan->tgl_masuk?->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Estimasi:</span>
                                            <span class="font-medium">{{ $pesanan->tgl_selesai?->format('d/m/Y H:i') ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if ($pesanan->keterangan)
                                <div class="p-3 mt-6 text-sm border rounded-lg bg-amber-50 border-amber-100 text-amber-800">
                                    <span class="font-bold">Catatan:</span> {{ $pesanan->keterangan }}
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Update Status --}}
                    <div class="p-6 bg-white border shadow-sm rounded-2xl border-slate-200">
                        <h3 class="mb-4 text-sm font-bold uppercase tracking-wider text-slate-500">Update Status</h3>
                        <form method="POST" action="{{ route('transaksi.status', $pesanan->id) }}"
                            class="flex flex-col gap-3 sm:flex-row">
                            @csrf
                            @method('PATCH')
                            <div class="flex-grow">
                                <select name="status"
                                    class="w-full font-medium rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                    @foreach ($allowedStatus as $st)
                                        <option value="{{ $st }}" @selected($pesanan->status === $st)>
                                            Status: {{ strtoupper($st) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button class="px-6 py-2.5 font-bold text-white bg-blue-600 rounded-xl hover:bg-blue-700 shadow-sm shadow-blue-200 transition">
                                Update
                            </button>
                        </form>
                    </div>
                </div>

                {{-- KOLOM KANAN: Panel Pembayaran (STICKY) --}}
                <div class="lg:col-span-1">
                    <div class="sticky space-y-6 top-6">

                        {{-- Logika Perhitungan --}}
                        @php
                            $totalTagihan = $pesanan->total_bayar;
                            $sudahBayar = $pesanan->pembayaran?->jumlah_bayar ?? 0;

                            // Hitung selisih
                            // Positif = Kembalian, Negatif = Kurang
                            $selisih = $sudahBayar - $totalTagihan;

                            // Status Lunas (Jika sudah bayar >= tagihan)
                            $isLunas = $selisih >= 0 && $totalTagihan > 0;
                        @endphp

                        {{-- CARD RINGKASAN KEUANGAN --}}
                        <div class="overflow-hidden bg-white border shadow-md rounded-2xl border-slate-200">
                            {{-- Header Total --}}
                            <div class="p-5 text-center text-white bg-slate-900">
                                <div class="text-sm font-medium opacity-80">Total Tagihan</div>
                                <div class="text-3xl font-bold tracking-tight">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</div>
                            </div>

                            <div class="p-5 space-y-4">
                                {{-- Jika BELUM pernah bayar sama sekali --}}
                                @if(!$pesanan->pembayaran)
                                    <div class="py-2 text-center text-sm font-bold tracking-wide text-slate-500 bg-slate-100 rounded-lg">
                                        BELUM ADA PEMBAYARAN
                                    </div>

                                {{-- Jika SUDAH ada data pembayaran --}}
                                @else
                                    {{-- Baris 1: Uang Masuk --}}
                                    <div class="flex justify-between pb-3 border-b border-slate-100">
                                        <span class="text-slate-500">Uang Diterima</span>
                                        <span class="font-bold text-slate-800">Rp {{ number_format($sudahBayar, 0, ',', '.') }}</span>
                                    </div>

                                    {{-- Baris 2: Status Kembalian / Kekurangan --}}
                                    @if($selisih >= 0)
                                        {{-- KASUS: LUNAS / KEMBALIAN --}}
                                        <div class="flex items-center justify-between">
                                            <span class="text-emerald-600 font-bold">Kembalian</span>
                                            <span class="text-xl font-bold text-emerald-600">
                                                Rp {{ number_format($selisih, 0, ',', '.') }}
                                            </span>
                                        </div>
                                        <div class="py-2 mt-2 text-center text-sm font-bold tracking-wide text-white bg-emerald-500 rounded-lg shadow-sm shadow-emerald-200">
                                            LUNAS
                                        </div>
                                    @else
                                        {{-- KASUS: KURANG BAYAR --}}
                                        <div class="flex items-center justify-between">
                                            <span class="text-rose-600 font-bold">Kekurangan</span>
                                            <span class="text-xl font-bold text-rose-600">
                                                Rp {{ number_format(abs($selisih), 0, ',', '.') }}
                                            </span>
                                        </div>
                                        <div class="py-2 mt-2 text-center text-sm font-bold tracking-wide text-rose-700 bg-rose-100 rounded-lg">
                                            BELUM LUNAS
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>

                        {{-- Form Pembayaran (Selalu muncul untuk update/koreksi) --}}
                        <div class="bg-white border shadow-sm rounded-2xl border-slate-200">
                            <div class="px-5 py-4 border-b border-slate-100">
                                <h3 class="font-bold text-slate-800">Kasir Pembayaran</h3>
                            </div>

                            <div class="p-5">
                                <form method="POST" action="{{ route('transaksi.pembayaran', $pesanan->id) }}" class="space-y-4">
                                    @csrf

                                    {{-- Input Hidden Sisa untuk Script JS Realtime --}}
                                    {{-- Jika lunas sisa 0, jika kurang pakai nilai mutlak selisih --}}
                                    <input type="hidden" id="tagihan-sisa" value="{{ $selisih < 0 ? abs($selisih) : 0 }}">

                                    <div>
                                        <label class="block mb-1 text-xs font-bold text-slate-500 uppercase">Metode</label>
                                        @php $m = old('metode_bayar', $pesanan->pembayaran?->metode_bayar ?? 'cash'); @endphp
                                        <div class="grid grid-cols-3 gap-2">
                                            <label class="cursor-pointer">
                                                <input type="radio" name="metode_bayar" value="cash" class="peer sr-only" @checked($m === 'cash')>
                                                <div class="text-center py-2 px-1 rounded-lg border border-slate-200 text-sm font-semibold text-slate-600 peer-checked:bg-slate-800 peer-checked:text-white peer-checked:border-slate-800 transition">
                                                    Tunai
                                                </div>
                                            </label>
                                            <label class="cursor-pointer">
                                                <input type="radio" name="metode_bayar" value="qris" class="peer sr-only" @checked($m === 'qris')>
                                                <div class="text-center py-2 px-1 rounded-lg border border-slate-200 text-sm font-semibold text-slate-600 peer-checked:bg-slate-800 peer-checked:text-white peer-checked:border-slate-800 transition">
                                                    QRIS
                                                </div>
                                            </label>
                                            <label class="cursor-pointer">
                                                <input type="radio" name="metode_bayar" value="transfer" class="peer sr-only" @checked($m === 'transfer')>
                                                <div class="text-center py-2 px-1 rounded-lg border border-slate-200 text-sm font-semibold text-slate-600 peer-checked:bg-slate-800 peer-checked:text-white peer-checked:border-slate-800 transition">
                                                    Transfer
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-xs font-bold text-slate-500 uppercase">Nominal Diterima</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <span class="text-slate-500 font-bold">Rp</span>
                                            </div>
                                            <input type="number" step="0.01" min="0" name="jumlah_bayar" id="input-bayar"
                                                value="{{ old('jumlah_bayar', $pesanan->pembayaran?->jumlah_bayar ?? 0) }}"
                                                class="block w-full pl-10 pr-3 py-3 text-lg font-bold text-slate-900 bg-slate-50 border-slate-300 rounded-xl focus:ring-blue-500 focus:border-blue-500"
                                                placeholder="0">
                                        </div>
                                        @error('jumlah_bayar')
                                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Panel Hitung Mundur (Realtime JS) --}}
                                    <div id="info-kembalian" class="hidden p-4 rounded-xl transition-colors duration-200 bg-slate-100 border border-slate-200">
                                        <div class="flex flex-col items-center justify-center text-center">
                                            <span class="text-xs font-semibold uppercase tracking-wider mb-1 opacity-70">Estimasi Kembalian</span>
                                            <span id="text-kembalian" class="text-2xl font-black text-slate-800">Rp 0</span>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-xs font-bold text-slate-500 uppercase">Keterangan</label>
                                        <textarea name="keterangan" rows="2"
                                            class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm bg-slate-50">{{ old('keterangan', $pesanan->pembayaran?->keterangan ?? '') }}</textarea>
                                    </div>

                                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 transition">
                                        Simpan Pembayaran
                                    </button>
                                </form>

                                @if ($pesanan->pembayaran)
                                    <div class="mt-4 pt-4 border-t border-slate-100 text-center">
                                        <p class="text-xs text-slate-400">Terakhir update: {{ $pesanan->pembayaran->tgl_bayar?->diffForHumans() }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Javascript Realtime Calculator --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputBayar = document.getElementById('input-bayar');
            const infoKembalian = document.getElementById('info-kembalian');
            const textKembalian = document.getElementById('text-kembalian');

            // Mengambil total tagihan asli dari server, bukan sisa.
            // Agar hitungan JS konsisten saat input diubah-ubah.
            const totalTagihan = {{ $pesanan->total_bayar }};

            const formatRupiah = (angka) => {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(angka);
            };

            inputBayar.addEventListener('input', function() {
                const uangDiterima = parseFloat(this.value);

                if (isNaN(uangDiterima) || this.value === '') {
                    infoKembalian.classList.add('hidden');
                    return;
                }

                // Kalkulasi Realtime
                const hitung = uangDiterima - totalTagihan;
                infoKembalian.classList.remove('hidden');

                // Reset class warna
                infoKembalian.classList.remove('bg-emerald-50', 'border-emerald-200', 'bg-rose-50', 'border-rose-200', 'bg-slate-100', 'border-slate-200');
                textKembalian.classList.remove('text-emerald-600', 'text-rose-600', 'text-slate-800');

                if (hitung >= 0) {
                    // Cukup / Kembalian (Hijau)
                    infoKembalian.classList.add('bg-emerald-50', 'border-emerald-200');
                    textKembalian.classList.add('text-emerald-600');
                    textKembalian.textContent = hitung === 0 ? "UANG PAS" : formatRupiah(hitung);
                } else {
                    // Kurang (Merah)
                    infoKembalian.classList.add('bg-rose-50', 'border-rose-200');
                    textKembalian.classList.add('text-rose-600');
                    textKembalian.textContent = "Kurang " + formatRupiah(Math.abs(hitung));
                }
            });
        });
    </script>
</x-app-layout>
