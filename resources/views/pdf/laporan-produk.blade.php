<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Produk</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 11px;
    color: #111;
    background: #fff;
    padding: 36px 40px;
}

.page-header { display: table; width: 100%; margin-bottom: 28px; }
.ph-left  { display: table-cell; vertical-align: bottom; }
.ph-right { display: table-cell; vertical-align: bottom; text-align: right; }
.doc-eyebrow { font-size: 9px; font-weight: 700; text-transform: uppercase;
               letter-spacing: .15em; color: #94a3b8; margin-bottom: 6px; }
.doc-name   { font-size: 22px; font-weight: 700; color: #0f172a; line-height: 1; }
.doc-period { font-size: 12px; color: #64748b; margin-top: 4px; }
.print-info { font-size: 10px; color: #94a3b8; margin-top: 6px; }

.header-line { height: 3px; background: #0f172a; border-radius: 2px; margin-bottom: 28px; }

/* Stats */
.stats { display: table; width: 100%; margin-bottom: 28px; }
.sc { display: table-cell; width: 33%; padding-right: 10px; }
.sc:last-child { padding-right: 0; }
.stat-box { border: 1px solid #e2e8f0; border-radius: 8px; padding: 13px 14px; background: #f8fafc; }
.stat-box.navy  { background: #0f172a; border-color: #0f172a; }
.stat-box.green { background: #f0fdf4; border-color: #bbf7d0; }
.stat-box.red   { background: #fef2f2; border-color: #fecaca; }
.sb-lbl { font-size: 9px; text-transform: uppercase; letter-spacing: .09em; color: #94a3b8; margin-bottom: 5px; }
.sb-val { font-size: 15px; font-weight: 700; color: #0f172a; }
.stat-box.navy  .sb-lbl { color: rgba(255,255,255,.45); }
.stat-box.navy  .sb-val { color: #fff; }
.stat-box.green .sb-lbl { color: #4ade80; }
.stat-box.green .sb-val { color: #16a34a; }
.stat-box.red   .sb-lbl { color: #f87171; }
.stat-box.red   .sb-val { color: #dc2626; }

.sec-title {
    font-size: 9px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .12em; color: #94a3b8;
    padding-bottom: 8px; margin-bottom: 12px;
    border-bottom: 1px solid #f1f5f9;
}

/* Main table */
.tbl { width: 100%; border-collapse: collapse; }
.tbl thead tr { background: #f8fafc; }
.tbl th {
    font-size: 9px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .08em; color: #94a3b8;
    padding: 8px 10px; text-align: left;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
}
.tbl th.r { text-align: right; }
.tbl th.c { text-align: center; }
.tbl td { padding: 10px 10px; border-bottom: 1px solid #f1f5f9; color: #334155; vertical-align: middle; }
.tbl td.r { text-align: right; }
.tbl td.c { text-align: center; }
.tbl tr:last-child td { border-bottom: none; }
.tbl tfoot td { padding: 10px; font-weight: 700; background: #f8fafc; border-top: 2px solid #e2e8f0; }
.tbl tfoot td.r { text-align: right; }
.tbl tfoot td.c { text-align: center; }

/* Produk name highlight */
.prod-name { font-weight: 600; color: #0f172a; font-size: 11px; }

/* Margin badge */
.mbadge { display: inline-block; padding: 3px 9px; border-radius: 20px; font-size: 9px; font-weight: 700; }
.mb-green  { background: #dcfce7; color: #166534; }
.mb-yellow { background: #fef9c3; color: #854d0e; }
.mb-red    { background: #fee2e2; color: #991b1b; }

/* Keuntungan highlight row */
.profit-pos { color: #16a34a; font-weight: 700; }
.profit-neg { color: #dc2626; font-weight: 700; }

.page-footer {
    margin-top: 32px; padding-top: 14px;
    border-top: 1px solid #f1f5f9;
    display: table; width: 100%;
}
.pf-l { display: table-cell; font-size: 10px; color: #94a3b8; }
.pf-r { display: table-cell; text-align: right; font-size: 10px; color: #94a3b8; }
</style>
</head>
<body>

{{-- Header --}}
<div class="page-header">
    <div class="ph-left">
        <div class="doc-eyebrow">Cacam Furniture</div>
        <div class="doc-name">Laporan Produk</div>
        <div class="doc-period">{{ $dari->format('d F Y') }} &mdash; {{ $sampai->format('d F Y') }}</div>
    </div>
    <div class="ph-right">
        <div style="font-size:14px; font-weight:700; color:#0f172a;">Analisis Keuntungan</div>
        <div class="print-info">Dicetak {{ date('d/m/Y H:i') }}</div>
    </div>
</div>
<div class="header-line"></div>

{{-- Stats --}}
<div class="stats">
    <div class="sc">
        <div class="stat-box">
            <div class="sb-lbl">Total Pendapatan</div>
            <div class="sb-val" style="font-size:13px;">Rp {{ number_format($laporanProduk->sum('total_pendapatan'),0,',','.') }}</div>
        </div>
    </div>
    <div class="sc">
        <div class="stat-box red">
            <div class="sb-lbl">Total Modal</div>
            <div class="sb-val" style="font-size:13px;">Rp {{ number_format($totalModalProduk,0,',','.') }}</div>
        </div>
    </div>
    <div class="sc">
        <div class="stat-box {{ $totalKeuntunganProduk >= 0 ? 'green' : 'red' }}">
            <div class="sb-lbl">Total Keuntungan</div>
            <div class="sb-val" style="font-size:13px;">Rp {{ number_format($totalKeuntunganProduk,0,',','.') }}</div>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="sec-title">Detail Keuntungan Per Produk</div>
<table class="tbl">
    <thead>
        <tr>
            <th width="26">#</th>
            <th>Nama Produk</th>
            <th class="c" width="38">Qty</th>
            <th class="r" width="110">Harga Jual</th>
            <th class="r" width="110">Biaya Produksi</th>
            <th class="r" width="95">Aksesori</th>
            <th class="r" width="105">Keuntungan</th>
            <th class="c" width="55">Margin</th>
        </tr>
    </thead>
    <tbody>
        @forelse($laporanProduk as $i => $p)
        <tr>
            <td style="color:#94a3b8; font-size:10px;">{{ $i + 1 }}</td>
            <td><span class="prod-name">{{ $p->produk }}</span></td>
            <td class="c">{{ $p->total_qty }}</td>
            <td class="r">Rp {{ number_format($p->total_pendapatan,0,',','.') }}</td>
            <td class="r" style="color:#dc2626;">Rp {{ number_format($p->total_biaya_produksi,0,',','.') }}</td>
            <td class="r" style="color:#d97706;">
                {{ $p->total_biaya_aksesori > 0 ? 'Rp '.number_format($p->total_biaya_aksesori,0,',','.') : '—' }}
            </td>
            <td class="r {{ $p->total_keuntungan >= 0 ? 'profit-pos' : 'profit-neg' }}">
                Rp {{ number_format($p->total_keuntungan,0,',','.') }}
            </td>
            <td class="c">
                @php $mc = $p->margin >= 30 ? 'mb-green' : ($p->margin >= 10 ? 'mb-yellow' : 'mb-red'); @endphp
                <span class="mbadge {{ $mc }}">{{ $p->margin }}%</span>
            </td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center;padding:20px;color:#94a3b8;">Belum ada data produk</td></tr>
        @endforelse
    </tbody>
    @if($laporanProduk->count() > 0)
    <tfoot>
        <tr>
            <td colspan="2" style="color:#64748b; text-align:right;">Total</td>
            <td class="c">{{ $laporanProduk->sum('total_qty') }}</td>
            <td class="r">Rp {{ number_format($laporanProduk->sum('total_pendapatan'),0,',','.') }}</td>
            <td class="r" style="color:#dc2626;">Rp {{ number_format($laporanProduk->sum('total_biaya_produksi'),0,',','.') }}</td>
            <td class="r" style="color:#d97706;">Rp {{ number_format($laporanProduk->sum('total_biaya_aksesori'),0,',','.') }}</td>
            <td class="r {{ $totalKeuntunganProduk >= 0 ? 'profit-pos' : 'profit-neg' }}">
                Rp {{ number_format($totalKeuntunganProduk,0,',','.') }}
            </td>
            <td></td>
        </tr>
    </tfoot>
    @endif
</table>

<div class="page-footer">
    <div class="pf-l">Cacam Furniture &mdash; Laporan Produk</div>
    <div class="pf-r">Dicetak {{ date('d/m/Y H:i') }}</div>
</div>
</body>
</html>
