@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">Saldo Kas</div>
            <div class="stat-value {{ $saldoKas < 0 ? 'text-danger' : '' }}">
                Rp {{ number_format($saldoKas, 0, ',', '.') }}
            </div>
            <small class="text-muted">Total uang di dompet</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">Pendapatan Bulan Ini</div>
            <div class="stat-value">Rp {{ number_format($totalPenjualanBulanIni, 0, ',', '.') }}</div>
            <small class="text-muted">{{ $totalInvoice }} invoice</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">Pengeluaran Bulan Ini</div>
            <div class="stat-value text-danger">Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</div>
            <small class="text-muted">Bahan baku, transport, dll</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 {{ $jumlahPiutang > 0 ? 'border-warning' : 'stat-card' }}">
            <div class="text-muted small">Total Piutang</div>
            <div class="fw-bold fs-4 {{ $jumlahPiutang > 0 ? 'text-warning' : '' }}">
                Rp {{ number_format($totalPiutang, 0, ',', '.') }}
            </div>
            <small class="text-muted">
                {{ $jumlahPiutang }} invoice DP belum lunas
                @if($jumlahPiutang > 0)
                    <a href="{{ route('admin-keuangan.index', ['tab' => 'invoice']) }}" class="ms-1">→ lihat</a>
                @endif
            </small>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Grafik Harian --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Penjualan Harian (Bulan Ini)</div>
            <div class="card-body"><canvas id="chartHarian" height="220"></canvas></div>
        </div>
    </div>
    {{-- Grafik Bulanan --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Penjualan Bulanan ({{ date('Y') }})</div>
            <div class="card-body"><canvas id="chartBulanan" height="220"></canvas></div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Piutang terlama --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Piutang / DP Belum Lunas</span>
                @if($jumlahPiutang > 0)
                <span class="badge bg-warning text-dark">{{ $jumlahPiutang }} invoice</span>
                @endif
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Tanggal</th><th>Customer</th><th>No Invoice</th><th>Sisa</th></tr></thead>
                    <tbody>
                        @forelse($piutangTerlama as $p)
                        <tr>
                            <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $p->customer }}</td>
                            <td><span class="text-muted small">{{ $p->no_faktur }}</span></td>
                            <td class="text-danger fw-semibold">Rp {{ number_format($p->sisa, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">
                            <i class="bi bi-check-circle text-success fs-4"></i><br>Semua invoice sudah lunas
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($jumlahPiutang > 5)
            <div class="card-footer text-center">
                <a href="{{ route('admin-keuangan.index', ['tab' => 'invoice']) }}" class="text-muted small">
                    Lihat semua {{ $jumlahPiutang }} piutang →
                </a>
            </div>
            @endif
        </div>
    </div>

    {{-- Aktivitas kas terakhir --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Aktivitas Kas Terakhir</span>
                <a href="{{ route('admin-keuangan.index', ['tab' => 'kas']) }}" class="text-muted small">Lihat semua →</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Tanggal</th><th>Keterangan</th><th>Masuk</th><th>Keluar</th></tr></thead>
                    <tbody>
                        @forelse($kasAktivitasTerakhir as $k)
                        <tr>
                            <td>{{ $k->tanggal->format('d/m/Y') }}</td>
                            <td>
                                <span class="text-truncate d-inline-block" style="max-width:140px;" title="{{ $k->keterangan }}">
                                    {{ $k->keterangan ?? '-' }}
                                </span>
                            </td>
                            <td>
                                @if($k->tipe === 'masuk')
                                    <span class="text-success fw-semibold">+Rp {{ number_format($k->jumlah, 0, ',', '.') }}</span>
                                @else <span class="text-muted">-</span> @endif
                            </td>
                            <td>
                                @if($k->tipe === 'keluar')
                                    <span class="text-danger fw-semibold">-Rp {{ number_format($k->jumlah, 0, ',', '.') }}</span>
                                @else <span class="text-muted">-</span> @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada aktivitas kas</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const chartOpts = {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
        y: { ticks: { callback: v => 'Rp ' + new Intl.NumberFormat('id-ID').format(v) } }
    }
};
new Chart(document.getElementById('chartHarian'), {
    type: 'bar',
    data: {
        labels: @json($labelsHarian),
        datasets: [{ label: 'Penjualan', data: @json($dataHarian), backgroundColor: '#4f46e5', borderRadius: 5 }]
    },
    options: chartOpts
});
new Chart(document.getElementById('chartBulanan'), {
    type: 'line',
    data: {
        labels: @json($labelsBulanan),
        datasets: [{ label: 'Penjualan', data: @json($dataBulanan), borderColor: '#4f46e5', backgroundColor: 'rgba(79,70,229,0.1)', fill: true, tension: 0.4, pointBackgroundColor: '#4f46e5', pointRadius: 4 }]
    },
    options: chartOpts
});
</script>
@endpush
