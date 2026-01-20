<x-app-layout>
    @section('title', 'Daftar Paket')

    <div class="space-y-8">

        {{-- Header Section --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-medium text-slate-800">Manajemen Layanan</h2>
                <p class="text-slate-500 text-sm">Atur harga dan jenis layanan laundry Anda di sini.</p>
            </div>

            <a href="{{ route('paket.create') }}"
               class="group inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-gradient-to-r from-cyan-600 to-blue-600 text-white text-sm font-semibold rounded-xl hover:from-cyan-500 hover:to-blue-500 shadow-lg shadow-cyan-500/20 transition-all duration-200 hover:-translate-y-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:rotate-90 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Paket
            </a>
        </div>

        {{-- Alert Success --}}
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition class="bg-emerald-50 text-emerald-700 px-4 py-3 rounded-xl border border-emerald-100 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="p-1 bg-emerald-200 rounded-full text-emerald-800">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-400 hover:text-emerald-600"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
        @endif

        {{-- Grid Container --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @forelse($pakets as $p)
                <div class="group relative bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-xl hover:shadow-cyan-500/5 hover:-translate-y-1 transition-all duration-300 flex flex-col h-full">

                    {{-- Decorative Top Right Blob --}}
                    <div class="absolute top-0 right-0 -mt-2 -mr-2 w-24 h-24 bg-gradient-to-br from-cyan-500/10 to-blue-500/10 rounded-full blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                    {{-- Header Card --}}
                    <div class="flex justify-between items-start mb-4 relative z-10">
                        <div class="p-3 bg-cyan-50 text-cyan-600 rounded-xl group-hover:bg-cyan-600 group-hover:text-white transition-colors duration-300">
                            {{-- Icon Paket (Tergantung jenis jika mau dicustom, ini default) --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-500 border border-slate-200">
                            {{ $p->jenis }}
                        </span>
                    </div>

                    {{-- Body Card --}}
                    <div class="mb-4 flex-1">
                        <h3 class="text-xl font-bold text-slate-800 mb-1 group-hover:text-cyan-600 transition-colors">{{ $p->nama_paket }}</h3>
                        <p class="text-sm text-slate-400 line-clamp-2 leading-relaxed">
                            {{ $p->deskripsi ?? 'Tidak ada deskripsi tambahan untuk paket ini.' }}
                        </p>
                    </div>

                    {{-- Price Section --}}
                    <div class="py-4 border-t border-dashed border-slate-200 mb-4">
                        <div class="flex items-baseline gap-1">
                            <span class="text-sm text-slate-400 font-medium">Rp</span>
                            <span class="text-2xl font-extrabold text-slate-800 tracking-tight">{{ number_format($p->harga, 0, ',', '.') }}</span>
                            <span class="text-xs text-slate-400">/ {{ $p->jenis == 'kiloan' ? 'kg' : 'pcs' }}</span>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex items-center gap-3 mt-auto">
                        <a href="{{ route('paket.edit', $p->id) }}" class="flex-1 flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-slate-50 text-slate-600 font-medium text-sm border border-slate-200 hover:bg-white hover:border-cyan-300 hover:text-cyan-600 transition-all">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                            Edit
                        </a>

                        <form method="POST" action="{{ route('paket.destroy', $p->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket {{ $p->nama_paket }}?')" class="flex-none">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2.5 rounded-lg bg-red-50 text-red-500 border border-transparent hover:bg-red-100 hover:border-red-200 transition-all" title="Hapus Paket">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <div class="col-span-full">
                    <div class="flex flex-col items-center justify-center py-16 bg-white rounded-2xl border-2 border-dashed border-slate-200">
                        <div class="p-4 bg-slate-50 rounded-full mb-4">
                            <svg class="w-10 h-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Belum ada Paket</h3>
                        <p class="text-slate-500 text-sm mt-1 mb-6 text-center max-w-xs">Mulai tambahkan layanan laundry Anda untuk memudahkan transaksi.</p>
                        <a href="{{ route('paket.create') }}" class="px-5 py-2 bg-cyan-600 text-white rounded-lg text-sm font-medium hover:bg-cyan-700 transition-colors">
                            Buat Paket Pertama
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $pakets->links() }}
        </div>
    </div>
</x-app-layout>
