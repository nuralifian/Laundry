<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use App\Models\Pembayaran;

class TransaksiController extends Controller
{
    private array $allowedStatus = ['baru', 'proses', 'selesai', 'diambil'];

    public function index()
    {
        $pesanans = Pesanan::with(['pelanggan', 'paket', 'pembayaran'])
            ->latest()
            ->paginate(10);

        return view('transaksi.index', compact('pesanans'));
    }

    public function storePembayaran(Request $request, Pesanan $pesanan)
{
    $data = $request->validate([
        'metode_bayar' => ['required', 'in:cash,qris,transfer'],
        'jumlah_bayar' => ['required', 'numeric', 'min:0'],
        'keterangan'   => ['nullable', 'string', 'max:255'],
    ]);

    $pesanan->pembayaran()->updateOrCreate(
        ['pesanan_id' => $pesanan->id],
        [
            'tgl_bayar'    => now(),
            'metode_bayar' => $data['metode_bayar'],
            'jumlah_bayar' => $data['jumlah_bayar'],
            'keterangan'   => $data['keterangan'] ?? null,
        ]
    );

    // Pesan cukup sederhana, detailnya ada di layar
    return back()->with('success', 'Data pembayaran berhasil disimpan.');
}

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['pelanggan', 'paket', 'pembayaran']);

        return view('transaksi.show', [
            'pesanan' => $pesanan,
            'allowedStatus' => $this->allowedStatus,
        ]);
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', $this->allowedStatus)],
        ]);

        // Jika ingin diambil tapi pembayaran BELUM lunas
        if (
            $data['status'] === 'diambil' &&
            $pesanan->pembayaran->jumlah_bayar < $pesanan->total_bayar
        ) {
            return back()->withErrors([
                'error' => 'Pembayaran harus lunas sebelum mengambil pesanan.'
            ]);
        }

        $pesanan->update([
            'status' => $data['status'],
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function struk(Pesanan $pesanan)
    {
        $pesanan->load(['pelanggan', 'paket', 'pembayaran']);
        return view('transaksi.struk', compact('pesanan'));
    }
}
