<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk #{{ $pesanan->id }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
        }

        .wrap {
            max-width: 520px;
            margin: 0 auto;
            padding: 18px;
        }

        .title {
            font-size: 18px;
            font-weight: 700;
            text-align: center;
        }

        .sub {
            font-size: 12px;
            text-align: center;
            margin-top: 4px;
            color: #444;
        }

        hr {
            border: none;
            border-top: 1px dashed #999;
            margin: 14px 0;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
            margin: 6px 0;
        }

        .muted {
            color: #555;
        }

        .bold {
            font-weight: 700;
        }

        .box {
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body onload="window.print()">
    @php
        $paid = $pesanan->pembayaran?->jumlah_bayar ?? 0;
        $sisa = max($pesanan->total_bayar - $paid, 0);
        $lunas = $paid >= $pesanan->total_bayar && $pesanan->total_bayar > 0;
    @endphp

    <div class="wrap">
        <div class="title">EXPRESS LAUNDRY</div>
        <div class="sub">Struk Pembayaran</div>

        <hr>

        <div class="row">
            <div class="muted">No. Order</div>
            <div class="bold">#{{ $pesanan->id }}</div>
        </div>
        <div class="row">
            <div class="muted">Tanggal</div>
            <div>{{ now()->format('d/m/Y H:i') }}</div>
        </div>

        <hr>

        <div class="box">
            <div class="row">
                <div class="muted">Pelanggan</div>
                <div class="bold">{{ $pesanan->pelanggan->nama }}</div>
            </div>
            <div class="row">
                <div class="muted">Telepon</div>
                <div>{{ $pesanan->pelanggan->telepon }}</div>
            </div>
            <div class="row">
                <div class="muted">Alamat</div>
                <div style="text-align:right; max-width:300px;">{{ $pesanan->pelanggan->alamat }}</div>
            </div>
        </div>

        <hr>

        <div class="box">
            <div class="row">
                <div class="muted">Paket</div>
                <div class="bold">{{ $pesanan->paket->nama_paket }}</div>
            </div>
            <div class="row">
                <div class="muted">Jenis</div>
                <div>{{ $pesanan->paket->jenis }}</div>
            </div>
            <div class="row">
                <div class="muted">Masuk</div>
                <div>{{ $pesanan->tgl_masuk?->format('d/m/Y H:i') }}</div>
            </div>
            <div class="row">
                <div class="muted">Keluar</div>
                <div>{{ $pesanan->tgl_selesai?->format('d/m/Y H:i') ?? '-' }}</div>
            </div>

            @if (!is_null($pesanan->total_berat))
                <div class="row">
                    <div class="muted">Berat</div>
                    <div>{{ number_format($pesanan->total_berat, 2, ',', '.') }} kg</div>
                </div>
            @endif
            @if (!is_null($pesanan->jumlah_item))
                <div class="row">
                    <div class="muted">Jumlah Item</div>
                    <div>{{ $pesanan->jumlah_item }} item</div>
                </div>
            @endif
            <div class="row">
                <div class="muted">Status Pesanan</div>
                <div class="bold">{{ strtoupper($pesanan->status) }}</div>
            </div>
        </div>

        <hr>

        <div class="row">
            <div class="muted">Total</div>
            <div class="bold">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</div>
        </div>
        <div class="row">
            <div class="muted">Dibayar</div>
            <div>Rp {{ number_format($paid, 0, ',', '.') }}</div>
        </div>
        <div class="row">
            <div class="muted">Sisa</div>
            <div class="bold">Rp {{ number_format($sisa, 0, ',', '.') }}</div>
        </div>
        <div class="row">
            <div class="muted">Status Bayar</div>
            <div class="bold">{{ $lunas ? 'LUNAS' : 'BELUM LUNAS' }}</div>
        </div>

        <div class="row">
            <div class="muted">Metode</div>
            <div>{{ strtoupper($pesanan->pembayaran?->metode_bayar ?? '-') }}</div>
        </div>

        <hr>

        <div class="sub">Terima kasih ✨</div>

        <div class="no-print" style="text-align:center; margin-top:14px;">
            <button onclick="window.print()"
                style="padding:10px 14px; border:1px solid #ccc; border-radius:8px; background:#fff; cursor:pointer;">
                Print Ulang
            </button>
        </div>
    </div>
</body>

</html>
