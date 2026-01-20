<?php

namespace App\Http\Controllers;

use App\Models\Pesanan; // <--- Kita pakai model Pesanan yang sudah ada
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // 1. Tentukan Tanggal (Default: Awal bulan s/d Hari ini)
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        // 2. Ambil data dari tabel 'pesanans'
        // Kita cari pesanan yang statusnya 'selesai' atau 'diambil' (karena ini dianggap penjualan sah)
        $laporan = Pesanan::with(['pelanggan', 'paket'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->whereIn('status', ['selesai', 'diambil'])
            ->latest()
            ->get();

        // 3. Hitung Total Uang
        $totalOmzet = $laporan->sum('total_bayar');
        $totalTransaksi = $laporan->count();

        // 4. Kirim ke View
        return view('laporan.index', compact('laporan', 'startDate', 'endDate', 'totalOmzet', 'totalTransaksi'));
    }
}
