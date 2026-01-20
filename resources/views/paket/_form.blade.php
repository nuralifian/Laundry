<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="text-sm font-semibold text-slate-700">Nama Paket</label>
        <input name="nama_paket" value="{{ old('nama_paket', $paket->nama_paket ?? '') }}" required
            class="mt-2 w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-blue-100 focus:border-blue-400" />
        @error('nama_paket')
            <div class="text-sm text-rose-600 mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label class="text-sm font-semibold text-slate-700">Jenis</label>
        @php
            $jenisList = ['Cuci Komplit', 'Dry Clean', 'Cuci Satuan'];
            $val = old('jenis', $paket->jenis ?? '');
        @endphp
        <select name="jenis" required
            class="mt-2 w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-blue-100 focus:border-blue-400">
            <option value="">-- pilih --</option>
            @foreach ($jenisList as $j)
                <option value="{{ $j }}" @selected($val === $j)>{{ $j }}</option>
            @endforeach
        </select>
        @error('jenis')
            <div class="text-sm text-rose-600 mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label class="text-sm font-semibold text-slate-700">Harga</label>
        <input type="number" step="0.01" min="0" name="harga"
            value="{{ old('harga', $paket->harga ?? '') }}" required
            class="mt-2 w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-blue-100 focus:border-blue-400" />
        @error('harga')
            <div class="text-sm text-rose-600 mt-2">{{ $message }}</div>
        @enderror
        <p class="text-xs text-slate-500 mt-2">Untuk “Komplit/Dry” biasanya per kg, untuk “Satuan” per item.</p>
    </div>

    <div class="md:col-span-2">
        <label class="text-sm font-semibold text-slate-700">Deskripsi (opsional)</label>
        <textarea name="deskripsi" rows="3"
            class="mt-2 w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-blue-100 focus:border-blue-400">{{ old('deskripsi', $paket->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <div class="text-sm text-rose-600 mt-2">{{ $message }}</div>
        @enderror
    </div>
</div>
