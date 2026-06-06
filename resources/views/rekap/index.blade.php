@extends('layouts.admin')

@section('title', 'Rekap Penjualan')

@section('content')
<form class="row g-2 mb-4" method="GET">
    <div class="col-auto">
        <select name="bulan" class="form-select">
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>{{ DateTime::createFromFormat('!m', $m)->format('F') }}</option>
            @endfor
        </select>
    </div>
    <div class="col-auto">
        <select name="tahun" class="form-select">
            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-primary">Tampilkan</button></div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card p-3">
            <div class="text-muted small">Total Penjualan</div>
            <div class="stat-value">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3">
            <div class="text-muted small">Jumlah Transaksi</div>
            <div class="stat-value">{{ number_format($totalTransaksi) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3">
            <div class="text-muted small">Rata-rata per Transaksi</div>
            <div class="stat-value">Rp {{ number_format($rataRata, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Rekap Harian</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Tanggal</th><th>Jumlah Transaksi</th><th>Total Penjualan</th></tr></thead>
                        <tbody>
                            @forelse($rekapHarian as $r)
                            <tr>
                                <td>{{ $r['tanggal']->format('d/m/Y') }}</td>
                                <td>{{ $r['jumlah_transaksi'] }}</td>
                                <td>Rp {{ number_format($r['total'], 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Tidak ada data penjualan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Produk Terlaris</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Produk</th><th>Qty</th><th>Pendapatan</th></tr></thead>
                        <tbody>
                            @forelse($produkTerlaris as $p)
                            <tr>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->total_qty }}</td>
                                <td>Rp {{ number_format($p->total_pendapatan, 0, ',', '.') }}</td>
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
</div>
@endsection
