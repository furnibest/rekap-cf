<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Keuangan</title>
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
.co-name    { font-size: 14px; font-weight: 700; color: #0f172a; }
.co-sub     { font-size: 10px; color: #94a3b8; margin-top: 2px; }
.print-info { font-size: 10px; color: #94a3b8; margin-top: 6px; }

.header-line { height: 3px; background: #0f172a; border-radius: 2px; margin-bottom: 28px; }

/* Stats row */
.stats { display: table; width: 100%; margin-bottom: 28px; }
.sc    { display: table-cell; padding-right: 10px; }
.sc:last-child { padding-right: 0; }
.stat-box { border: 1px solid #e2e8f0; border-radius: 8px; padding: 13px 14px; background: #f8fafc; }
.stat-box.navy  { background: #0f172a; border-color: #0f172a; }
.stat-box.green { background: #f0fdf4; border-color: #bbf7d0; }
.stat-box.red   { background: #fef2f2; border-color: #fecaca; }
.sb-lbl { font-size: 9px; text-transform: uppercase; letter-spacing: .09em; color: #94a3b8; margin-bottom: 5px; }
.sb-val { font-size: 14px; font-weight: 700; color: #0f172a; }
.stat-box.navy  .sb-lbl { color: rgba(255,255,255,.45); }
.stat-box.navy  .sb-val { color: #fff; }
.stat-box.green .sb-lbl { color: #4ade80; }
.stat-box.green .sb-val { color: #16a34a; }
.stat-box.red   .sb-lbl { color: #f87171; }
.stat-box.red   .sb-val { color: #dc2626; }

/* Laba Rugi section */
.lr-wrap { display: table; width: 100%; margin-bottom: 28px; }
.lr-left  { display: table-cell; width: 56%; vertical-align: top; padding-right: 20px; }
.lr-right { display: table-cell; width: 44%; vertical-align: middle; }

.lr-table { width: 100%; border-collapse: collapse; }
.lr-table tr td { padding: 7px 0; border-bottom: 1px solid #f1f5f9; font-size: 11px; }
.lr-table tr:last-child td { border-bottom: none; }
.lr-table .group-lbl { font-size: 9px; text-transform: uppercase; letter-spacing: .1em;
                       color: #94a3b8; font-weight: 700; padding-top: 12px; }

.laba-box {
    border-radius: 10px;
    padding: 22px 18px;
    text-align: center;
}
.laba-box.untung { background: #f0fdf4; border: 2px solid #4ade80; }
.laba-box.rugi   { background: #fef2f2; border: 2px solid #f87171; }
.lb-eyebrow { font-size: 9px; text-transform: uppercase; letter-spacing: .1em;
              color: #94a3b8; margin-bottom: 8px; }
.lb-amount  { font-size: 22px; font-weight: 700; line-height: 1; }
.lb-amount.untung { color: #16a34a; }
.lb-amount.rugi   { color: #dc2626; }
.lb-tag { display: inline-block; margin-top: 10px; padding: 4px 12px; border-radius: 20px;
          font-size: 10px; font-weight: 700; }
.tag-untung { background: #dcfce7; color: #166534; }
.tag-rugi   { background: #fee2e2; color: #991b1b; }

/* Section title */
.sec-title {
    font-size: 9px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .12em; color: #94a3b8;
    padding-bottom: 8px; margin-bottom: 10px;
    border-bottom: 1px solid #f1f5f9;
}

/* Table */
.tbl { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
.tbl thead tr { background: #f8fafc; }
.tbl th {
    font-size: 9px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .08em; color: #94a3b8;
    padding: 8px 10px; text-align: left;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
}
.tbl th.r { text-align: right; }
.tbl td { padding: 9px 10px; border-bottom: 1px solid #f1f5f9; color: #334155; }
.tbl td.r { text-align: right; }
.tbl tr:last-child td { border-bottom: none; }
.tbl tfoot td { padding: 9px 10px; font-weight: 700; background: #f8fafc; border-top: 1px solid #e2e8f0; }
.tbl tfoot td.r { text-align: right; }

.chip {
    display: inline-block; padding: 2px 8px;
    border-radius: 20px; font-size: 9px; font-weight: 600;
}
.chip-green  { background: #dcfce7; color: #166534; }
.chip-yellow { background: #fef9c3; color: #854d0e; }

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
        <div class="doc-name">Laporan Keuangan</div>
        <div class="doc-period">{{ $dari->format('d F Y') }} &mdash; {{ $sampai->format('d F Y') }}</div>
    </div>
    <div class="ph-right">
        <div class="co-name">Ringkasan Periode</div>
        <div class="print-info">Dicetak {{ now()->format('d/m/Y H:i') }}</div>
    </div>
</div>
<div class="header-line"></div>

{{-- Stats --}}
<div class="stats">
    <div class="sc" style="width:25%;"><div class="stat-box"><div class="sb-lbl">Total Invoice</div><div class="sb-val">{{ $totalInvoice }}</div></div></div>
    <div class="sc" style="width:25%;"><div class="stat-box"><div class="sb-lbl">Total Penjualan</div><div class="sb-val" style="font-size:12px;">Rp {{ number_format($totalPenjualan,0,',','.') }}</div></div></div>
    <div class="sc" style="width:25%;"><div class="stat-box green"><div class="sb-lbl">Pendapatan Diterima</div><div class="sb-val" style="font-size:12px;">Rp {{ number_format($pendapatanKas,0,',','.') }}</div></div></div>
    <div class="sc" style="width:25%;"><div class="stat-box navy"><div class="sb-lbl">Laba Bersih</div><div class="sb-val" style="font-size:12px;">Rp {{ number_format(abs($labaBersih),0,',','.') }}</div></div></div>
</div>

{{-- Laba Rugi --}}
<div class="sec-title">Laporan Laba Rugi</div>
<div class="lr-wrap">
    <div class="lr-left">
        <table class="lr-table">
            <tr><td class="group-lbl" colspan="2">Pendapatan</td></tr>
            <tr>
                <td>Pendapatan dari Invoice</td>
                <td style="text-align:right; color:#16a34a; font-weight:600;">
                    Rp {{ number_format($pendapatanKas,0,',','.') }}
                </td>
            </tr>
            <tr><td class="group-lbl" colspan="2">Pengeluaran</td></tr>
            <tr>
                <td style="color:#64748b; padding-left:8px;">Total Pengeluaran (Kas)</td>
                <td style="text-align:right; color:#dc2626; font-weight:600;">
                    Rp {{ number_format($totalPengeluaran,0,',','.') }}
                </td>
            </tr>
        </table>
    </div>
    <div class="lr-right">
        <div class="laba-box {{ $labaBersih >= 0 ? 'untung' : 'rugi' }}">
            <div class="lb-eyebrow">Laba Bersih Periode Ini</div>
            <div class="lb-amount {{ $labaBersih >= 0 ? 'untung' : 'rugi' }}">
                Rp {{ number_format(abs($labaBersih),0,',','.') }}
            </div>
            <div>
                <span class="lb-tag {{ $labaBersih >= 0 ? 'tag-untung' : 'tag-rugi' }}">
                    {{ $labaBersih >= 0 ? '&#8593; Untung' : '&#8595; Rugi' }}
                </span>
            </div>
        </div>
    </div>
</div>

{{-- Produk --}}
<div class="sec-title">Produk Terlaris</div>
<table class="tbl">
    <thead>
        <tr>
            <th width="28">#</th>
            <th>Produk</th>
            <th class="r" width="45">Qty</th>
            <th class="r" width="130">Pendapatan</th>
            <th class="r" width="120">Keuntungan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($produkTerlaris as $i => $p)
        <tr>
            <td style="color:#94a3b8;">{{ $i + 1 }}</td>
            <td><strong>{{ $p->produk }}</strong></td>
            <td class="r">{{ $p->total_qty }}</td>
            <td class="r">Rp {{ number_format($p->total_pendapatan,0,',','.') }}</td>
            <td class="r" style="color:#16a34a; font-weight:600;">
                Rp {{ number_format($p->total_keuntungan,0,',','.') }}
            </td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;padding:16px;color:#94a3b8;">Tidak ada data</td></tr>
        @endforelse
    </tbody>
</table>

{{-- Invoice List --}}
<div class="sec-title">Daftar Invoice</div>
<table class="tbl">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>No Invoice</th>
            <th>Customer</th>
            <th class="r">Total</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($penjualans as $p)
        <tr>
            <td style="color:#64748b;">{{ $p->tanggal->format('d/m/Y') }}</td>
            <td><strong>{{ $p->no_faktur }}</strong></td>
            <td>{{ $p->customer }}</td>
            <td class="r">Rp {{ number_format($p->total,0,',','.') }}</td>
            <td>
                <span class="chip {{ $p->status_bayar === 'lunas' ? 'chip-green' : 'chip-yellow' }}">
                    {{ $p->status_bayar === 'lunas' ? 'Lunas' : 'DP' }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" style="text-align:right; color:#64748b;">Total</td>
            <td class="r">Rp {{ number_format($totalPenjualan,0,',','.') }}</td>
            <td></td>
        </tr>
    </tfoot>
</table>

<div class="page-footer">
    <div class="pf-l">Cacam Furniture &mdash; Laporan Keuangan</div>
    <div class="pf-r">Dicetak {{ now()->format('d/m/Y H:i') }}</div>
</div>
</body>
</html>
