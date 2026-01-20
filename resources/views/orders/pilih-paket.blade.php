<x-app-layout>
    <div class="min-h-screen py-12 font-sans bg-slate-50 sm:px-6 lg:px-8">
        {{-- Container Utama --}}
        <div class="mx-auto max-w-7xl">

            {{-- Header Section --}}
            <div class="flex flex-col items-start justify-between px-4 mb-10 gap-y-4 sm:flex-row sm:items-center sm:px-0">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight text-slate-900">
                        Buat Order Baru
                    </h2>
                    <p class="mt-2 text-base text-slate-600">
                        Silakan pilih jenis layanan laundry yang diinginkan pelanggan.
                    </p>
                </div>

                {{-- Tombol Kembali --}}
                <a href="{{ route('dashboard') }}"
                   class="group flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-100 hover:text-slate-900 transition-all shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>

            {{-- Grid Kartu Layanan --}}
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">

                {{-- Kartu 1: Cuci Komplit (Biru) --}}
                <a href="{{ route('orders.create', ['jenis' => 'cuci_komplit']) }}"
                   class="relative overflow-hidden transition-all duration-300 bg-white border shadow-sm group rounded-3xl border-slate-200 hover:shadow-xl hover:border-blue-300 hover:-translate-y-1">

                    {{-- Dekorasi Background --}}
                    <div class="absolute top-0 right-0 w-32 h-32 -mr-8 -mt-8 transition-transform bg-blue-50 rounded-bl-full group-hover:scale-110"></div>

                    <div class="relative z-10 p-8">
                        {{-- Icon --}}
                        <div class="flex items-center justify-center w-16 h-16 mb-6 transition-transform duration-300 bg-blue-100 text-blue-600 rounded-2xl group-hover:scale-110 group-hover:rotate-3 shadow-inner">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Cuci Komplit</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-500">
                            Layanan standar cuci, kering, dan setrika rapi. Dihitung berdasarkan berat (Kg).
                        </p>
                    </div>

                    {{-- Footer Kartu --}}
                    <div class="px-8 pb-8 mt-4">
                        <div class="flex items-center text-sm font-bold text-blue-600 transition-all group-hover:gap-2">
                            Pilih Layanan <span class="opacity-0 transition-opacity group-hover:opacity-100 ml-1">→</span>
                        </div>
                    </div>
                </a>

                {{-- Kartu 2: Dry Clean (Oranye) --}}
                <a href="{{ route('orders.create', ['jenis' => 'dry_clean']) }}"
                   class="relative overflow-hidden transition-all duration-300 bg-white border shadow-sm group rounded-3xl border-slate-200 hover:shadow-xl hover:border-orange-300 hover:-translate-y-1">

                    <div class="absolute top-0 right-0 w-32 h-32 -mr-8 -mt-8 transition-transform bg-orange-50 rounded-bl-full group-hover:scale-110"></div>

                    <div class="relative z-10 p-8">
                        <div class="flex items-center justify-center w-16 h-16 mb-6 transition-transform duration-300 bg-orange-100 text-orange-600 rounded-2xl group-hover:scale-110 group-hover:rotate-3 shadow-inner">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-bold text-slate-900 group-hover:text-orange-600 transition-colors">Dry Clean</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-500">
                            Pencucian khusus bahan sensitif (Jas, Kebaya, dll) menggunakan bahan kimia khusus.
                        </p>
                    </div>

                    <div class="px-8 pb-8 mt-4">
                        <div class="flex items-center text-sm font-bold text-orange-600 transition-all group-hover:gap-2">
                            Pilih Layanan <span class="opacity-0 transition-opacity group-hover:opacity-100 ml-1">→</span>
                        </div>
                    </div>
                </a>

                {{-- Kartu 3: Cuci Satuan (Ungu) --}}
                <a href="{{ route('orders.create', ['jenis' => 'cuci_satuan']) }}"
                   class="relative overflow-hidden transition-all duration-300 bg-white border shadow-sm group rounded-3xl border-slate-200 hover:shadow-xl hover:border-purple-300 hover:-translate-y-1">

                    <div class="absolute top-0 right-0 w-32 h-32 -mr-8 -mt-8 transition-transform bg-purple-50 rounded-bl-full group-hover:scale-110"></div>

                    <div class="relative z-10 p-8">
                        <div class="flex items-center justify-center w-16 h-16 mb-6 transition-transform duration-300 bg-purple-100 text-purple-600 rounded-2xl group-hover:scale-110 group-hover:rotate-3 shadow-inner">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-bold text-slate-900 group-hover:text-purple-600 transition-colors">Cuci Satuan</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-500">
                            Layanan untuk item non-pakaian atau item besar seperti Bed Cover, Boneka, Karpet, dll.
                        </p>
                    </div>

                    <div class="px-8 pb-8 mt-4">
                        <div class="flex items-center text-sm font-bold text-purple-600 transition-all group-hover:gap-2">
                            Pilih Layanan <span class="opacity-0 transition-opacity group-hover:opacity-100 ml-1">→</span>
                        </div>
                    </div>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>
