<x-app-layout>
    <div class="bg-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto p-6 space-y-5">

            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Manage Karyawan</h1>
                    <p class="text-sm text-slate-500">Karyawan hanya tersimpan sebagai data (tidak bisa login).</p>
                </div>

                <a href="{{ route('admin.karyawan.create') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-sm font-semibold">
                    + Tambah Karyawan
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="text-left px-6 py-3">Nama</th>
                                <th class="text-left px-6 py-3">Username</th>
                                <th class="text-left px-6 py-3">Email</th>
                                <th class="text-left px-6 py-3">Status</th>
                                <th class="text-right px-6 py-3" style="width:180px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($karyawans as $k)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-3 font-semibold text-slate-900">{{ $k->nama_lengkap }}</td>
                                    <td class="px-6 py-3 text-slate-700">{{ $k->username ?? '-' }}</td>
                                    <td class="px-6 py-3 text-slate-700">{{ $k->email ?? '-' }}</td>
                                    <td class="px-6 py-3">
                                        @if ($k->is_active)
                                            <span
                                                class="px-2 py-1 rounded-lg bg-emerald-100 text-emerald-700 text-xs font-semibold">
                                                AKTIF
                                            </span>
                                        @else
                                            <span
                                                class="px-2 py-1 rounded-lg bg-slate-200 text-slate-700 text-xs font-semibold">
                                                NONAKTIF
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-3">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.karyawan.edit', $k->id) }}"
                                                class="px-3 py-2 rounded-xl bg-amber-100 text-amber-700 hover:bg-amber-200 text-xs font-semibold">
                                                Edit
                                            </a>

                                            <form method="POST" action="{{ route('admin.karyawan.destroy', $k->id) }}"
                                                onsubmit="return confirm('Hapus karyawan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    class="px-3 py-2 rounded-xl bg-rose-100 text-rose-700 hover:bg-rose-200 text-xs font-semibold">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                        Belum ada data karyawan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4">
                    {{ $karyawans->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
