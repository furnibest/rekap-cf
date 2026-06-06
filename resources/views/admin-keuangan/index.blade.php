@extends('layouts.admin')

@section('title', 'Administrasi Keuangan')

@section('content')

{{-- Filter Bulan/Tahun --}}
<form class="row g-2 mb-4 align-items-end" method="GET">
    <input type="hidden" name="tab" value="{{ $activeTab }}">
    <div class="col-auto">
        <label class="form-label small">Bulan</label>
        <select name="bulan" class="form-select">
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>{{ DateTime::createFromFormat('!m', $m)->format('F') }}</option>
            @endfor
        </select>
    </div>
    <div class="col-auto">
        <label class="form-label small">Tahun</label>
        <select name="tahun" class="form-select">
            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-primary">Tampilkan</button></div>
</form>

{{-- TABS --}}
<ul class="nav nav-tabs mb-4" id="keuanganTab">
    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'invoice' ? 'active' : '' }}"
            href="{{ request()->fullUrlWithQuery(['tab' => 'invoice']) }}">
            <i class="bi bi-receipt"></i> Transaksi Penjualan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $activeTab === 'kas' ? 'active' : '' }}"
            href="{{ request()->fullUrlWithQuery(['tab' => 'kas']) }}">
            <i class="bi bi-wallet2"></i> Kas & Dompet
            @if($saldo < 0)<span class="badge bg-danger ms-1">!</span>@endif
        </a>
    </li>
</ul>

{{-- ══════════════════════════════════════════════════ --}}
{{-- TAB 1 : TRANSAKSI PENJUALAN (INVOICE)             --}}
{{-- ══════════════════════════════════════════════════ --}}
<div class="{{ $activeTab === 'invoice' ? '' : 'd-none' }}">

    {{-- Summary Cards Invoice --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <div class="text-muted small">Total Pendapatan</div>
                <div class="stat-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <div class="text-muted small">Cash</div>
                <div class="stat-value">Rp {{ number_format($totalCash, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <div class="text-muted small">Transfer</div>
                <div class="stat-value">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <div class="text-muted small">Jumlah Invoice</div>
                <div class="stat-value">{{ $jumlahInvoice }}
                    <small class="text-danger fs-6">{{ $belumUploadBukti ? "($belumUploadBukti belum upload bukti)" : '' }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-warning">
                <div class="text-muted small">Total DP Diterima</div>
                <div class="fw-bold fs-5 text-warning">Rp {{ number_format($totalDp, 0, ',', '.') }}</div>
                <small class="text-muted">{{ $jumlahDp }} invoice DP bulan ini</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-danger">
                <div class="text-muted small">Total Piutang / Sisa Tagihan</div>
                <div class="fw-bold fs-5 text-danger">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
                <small class="text-muted">Sisa yang belum dilunasi customer</small>
            </div>
        </div>
    </div>

    {{-- Rekap Harian --}}
    <div class="card mb-4">
        <div class="card-header bg-white fw-semibold">Rekap Harian</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Tanggal</th><th>Cash</th><th>Transfer</th><th>Total</th></tr></thead>
                    <tbody>
                        @forelse($pendapatanHarian as $r)
                        <tr>
                            <td>{{ $r['tanggal']->format('d/m/Y') }}</td>
                            <td>Rp {{ number_format($r['cash'], 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($r['transfer'], 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($r['total'], 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Daftar Invoice --}}
    <div class="card mb-4">
        <div class="card-header bg-white fw-semibold">Daftar Invoice & Bukti Transfer</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th><th>No Invoice</th><th>Customer</th>
                            <th>Total</th><th>Status Bayar</th><th>DP</th><th>Sisa</th>
                            <th>Metode</th><th>Bukti Transfer</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penjualans as $p)
                        <tr>
                            <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $p->no_faktur }}</td>
                            <td>{{ $p->customer }}</td>
                            <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                            <td>
                                @if($p->status_bayar === 'lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @else
                                    <span class="badge bg-warning text-dark">DP</span>
                                @endif
                            </td>
                            <td>
                                @if($p->status_bayar === 'dp') Rp {{ number_format($p->dp, 0, ',', '.') }}
                                @else <span class="text-muted">-</span> @endif
                            </td>
                            <td>
                                @if($p->status_bayar === 'dp')
                                    <span class="text-danger fw-semibold">Rp {{ number_format($p->sisa, 0, ',', '.') }}</span>
                                @else <span class="text-muted">-</span> @endif
                            </td>
                            <td><span class="badge {{ $p->metode_bayar == 'cash' ? 'bg-success' : 'bg-info' }}">{{ ucfirst($p->metode_bayar) }}</span></td>
                            <td>
                                @if($p->bukti_transfer)
                                    <a href="{{ asset('storage/' . $p->bukti_transfer) }}" target="_blank" class="btn btn-sm btn-outline-success"><i class="bi bi-eye"></i> Lihat</a>
                                @elseif($p->metode_bayar == 'transfer')
                                    <span class="text-warning">Belum upload</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('penjualans.pdf', $p) }}" class="btn btn-sm btn-outline-danger" target="_blank"><i class="bi bi-file-pdf"></i></a>
                                @if($p->metode_bayar == 'transfer' && !$p->bukti_transfer)
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#uploadModal{{ $p->id }}"><i class="bi bi-upload"></i></button>
                                @endif
                                @if($p->status_bayar === 'dp')
                                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#lunasModal{{ $p->id }}" title="Lunasi DP"><i class="bi bi-check-circle"></i></button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="10" class="text-center text-muted py-4">Tidak ada data invoice</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Upload Bukti & Lunasi — di luar tabel agar HTML valid --}}
    @foreach($penjualans as $p)
        @if($p->metode_bayar == 'transfer' && !$p->bukti_transfer)
        <div class="modal fade" id="uploadModal{{ $p->id }}" tabindex="-1">
            <div class="modal-dialog">
                <form action="{{ route('admin-keuangan.upload', $p) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Upload Bukti — {{ $p->no_faktur }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="file" name="bukti_transfer" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        @if($p->status_bayar === 'dp')
        <div class="modal fade" id="lunasModal{{ $p->id }}" tabindex="-1">
            <div class="modal-dialog">
                <form action="{{ route('penjualans.lunasi', $p) }}" method="POST" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-check-circle text-success"></i> Lunasi DP — {{ $p->no_faktur }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-3">Customer: <strong>{{ $p->customer }}</strong></p>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Invoice</span><strong>Rp {{ number_format($p->total, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>DP Sudah Dibayar</span><span class="text-success fw-semibold">Rp {{ number_format($p->dp, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 fw-bold border-top pt-2">
                            <span>Sisa yang Harus Dilunasi</span><span class="text-danger">Rp {{ number_format($p->sisa, 0, ',', '.') }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Pelunasan</label>
                            <input type="date" name="tanggal_lunas" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i> Konfirmasi Lunas</button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    @endforeach

    {{-- Invoice DP --}}
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Invoice DP / Piutang Bulan Ini</span>
            <span class="badge bg-warning text-dark">{{ $jumlahDp }} Invoice DP</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>Tanggal</th><th>No Invoice</th><th>Customer</th><th>Total</th><th>DP Dibayar</th><th>Sisa Tagihan</th><th>Metode</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($invoiceDp as $p)
                        <tr>
                            <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $p->no_faktur }}</td>
                            <td>{{ $p->customer }}</td>
                            <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                            <td class="text-success fw-semibold">Rp {{ number_format($p->dp, 0, ',', '.') }}</td>
                            <td class="text-danger fw-semibold">Rp {{ number_format($p->sisa, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $p->metode_bayar == 'cash' ? 'bg-success' : 'bg-info' }}">{{ ucfirst($p->metode_bayar) }}</span></td>
                            <td><a href="{{ route('penjualans.pdf', $p) }}" class="btn btn-sm btn-outline-danger" target="_blank"><i class="bi bi-file-pdf"></i></a></td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada invoice DP bulan ini</td></tr>
                        @endforelse
                    </tbody>
                    @if($jumlahDp > 0)
                    <tfoot class="table-light fw-semibold">
                        <tr>
                            <td colspan="4" class="text-end">Total:</td>
                            <td class="text-success">Rp {{ number_format($totalDp, 0, ',', '.') }}</td>
                            <td class="text-danger">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

</div>{{-- end tab invoice --}}

{{-- ══════════════════════════════════════════════════ --}}
{{-- TAB 2 : KAS & DOMPET                              --}}
{{-- ══════════════════════════════════════════════════ --}}
<div class="{{ $activeTab === 'kas' ? '' : 'd-none' }}">

    {{-- Saldo Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3" style="border-left: 4px solid #c9a96e;">
                <div class="text-muted small mb-1">Saldo Saat Ini</div>
                <div class="fw-bold fs-3 {{ $saldo >= 0 ? 'text-success' : 'text-danger' }}">
                    Rp {{ number_format($saldo, 0, ',', '.') }}
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3" style="border-left: 4px solid #198754;">
                <div class="text-muted small mb-1">Total Uang Masuk</div>
                <div class="fw-bold fs-4 text-success">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3" style="border-left: 4px solid #dc3545;">
                <div class="text-muted small mb-1">Total Uang Keluar</div>
                <div class="fw-bold fs-4 text-danger">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    {{-- Form Input --}}
    <div class="row g-4 mb-4">
        {{-- Tambah Dana --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header fw-semibold text-success" style="background: rgba(25,135,84,.08);">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Dana
                </div>
                <div class="card-body p-0">
                    <form action="{{ route('kas.tambah-dana') }}" method="POST">
                        @csrf
                        <table class="table table-bordered mb-0">
                            <thead class="table-light">
                                <tr><th>Tanggal</th><th>Jumlah (Rp)</th><th>Keterangan</th><th width="50"></th></tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><input type="date" name="tanggal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required></td>
                                    <td><input type="number" name="jumlah" class="form-control form-control-sm" min="1" placeholder="0" required></td>
                                    <td><input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Modal awal, investor..."></td>
                                    <td class="text-center align-middle"><button type="submit" class="btn btn-success btn-sm"><i class="bi bi-plus-lg"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </form>
                </div>
            </div>
        </div>

        {{-- Catat Pengeluaran --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header fw-semibold text-danger" style="background: rgba(220,53,69,.08);">
                    <i class="bi bi-dash-circle-fill"></i> Catat Pengeluaran
                </div>
                <div class="card-body p-0">
                    <form action="{{ route('kas.pengeluaran') }}" method="POST">
                        @csrf
                        <table class="table table-bordered mb-0">
                            <thead class="table-light">
                                <tr><th>Tanggal</th><th>Kategori</th><th>Jumlah (Rp)</th><th>Keterangan</th><th width="50"></th></tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><input type="date" name="tanggal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required></td>
                                    <td>
                                        <select name="kategori" class="form-select form-select-sm" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="bahan_baku">Bahan Baku</option>
                                            <option value="transport">Transport</option>
                                            <option value="lain">Lain-lain</option>
                                        </select>
                                    </td>
                                    <td><input type="number" name="jumlah" class="form-control form-control-sm" min="1" placeholder="0" required></td>
                                    <td><input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Keterangan..."></td>
                                    <td class="text-center align-middle"><button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-plus-lg"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Riwayat Kas --}}
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Riwayat Transaksi Kas</span>
            <form method="GET" action="{{ route('admin-keuangan.kas-pdf') }}" target="_blank" class="d-flex gap-2 align-items-center">
                <select name="bulan" class="form-select form-select-sm" style="width:130px;">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ date('n') == $m ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                        </option>
                    @endfor
                </select>
                <select name="tahun" class="form-select form-select-sm" style="width:90px;">
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
                <button type="submit" class="btn btn-sm btn-outline-danger text-nowrap">
                    <i class="bi bi-file-pdf"></i> Cetak PDF
                </button>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th><th>Kategori</th><th>Keterangan</th>
                            <th>Uang Masuk</th><th>Uang Keluar</th><th width="60">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiKas as $t)
                        <tr>
                            <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                            <td>
                                @php
                                    $labelMap = [
                                        'pendapatan'  => ['label' => 'Pendapatan',  'color' => 'bg-success'],
                                        'tambah_dana' => ['label' => 'Tambah Dana', 'color' => 'bg-primary'],
                                        'bahan_baku'  => ['label' => 'Bahan Baku',  'color' => 'bg-warning text-dark'],
                                        'transport'   => ['label' => 'Transport',   'color' => 'bg-info text-dark'],
                                        'lain'        => ['label' => 'Lain-lain',   'color' => 'bg-secondary'],
                                    ];
                                    $lbl = $labelMap[$t->kategori] ?? ['label' => ucfirst($t->kategori), 'color' => 'bg-secondary'];
                                @endphp
                                <span class="badge {{ $lbl['color'] }}">{{ $lbl['label'] }}</span>
                                @if($t->penjualan_id)
                                    <span class="badge bg-light text-muted border ms-1" style="font-size:10px;">invoice</span>
                                @endif
                            </td>
                            <td>{{ $t->keterangan ?? '-' }}</td>
                            <td>
                                @if($t->tipe === 'masuk')
                                    <span class="text-success fw-semibold">+ Rp {{ number_format($t->jumlah, 0, ',', '.') }}</span>
                                @else <span class="text-muted">-</span> @endif
                            </td>
                            <td>
                                @if($t->tipe === 'keluar')
                                    <span class="text-danger fw-semibold">- Rp {{ number_format($t->jumlah, 0, ',', '.') }}</span>
                                @else <span class="text-muted">-</span> @endif
                            </td>
                            <td>
                                @if(!$t->penjualan_id)
                                <form action="{{ route('kas.destroy', $t) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-trash"></i></button>
                                </form>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-5">Belum ada transaksi kas</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light fw-semibold">
                        <tr>
                            <td colspan="3" class="text-end">Total Keseluruhan:</td>
                            <td class="text-success">+ Rp {{ number_format($totalMasuk, 0, ',', '.') }}</td>
                            <td class="text-danger">- Rp {{ number_format($totalKeluar, 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @if($transaksiKas->hasPages())
        <div class="card-footer">{{ $transaksiKas->links() }}</div>
        @endif
    </div>

</div>{{-- end tab kas --}}

@endsection
