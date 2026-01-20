<x-app-layout>
    <div class="min-h-screen py-12 font-sans bg-slate-50 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">

            {{-- Header & Back Button --}}
            <div class="flex flex-col items-start justify-between px-4 mb-8 gap-y-4 sm:flex-row sm:items-center sm:px-0">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                        Formulir Order
                    </h2>
                    <div class="flex items-center gap-2 mt-2 text-sm text-slate-500">
                        <span>Layanan Terpilih:</span>
                        <span class="px-3 py-1 text-xs font-bold text-blue-700 bg-blue-100 rounded-full border border-blue-200">
                            {{ $jenisLabel }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('orders.pilih') }}"
                   class="group flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-900 transition-all shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Ganti Layanan
                </a>
            </div>

            {{-- Form Card --}}
            <div class="overflow-hidden bg-white shadow-xl rounded-3xl border border-slate-100">
                <form method="POST" action="{{ route('orders.store') }}">
                    @csrf
                    <input type="hidden" name="jenis" value="{{ $jenis }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-100">

                        {{-- LEFT COLUMN: Data Pelanggan --}}
                        <div class="p-8 space-y-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="p-2 bg-indigo-100 text-indigo-600 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-slate-800">Data Pelanggan</h3>
                            </div>

                            {{-- Nama Pelanggan --}}
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Budi Santoso"
                                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 block transition-all">
                                </div>
                            </div>

                            {{-- Nomor Telp --}}
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor WhatsApp / Telpon</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <input type="number" name="telepon" value="{{ old('telepon') }}" required placeholder="0812xxxxxxxx"
                                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 block transition-all">
                                </div>
                            </div>

                            {{-- Alamat --}}
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Alamat Domisili</label>
                                <div class="relative">
                                    <div class="absolute top-3 left-3 pointer-events-none">
                                        <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <textarea name="alamat" rows="4" required placeholder="Alamat lengkap pelanggan..."
                                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 block transition-all">{{ old('alamat') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- RIGHT COLUMN: Detail Layanan --}}
                        <div class="p-8 space-y-6 bg-slate-50/50">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="p-2 bg-blue-100 text-blue-600 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-slate-800">Detail Layanan</h3>
                            </div>

                            {{-- Pilih Paket --}}
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Pilih Paket Layanan</label>
                                <div class="relative">
                                    <select name="paket_layanan_id" required
                                        class="w-full pl-4 pr-10 py-2.5 bg-white border border-slate-300 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block transition-all cursor-pointer">
                                        <option value="">-- Pilih Paket --</option>
                                        @foreach ($pakets as $p)
                                            <option value="{{ $p->id }}" @selected(old('paket_layanan_id') == $p->id)>
                                                {{ $p->nama_paket }} — Rp {{ number_format($p->harga, 0, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Kondisional Berat / Item --}}
                            @if ($jenis === 'cuci_satuan')
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Jumlah Item (Pcs)</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                            </svg>
                                        </div>
                                        <input type="number" min="1" name="jumlah_item" value="{{ old('jumlah_item', 1) }}" required
                                            class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-300 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                    </div>
                                </div>
                            @else
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Berat Total (Kg)</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                                            </svg>
                                        </div>
                                        <input type="number" step="0.01" min="0" name="total_berat" value="{{ old('total_berat') }}" required placeholder="0.00"
                                            class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-300 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                    </div>
                                </div>
                            @endif

                            {{-- Grid Tanggal --}}
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Masuk</label>
                                    <input type="datetime-local" name="tgl_masuk" value="{{ old('tgl_masuk') }}" required
                                        class="w-full px-3 py-2 bg-white border border-slate-300 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Estimasi Selesai</label>
                                    <input type="datetime-local" name="tgl_selesai" value="{{ old('tgl_selesai') }}"
                                        class="w-full px-3 py-2 bg-white border border-slate-300 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bottom Section: Keterangan & Action --}}
                    <div class="p-8 bg-slate-50 border-t border-slate-100">
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Catatan Tambahan (Opsional)</label>
                            <textarea name="keterangan" rows="3" placeholder="Contoh: Baju luntur dipisah, noda di kerah kemeja..."
                                class="w-full px-4 py-3 bg-white border border-slate-300 text-slate-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">{{ old('keterangan') }}</textarea>
                        </div>

                        <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-4 border-t border-slate-200/50">
                            <a href="{{ route('dashboard') }}"
                               class="w-full sm:w-auto text-center px-6 py-3 rounded-xl bg-white border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors shadow-sm">
                                Batal
                            </a>
                            <button type="submit"
                                class="w-full sm:w-auto flex items-center justify-center gap-2 px-8 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold transition-all shadow-lg shadow-indigo-200 hover:shadow-indigo-300 hover:-translate-y-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                Simpan Order
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
