@extends('layouts.admin')

@section('title', 'Laporan Keuangan')

@section('content')
<form class="row g-2 mb-4 align-items-end" method="GET">
    <div class="col-auto">
        <label class="form-label small text-muted">Dari Tanggal</label>
        <input type="date" name="dari" class="form-control" value="{{ $dariTanggal->format('Y-m-d') }}">
    </div>
    <div class="col-auto">
        <label class="form-label small text-muted">Sampai Tanggal</label>
        <input type="date" name="sampai" class="form-control" value="{{ $sampaiTanggal->format('Y-m-d') }}">
    </div>
    <div class="col-auto">
        <button class="btn btn-primary">Tampilkan</button>
    </div>
    <div class="col-auto ms-auto">
        <a href="{{ route('laporan-keuangan.pdf', request()->query()) }}" class="btn btn-outline-danger" target="_blank">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">Penjualan Kotor</div>
            <div class="stat-value">Rp {{ number_format($totalSubtotal, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">Total Diskon</div>
            <div class="stat-value">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">Pendapatan Bersih</div>
            <div class="stat-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">Transaksi</div>
            <div class="stat-value">{{ $jumlahTransaksi }} <small class="text-muted fs-6">/ {{ $penjualansBatal }} batal</small></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Pendapatan per Kategori</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Kategori</th><th>Qty</th><th>Pendapatan</th></tr></thead>
                        <tbody>
                            @forelse($pendapatanPerKategori as $k)
                            <tr>
                                <td>{{ $k->kategori }}</td>
                                <td>{{ $k->total_qty }}</td>
                                <td>Rp {{ number_format($k->total_pendapatan, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Rekap Harian</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Tanggal</th><th>Transaksi</th><th>Subtotal</th><th>Diskon</th><th>Total</th></tr></thead>
                        <tbody>
                            @forelse($rekapHarian as $r)
                            <tr>
                                <td>{{ $r['tanggal']->format('d/m/Y') }}</td>
                                <td>{{ $r['jumlah_transaksi'] }}</td>
                                <td>Rp {{ number_format($r['subtotal'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($r['diskon'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($r['total'], 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header bg-white fw-semibold">Daftar Transaksi (Selesai)</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>No Faktur</th><th>Tanggal</th><th>Pelanggan</th><th>Subtotal</th><th>Diskon</th><th>Total</th><th></th></tr></thead>
                <tbody>
                    @forelse($penjualansSelesai as $p)
                    <tr>
                        <td>{{ $p->no_faktur }}</td>
                        <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                        <td>{{ $p->customer->nama }}</td>
                        <td>Rp {{ number_format($p->subtotal, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($p->diskon, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('penjualans.pdf', $p) }}" class="btn btn-sm btn-outline-danger" target="_blank"><i class="bi bi-file-pdf"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
