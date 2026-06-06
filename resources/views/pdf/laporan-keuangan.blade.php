<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
        .header { border-bottom: 3px solid #5c4033; padding-bottom: 12px; margin-bottom: 18px; }
        .header h1 { color: #5c4033; font-size: 20px; }
        .header p { color: #666; font-size: 10px; }
        .periode { background: #f4f1ec; padding: 8px 12px; margin-bottom: 18px; border-radius: 4px; }
        .summary { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .summary td { width: 25%; padding: 10px; border: 1px solid #ddd; text-align: center; }
        .summary .label { font-size: 9px; color: #666; text-transform: uppercase; }
        .summary .value { font-size: 14px; font-weight: bold; color: #5c4033; margin-top: 4px; }
        h3 { color: #5c4033; font-size: 13px; margin: 18px 0 8px; border-bottom: 1px solid #ddd; padding-bottom: 4px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.data th { background: #5c4033; color: #fff; padding: 6px; text-align: left; font-size: 10px; }
        table.data td { padding: 5px 6px; border-bottom: 1px solid #eee; }
        table.data .text-right { text-align: right; }
        .footer { margin-top: 30px; text-align: center; color: #999; font-size: 9px; border-top: 1px solid #ddd; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>CACAM FURNITURE</h1>
        <p>Laporan Keuangan Penjualan</p>
    </div>

    <div class="periode">
        <strong>Periode:</strong> {{ $dariTanggal->format('d F Y') }} &mdash; {{ $sampaiTanggal->format('d F Y') }}
        &nbsp;|&nbsp; <strong>Dicetak:</strong> {{ now()->format('d/m/Y H:i') }}
    </div>

    <table class="summary">
        <tr>
            <td><div class="label">Penjualan Kotor</div><div class="value">Rp {{ number_format($totalSubtotal, 0, ',', '.') }}</div></td>
            <td><div class="label">Total Diskon</div><div class="value">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</div></td>
            <td><div class="label">Pendapatan Bersih</div><div class="value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div></td>
            <td><div class="label">Transaksi</div><div class="value">{{ $jumlahTransaksi }} selesai / {{ $penjualansBatal }} batal</div></td>
        </tr>
    </table>

    <h3>Pendapatan per Kategori</h3>
    <table class="data">
        <thead><tr><th>Kategori</th><th class="text-right">Qty Terjual</th><th class="text-right">Pendapatan</th></tr></thead>
        <tbody>
            @forelse($pendapatanPerKategori as $k)
            <tr>
                <td>{{ $k->kategori }}</td>
                <td class="text-right">{{ $k->total_qty }}</td>
                <td class="text-right">Rp {{ number_format($k->total_pendapatan, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="3" style="text-align:center;color:#999;">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>Rekap Harian</h3>
    <table class="data">
        <thead><tr><th>Tanggal</th><th class="text-right">Transaksi</th><th class="text-right">Subtotal</th><th class="text-right">Diskon</th><th class="text-right">Total</th></tr></thead>
        <tbody>
            @forelse($rekapHarian as $r)
            <tr>
                <td>{{ $r['tanggal']->format('d/m/Y') }}</td>
                <td class="text-right">{{ $r['jumlah_transaksi'] }}</td>
                <td class="text-right">Rp {{ number_format($r['subtotal'], 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($r['diskon'], 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($r['total'], 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:#999;">Tidak ada data</td></tr>
            @endforelse
        </tbody>
        @if($rekapHarian->count())
        <tfoot>
            <tr style="font-weight:bold;background:#f4f1ec;">
                <td>TOTAL</td>
                <td class="text-right">{{ $jumlahTransaksi }}</td>
                <td class="text-right">Rp {{ number_format($totalSubtotal, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <h3>Daftar Transaksi</h3>
    <table class="data">
        <thead><tr><th>No Faktur</th><th>Tanggal</th><th>Pelanggan</th><th class="text-right">Total</th></tr></thead>
        <tbody>
            @forelse($penjualansSelesai as $p)
            <tr>
                <td>{{ $p->no_faktur }}</td>
                <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                <td>{{ $p->customer->nama }}</td>
                <td class="text-right">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;color:#999;">Tidak ada transaksi</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Cacam Furniture &mdash; Laporan Keuangan</div>
</body>
</html>
