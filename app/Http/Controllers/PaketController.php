<?php

namespace App\Http\Controllers;

use App\Models\PaketLayanan;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = PaketLayanan::orderBy('jenis')
            ->orderBy('nama_paket')
            ->paginate(10);

        return view('paket.index', compact('pakets'));
    }

    public function create()
    {
        return view('paket.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_paket' => ['required', 'string', 'max:100'],
            'jenis'      => ['required', 'in:Cuci Komplit,Dry Clean,Cuci Satuan'],
            'harga'      => ['required', 'numeric', 'min:0'],
            'deskripsi'  => ['nullable', 'string', 'max:255'],
        ]);

        PaketLayanan::create($data);

        return redirect()
            ->route('paket.index')
            ->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $paket = PaketLayanan::findOrFail($id);
        return view('paket.edit', compact('paket'));
    }

    public function update(Request $request, $id)
    {
        $paket = PaketLayanan::findOrFail($id);

        $data = $request->validate([
            'nama_paket' => ['required', 'string', 'max:100'],
            'jenis'      => ['required', 'in:Cuci Komplit,Dry Clean,Cuci Satuan'],
            'harga'      => ['required', 'numeric', 'min:0'],
            'deskripsi'  => ['nullable', 'string', 'max:255'],
        ]);

        $paket->update($data);

        return redirect()
            ->route('paket.index')
            ->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $paket = PaketLayanan::findOrFail($id);
        $paket->delete();

        return redirect()
            ->route('paket.index')
            ->with('success', 'Paket berhasil dihapus.');
    }
}
