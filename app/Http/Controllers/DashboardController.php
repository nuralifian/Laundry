<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrder = Pesanan::count();
        $totalPelanggan = Pelanggan::count();
        $pendapatan = Pesanan::where('status', 'diambil')->sum('total_bayar');

        $orderKomplit = Pesanan::with(['pelanggan', 'paket'])
            ->whereHas('paket', fn($q) => $q->where('jenis', 'Cuci Komplit'))
            ->latest()->take(5)->get();

        $orderDry = Pesanan::with(['pelanggan', 'paket'])
            ->whereHas('paket', fn($q) => $q->where('jenis', 'Dry Clean'))
            ->latest()->take(5)->get();

        $orderSatuan = Pesanan::with(['pelanggan', 'paket'])
            ->whereHas('paket', fn($q) => $q->where('jenis', 'Cuci Satuan'))
            ->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalOrder',
            'totalPelanggan',
            'pendapatan',
            'orderKomplit',
            'orderDry',
            'orderSatuan'
        ));
    }
}
