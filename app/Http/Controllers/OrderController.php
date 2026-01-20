<?php

namespace App\Http\Controllers;

use App\Models\PaketLayanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function pilihPaket()
    {
        return view('orders.pilih-paket');
    }

    public function create(Request $request)
    {
        $jenis = $request->query('jenis'); // cuci_komplit | dry_clean | cuci_satuan

        $map = [
            'cuci_komplit' => 'Cuci Komplit',
            'dry_clean' => 'Dry Clean',
            'cuci_satuan' => 'Cuci Satuan',
        ];

        abort_unless(isset($map[$jenis]), 404);

        $jenisLabel = $map[$jenis];
        $pakets = PaketLayanan::where('jenis', $jenisLabel)->orderBy('nama_paket')->get();

        return view('orders.form', compact('jenis', 'jenisLabel', 'pakets'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis' => ['required', 'in:cuci_komplit,dry_clean,cuci_satuan'],
            'nama' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:15'],
            'alamat' => ['required', 'string', 'max:255'],
            'paket_layanan_id' => ['required', 'exists:paket_layanans,id'],
            'total_berat' => ['nullable', 'numeric', 'min:0'],
            'jumlah_item' => ['nullable', 'integer', 'min:1'],
            'tgl_masuk' => ['required', 'date'],
            'tgl_selesai' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $pelanggan = Pelanggan::create([
            'nama' => $data['nama'],
            'telepon' => $data['telepon'],
            'alamat' => $data['alamat'],
            'tgl_daftar' => now()->toDateString(),
            'status_member' => false,
        ]);

        $paket = PaketLayanan::findOrFail($data['paket_layanan_id']);

        // hitung total bayar:
        // komplit & dry => harga * berat
        // satuan => harga * jumlah_item (kalau kamu mau begitu)
        $qty = 1;
        if ($data['jenis'] === 'cuci_satuan') {
            $qty = (int) ($data['jumlah_item'] ?? 1);
        } else {
            $qty = (float) ($data['total_berat'] ?? 0);
        }
        $totalBayar = (float) $paket->harga * (float) $qty;

        Pesanan::create([
            'pelanggan_id' => $pelanggan->id,
            'paket_layanan_id' => $paket->id,
            'tgl_masuk' => $data['tgl_masuk'],
            'tgl_selesai' => $data['tgl_selesai'] ?? null,
            'total_berat' => $data['total_berat'] ?? null,
            'jumlah_item' => $data['jumlah_item'] ?? null,
            'status' => 'baru',
            'total_bayar' => $totalBayar,
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        return redirect()->route('dashboard')->with('success', 'Order berhasil dibuat.');
    }
}
