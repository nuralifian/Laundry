<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="text-sm font-semibold text-slate-700">Nama</label>
        <input name="nama_lengkap" value="{{ old('nama_lengkap', $karyawan->nama_lengkap ?? '') }}" required
            class="mt-2 w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-blue-100 focus:border-blue-400" />
        @error('nama_lengkap')
            <div class="text-sm text-rose-600 mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label class="text-sm font-semibold text-slate-700">Username (opsional)</label>
        <input name="username" value="{{ old('username', $karyawan->username ?? '') }}"
            class="mt-2 w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-blue-100 focus:border-blue-400" />
        @error('username')
            <div class="text-sm text-rose-600 mt-2">{{ $message }}</div>
        @enderror
        <p class="text-xs text-slate-500 mt-2">Karyawan tetap tidak bisa login walau username diisi.</p>
    </div>

    <div class="md:col-span-2">
        <label class="text-sm font-semibold text-slate-700">Email (opsional)</label>
        <input type="email" name="email" value="{{ old('email', $karyawan->email ?? '') }}"
            class="mt-2 w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-blue-100 focus:border-blue-400" />
        @error('email')
            <div class="text-sm text-rose-600 mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1"
                class="rounded border-slate-300 text-blue-600 focus:ring-blue-200"
                {{ old('is_active', $karyawan->is_active ?? true) ? 'checked' : '' }}>
            <span class="text-sm text-slate-700 font-semibold">Aktif</span>
        </label>
    </div>

    <div class="md:col-span-2 rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm text-slate-600">
        <div class="font-semibold text-slate-800 mb-1">Catatan</div>
        <div>Role otomatis: <b>karyawan</b>, can_login otomatis: <b>false</b>.</div>
    </div>
</div>
