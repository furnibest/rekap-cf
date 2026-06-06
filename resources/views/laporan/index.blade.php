@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')

{{-- Filter Periode --}}
<form class="row g-2 mb-4 align-items-end" method="GET">
    <input type="hidden" name="tab" value="{{ $activeTab }}">
    <div class="col-auto">
        <label class="form-label small">Dari</label>
        <input type="date" name="dari" class="form-control" value="{{ $dari->format('Y-m-d') }}">
    </div>
    <div class="col-auto">
        <label class="form-label small">Sampai</label>
        <input type="date" name="sampai" class="form-control" value="{{ $sampai->format('Y-m-d') }}">
    </div>
    <div class="col-auto"><button class="btn btn-primary">Tampilkan</button></div>
    <div class="col-auto ms-auto">
        <a href="{{ route('laporan.pdf', array_merge(request()->query(), ['tab' => $activeTab])) }}"
            class="btn btn-outline-danger" target="_blank">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
    </div>
</form>

{{-- TABS --}}
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'keuangan' ? 'active' : '' }}"
            href="{{ request()->fullUrlWithQuery(['tab' => 'keuangan']) }}">
            <i class="bi bi-cash-stack"></i> Laporan Keuangan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'produk' ? 'active' : '' }}"
            href="{{ request()->fullUrlWithQuery(['tab' => 'produk']) }}">
            <i class="bi bi-box-seam"></i> Laporan Produk
        </a>
    </li>
</ul>

{{-- ══════════════════════════════════════════════════ --}}
{{-- TAB 1: LAPORAN KEUANGAN                           --}}
{{-- ══════════════════════════════════════════════════ --}}
<div class="{{ $activeTab === 'keuangan' ? '' : 'd-none' }}">

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card stat-card p-3"><div class="text-muted small">Total Penjualan</div><div class="stat-value">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div></div></div>
        <div class="col-md-3"><div class="card stat-card p-3"><div class="text-muted small">Total Invoice</div><div class="stat-value">{{ $totalInvoice }}</div></div></div>
        <div class="col-md-3"><div class="card stat-card p-3"><div class="text-muted small">Cash</div><div class="stat-value">Rp {{ number_format($totalCash, 0, ',', '.') }}</div></div></div>
        <div class="col-md-3"><div class="card stat-card p-3"><div class="text-muted small">Transfer</div><div class="stat-value">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</div></div></div>
        <div class="col-md-3">
            <div class="card p-3 {{ $jumlahPiutang > 0 ? 'border-warning' : 'stat-card' }}">
                <div class="text-muted small">Total Piutang</div>
                <div class="fw-bold fs-5 {{ $jumlahPiutang > 0 ? 'text-warning' : '' }}">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
                <small class="text-muted">{{ $jumlahPiutang }} invoice DP belum lunas</small>
            </div>
        </div>
    </div>

    {{-- Laba Rugi --}}
    <div class="card mb-4">
        <div class="card-header bg-white fw-semibold">Laba Rugi Periode Ini</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <table class="table table-sm mb-0">
                        <tbody>
                            <tr class="table-light"><td colspan="2" class="fw-semibold">Pendapatan (Kas Masuk dari Invoice)</td></tr>
                            <tr><td>Pendapatan diterima</td><td class="text-end text-success">Rp {{ number_format($pendapatanKas, 0, ',', '.') }}</td></tr>
                            <tr class="table-light"><td colspan="2" class="fw-semibold">Pengeluaran</td></tr>
                            <tr><td>Bahan Baku</td><td class="text-end text-danger">Rp {{ number_format($totalBahanBaku, 0, ',', '.') }}</td></tr>
                            <tr><td>Transport</td><td class="text-end text-danger">Rp {{ number_format($totalTransport, 0, ',', '.') }}</td></tr>
                            <tr><td>Lain-lain</td><td class="text-end text-danger">Rp {{ number_format($totalLain, 0, ',', '.') }}</td></tr>
                            <tr class="fw-bold table-danger"><td>Total Pengeluaran</td><td class="text-end">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6 d-flex align-items-center justify-content-center">
                    <div class="text-center p-4 rounded border {{ $labaBersih >= 0 ? 'border-success bg-success bg-opacity-10' : 'border-danger bg-danger bg-opacity-10' }}" style="min-width:220px;">
                        <div class="text-muted small mb-1">Laba Bersih</div>
                        <div class="fw-bold" style="font-size:1.8rem; color:{{ $labaBersih >= 0 ? '#198754' : '#dc3545' }};">
                            Rp {{ number_format(abs($labaBersih), 0, ',', '.') }}
                        </div>
                        <div class="mt-1">
                            @if($labaBersih >= 0)
                                <span class="badge bg-success"><i class="bi bi-arrow-up"></i> Untung</span>
                            @else
                                <span class="badge bg-danger"><i class="bi bi-arrow-down"></i> Rugi</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Rekap Harian --}}
    <div class="card">
        <div class="card-header bg-white fw-semibold">Rekap Harian Invoice</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Tanggal</th><th>Jumlah Invoice</th><th>Total</th></tr></thead>
                    <tbody>
                        @forelse($rekapHarian as $r)
                        <tr><td>{{ $r['tanggal']->format('d/m/Y') }}</td><td>{{ $r['jumlah'] }}</td><td>Rp {{ number_format($r['total'], 0, ',', '.') }}</td></tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Tidak ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>{{-- end tab keuangan --}}

{{-- ══════════════════════════════════════════════════ --}}
{{-- TAB 2: LAPORAN PRODUK                             --}}
{{-- ══════════════════════════════════════════════════ --}}
<div class="{{ $activeTab === 'produk' ? '' : 'd-none' }}">

    {{-- Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card p-3">
                <div class="text-muted small">Total Pendapatan Produk</div>
                <div class="stat-value">Rp {{ number_format($laporanProduk->sum('total_pendapatan'), 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3" style="border-left:4px solid #dc3545;">
                <div class="text-muted small">Total Modal (Produksi + Aksesori)</div>
                <div class="fw-bold fs-4 text-danger">Rp {{ number_format($totalModalProduk, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 {{ $totalKeuntunganProduk >= 0 ? '' : 'border-danger' }}" style="border-left:4px solid #198754;">
                <div class="text-muted small">Total Keuntungan Produk</div>
                <div class="fw-bold fs-4 {{ $totalKeuntunganProduk >= 0 ? 'text-success' : 'text-danger' }}">
                    Rp {{ number_format($totalKeuntunganProduk, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel per produk --}}
    <div class="card">
        <div class="card-header bg-white fw-semibold">Detail Keuntungan Per Produk</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Qty</th>
                            <th>Harga Jual</th>
                            <th>Biaya Produksi</th>
                            <th>Biaya Aksesori</th>
                            <th>Keuntungan</th>
                            <th class="text-center">Margin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporanProduk as $p)
                        <tr>
                            <td class="fw-semibold">{{ $p->produk }}</td>
                            <td class="text-center">{{ $p->total_qty }}</td>
                            <td>Rp {{ number_format($p->total_pendapatan, 0, ',', '.') }}</td>
                            <td class="text-danger">Rp {{ number_format($p->total_biaya_produksi, 0, ',', '.') }}</td>
                            <td class="text-warning">
                                @if($p->total_biaya_aksesori > 0)
                                    Rp {{ number_format($p->total_biaya_aksesori, 0, ',', '.') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="{{ $p->total_keuntungan >= 0 ? 'text-success' : 'text-danger' }} fw-semibold">
                                Rp {{ number_format($p->total_keuntungan, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $p->margin >= 30 ? 'bg-success' : ($p->margin >= 10 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                    {{ $p->margin }}%
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                Belum ada data produk.<br>
                                <small>Pastikan biaya produksi sudah diisi saat input penjualan.</small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($laporanProduk->count() > 0)
                    <tfoot class="table-light fw-semibold">
                        <tr>
                            <td>Total</td>
                            <td class="text-center">{{ $laporanProduk->sum('total_qty') }}</td>
                            <td>Rp {{ number_format($laporanProduk->sum('total_pendapatan'), 0, ',', '.') }}</td>
                            <td class="text-danger">Rp {{ number_format($laporanProduk->sum('total_biaya_produksi'), 0, ',', '.') }}</td>
                            <td class="text-warning">Rp {{ number_format($laporanProduk->sum('total_biaya_aksesori'), 0, ',', '.') }}</td>
                            <td class="{{ $totalKeuntunganProduk >= 0 ? 'text-success' : 'text-danger' }}">
                                Rp {{ number_format($totalKeuntunganProduk, 0, ',', '.') }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

</div>{{-- end tab produk --}}

@endsection
