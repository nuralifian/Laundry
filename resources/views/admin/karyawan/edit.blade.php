<x-app-layout>
    <div class="bg-slate-100 min-h-screen">
        <div class="max-w-4xl mx-auto p-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-lg font-bold text-slate-900">Edit Karyawan</h1>
                    <a href="{{ route('admin.karyawan.index') }}"
                        class="text-sm px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200">
                        Kembali
                    </a>
                </div>

                <form method="POST" action="{{ route('admin.karyawan.update', $karyawan->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    @include('admin.karyawan._form', compact('karyawan'))

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.karyawan.index') }}"
                            class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-sm font-semibold">
                            Batal
                        </a>
                        <button
                            class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                            Update
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
