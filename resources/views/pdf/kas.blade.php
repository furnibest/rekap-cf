<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Kas {{ $bulanLabel }}</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 11px;
    color: #111;
    background: #fff;
    padding: 36px 40px;
}

/* ── PAGE HEADER ── */
.page-header { display: table; width: 100%; margin-bottom: 28px; }
.ph-left  { display: table-cell; vertical-align: bottom; }
.ph-right { display: table-cell; vertical-align: bottom; text-align: right; }
.doc-type {
    font-size: 9px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .15em; color: #94a3b8; margin-bottom: 6px;
}
.doc-name { font-size: 22px; font-weight: 700; color: #0f172a; line-height: 1; }
.doc-period { font-size: 12px; color: #64748b; margin-top: 4px; }
.company-name { font-size: 14px; font-weight: 700; color: #0f172a; }
.company-sub  { font-size: 10px; color: #94a3b8; margin-top: 2px; }
.print-time   { font-size: 10px; color: #94a3b8; margin-top: 6px; }

/* ── HEADER LINE ── */
.header-line { height: 3px; background: #0f172a; border-radius: 2px; margin-bottom: 28px; }

/* ── STAT CARDS ── */
.stats { display: table; width: 100%; border-collapse: separate;
         border-spacing: 0; margin-bottom: 28px; }
.stat-cell { display: table-cell; width: 33%; padding-right: 12px; }
.stat-cell:last-child { padding-right: 0; }
.stat-card {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 14px 16px;
    background: #f8fafc;
}
.stat-card.navy  { background: #0f172a; border-color: #0f172a; }
.stat-card.green { background: #f0fdf4; border-color: #bbf7d0; }
.stat-card.red   { background: #fef2f2; border-color: #fecaca; }
.sc-label { font-size: 9px; text-transform: uppercase; letter-spacing: .1em; color: #94a3b8; margin-bottom: 6px; }
.sc-value { font-size: 16px; font-weight: 700; color: #0f172a; }
.stat-card.navy  .sc-label { color: rgba(255,255,255,.45); }
.stat-card.navy  .sc-value { color: #fff; }
.stat-card.green .sc-label { color: #4ade80; }
.stat-card.green .sc-value { color: #16a34a; }
.stat-card.red   .sc-label { color: #f87171; }
.stat-card.red   .sc-value { color: #dc2626; }

/* ── SECTION LABEL ── */
.section-label {
    font-size: 9px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .12em; color: #94a3b8;
    margin-bottom: 10px;
    padding-bottom: 6px;
    border-bottom: 1px solid #f1f5f9;
}

/* ── TABLE ── */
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
.tbl td {
    padding: 9px 10px;
    border-bottom: 1px solid #f1f5f9;
    color: #334155;
}
.tbl td.r { text-align: right; }
.tbl tr:last-child td { border-bottom: none; }
.tbl tfoot td {
    padding: 10px;
    border-top: 1px solid #e2e8f0;
    font-weight: 700;
    background: #f8fafc;
}
.tbl tfoot td.r { text-align: right; }

/* ── BADGE ── */
.chip {
    display: inline-block; padding: 2px 8px;
    border-radius: 20px; font-size: 9px; font-weight: 600;
}
.chip-green  { background: #dcfce7; color: #166534; }
.chip-blue   { background: #dbeafe; color: #1d4ed8; }
.chip-yellow { background: #fef9c3; color: #854d0e; }
.chip-sky    { background: #e0f2fe; color: #0369a1; }
.chip-gray   { background: #f1f5f9; color: #475569; }

/* ── PAGE FOOTER ── */
.page-footer {
    margin-top: 36px;
    padding-top: 14px;
    border-top: 1px solid #f1f5f9;
    display: table; width: 100%;
}
.pf-left  { display: table-cell; font-size: 10px; color: #94a3b8; }
.pf-right { display: table-cell; text-align: right; font-size: 10px; color: #94a3b8; }
</style>
</head>
<body>

{{-- Page Header --}}
<div class="page-header">
    <div class="ph-left">
        <div class="doc-type">Cacam Furniture</div>
        <div class="doc-name">Laporan Kas</div>
        <div class="doc-period">{{ $bulanLabel }}</div>
    </div>
    <div class="ph-right">
        <div class="company-name">Ringkasan Keuangan</div>
        <div class="print-time">Dicetak {{ date('d/m/Y H:i') }}</div>
    </div>
</div>
<div class="header-line"></div>

{{-- Stats --}}
<div class="stats">
    <div class="stat-cell">
        <div class="stat-card green">
            <div class="sc-label">Total Masuk</div>
            <div class="sc-value">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="stat-cell">
        <div class="stat-card red">
            <div class="sc-label">Total Keluar</div>
            <div class="sc-value">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="stat-cell">
        <div class="stat-card navy">
            <div class="sc-label">Saldo</div>
            <div class="sc-value">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

{{-- Transaksi --}}
<div class="section-label">Riwayat Transaksi</div>
@php
$chips = [
    'pendapatan'  => ['label' => 'Pendapatan',  'cls' => 'chip-green'],
    'tambah_dana' => ['label' => 'Tambah Dana', 'cls' => 'chip-blue'],
    'bahan_baku'  => ['label' => 'Bahan Baku',  'cls' => 'chip-yellow'],
    'transport'   => ['label' => 'Transport',   'cls' => 'chip-sky'],
    'lain'        => ['label' => 'Lain-lain',   'cls' => 'chip-gray'],
];
@endphp
<table class="tbl">
    <thead>
        <tr>
            <th width="28">No</th>
            <th width="72">Tanggal</th>
            <th width="90">Kategori</th>
            <th>Keterangan</th>
            <th class="r" width="110">Masuk</th>
            <th class="r" width="110">Keluar</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transaksi as $i => $t)
        @php $chip = $chips[$t->kategori] ?? ['label' => $t->kategori, 'cls' => 'chip-gray']; @endphp
        <tr>
            <td style="color:#94a3b8; font-size:10px;">{{ $i + 1 }}</td>
            <td style="color:#64748b;">{{ $t->tanggal->format('d/m/Y') }}</td>
            <td><span class="chip {{ $chip['cls'] }}">{{ $chip['label'] }}</span></td>
            <td>{{ $t->keterangan ?? '—' }}</td>
            <td class="r" style="{{ $t->tipe==='masuk' ? 'color:#16a34a;font-weight:600;' : 'color:#cbd5e1;' }}">
                @if($t->tipe === 'masuk') Rp {{ number_format($t->jumlah,0,',','.') }} @else — @endif
            </td>
            <td class="r" style="{{ $t->tipe==='keluar' ? 'color:#dc2626;font-weight:600;' : 'color:#cbd5e1;' }}">
                @if($t->tipe === 'keluar') Rp {{ number_format($t->jumlah,0,',','.') }} @else — @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:20px;color:#94a3b8;">Tidak ada transaksi</td></tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4" style="text-align:right; color:#64748b;">Total</td>
            <td class="r" style="color:#16a34a;">Rp {{ number_format($totalMasuk,0,',','.') }}</td>
            <td class="r" style="color:#dc2626;">Rp {{ number_format($totalKeluar,0,',','.') }}</td>
        </tr>
        <tr>
            <td colspan="4" style="text-align:right; color:#64748b;">Saldo Akhir</td>
            <td colspan="2" class="r" style="font-size:13px; color:{{ $saldo>=0 ? '#16a34a' : '#dc2626' }};">
                Rp {{ number_format($saldo,0,',','.') }}
            </td>
        </tr>
    </tfoot>
</table>

<div class="page-footer">
    <div class="pf-left">Cacam Furniture &mdash; Laporan Kas {{ $bulanLabel }}</div>
    <div class="pf-right">Dokumen ini dibuat secara otomatis oleh sistem</div>
</div>

</body>
</html>
