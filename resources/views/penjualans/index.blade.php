@extends('layouts.admin')

@section('title', 'Input Penjualan')

@section('content')
<div class="card mb-4">
    <div class="card-header bg-white fw-semibold">Form Input Penjualan</div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('penjualans.store') }}" method="POST" enctype="multipart/form-data" id="formPenjualan">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">No Invoice</label>
                    <input type="text" class="form-control" value="{{ $noInvoicePreview }}" readonly>
                    <small class="text-muted">Nomor otomatis saat disimpan</small>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Customer</label>
                    <input type="text" name="customer" class="form-control" value="{{ old('customer') }}" required placeholder="Nama pelanggan">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Metode Bayar</label>
                    <select name="metode_bayar" id="metodeBayar" class="form-select" required>
                        <option value="cash" {{ old('metode_bayar') == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="transfer" {{ old('metode_bayar') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                    </select>
                </div>
                <div class="col-md-6" id="buktiTransferWrap">
                    <label class="form-label">Upload Bukti Transfer <span class="text-muted">(opsional)</span></label>
                    <input type="file" name="bukti_transfer" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}" placeholder="Catatan tambahan">
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <strong>Detail Produk</strong>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddItem"><i class="bi bi-plus-lg"></i> Tambah Baris</button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered" id="itemsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th width="70">Qty</th>
                            <th width="140">Harga Jual</th>
                            <th width="140">Biaya Produksi</th>
                            <th width="130">Biaya Aksesori<br><small class="fw-normal text-muted">(opsional)</small></th>
                            <th width="130">Keuntungan</th>
                            <th width="130">Subtotal</th>
                            <th width="40"></th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody"></tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Grand Total</td>
                            <td class="fw-bold text-success" id="grandKeuntungan">Rp 0</td>
                            <td class="fw-bold text-primary" id="grandTotal">Rp 0</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Status Pembayaran --}}
            <hr>
            <div class="mb-3">
                <label class="form-label fw-semibold">Status Pembayaran</label>
                <div class="d-flex gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status_bayar" id="statusLunas" value="lunas"
                            {{ old('status_bayar', 'lunas') === 'lunas' ? 'checked' : '' }}>
                        <label class="form-check-label" for="statusLunas">
                            <span class="badge bg-success fs-6 px-3 py-2">Lunas</span>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status_bayar" id="statusDp" value="dp"
                            {{ old('status_bayar') === 'dp' ? 'checked' : '' }}>
                        <label class="form-check-label" for="statusDp">
                            <span class="badge bg-warning text-dark fs-6 px-3 py-2">DP / Uang Muka</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Field DP --}}
            <div id="dpSection" style="display:none;">
                <div class="row g-3 p-3 bg-warning bg-opacity-10 rounded border border-warning mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Nominal DP (Uang Muka)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="dp" id="dpInput" class="form-control"
                                value="{{ old('dp') }}" min="0" placeholder="0">
                        </div>
                        <div class="invalid-feedback">DP tidak boleh melebihi total.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Sisa Tagihan</label>
                        <input type="text" id="sisaDisplay" class="form-control bg-light text-danger fw-semibold" readonly placeholder="Rp 0">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <small class="text-muted">Sisa = Grand Total &minus; DP</small>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Invoice</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-semibold">Riwayat Transaksi</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>No Invoice</th>
                        <th>Customer</th>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Total</th>
                        <th>Status Bayar</th>
                        <th>DP</th>
                        <th>Sisa</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $row)
                    <tr>
                        <td>{{ $row->penjualan->tanggal->format('d/m/Y') }}</td>
                        <td>{{ $row->penjualan->no_faktur }}</td>
                        <td>{{ $row->penjualan->customer }}</td>
                        <td>{{ $row->produk }}</td>
                        <td>{{ $row->qty }}</td>
                        <td>Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($row->subtotal, 0, ',', '.') }}</td>
                        <td>
                            @if($row->penjualan->status_bayar === 'lunas')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-warning text-dark">DP</span>
                            @endif
                        </td>
                        <td>
                            @if($row->penjualan->status_bayar === 'dp')
                                Rp {{ number_format($row->penjualan->dp, 0, ',', '.') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($row->penjualan->status_bayar === 'dp')
                                <span class="text-danger fw-semibold">Rp {{ number_format($row->penjualan->sisa, 0, ',', '.') }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $row->penjualan->keterangan ?? '-' }}</td>
                        <td>
                            <a href="{{ route('penjualans.pdf', $row->penjualan) }}" class="btn btn-sm btn-outline-danger" target="_blank" title="Cetak PDF"><i class="bi bi-file-pdf"></i></a>
                            @if($loop->first || $riwayat->get($loop->index - 1)?->penjualan_id !== $row->penjualan_id)
                            <form action="{{ route('penjualans.destroy', $row->penjualan) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus invoice ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-secondary" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="12" class="text-center text-muted py-4">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($riwayat->hasPages())
    <div class="card-footer">{{ $riwayat->links() }}</div>
    @endif
</div>

<template id="itemTemplate">
    <tr class="item-row">
        <td><input type="text" name="items[INDEX][produk]" class="form-control form-control-sm" required placeholder="Nama produk"></td>
        <td><input type="number" name="items[INDEX][qty]" class="form-control form-control-sm qty-input" min="1" value="1" required></td>
        <td><input type="number" name="items[INDEX][harga]" class="form-control form-control-sm harga-input" min="0" required placeholder="0"></td>
        <td><input type="number" name="items[INDEX][biaya_produksi]" class="form-control form-control-sm biaya-produksi-input" min="0" required placeholder="0"></td>
        <td><input type="number" name="items[INDEX][biaya_aksesori]" class="form-control form-control-sm biaya-aksesori-input" min="0" placeholder="0"></td>
        <td class="keuntungan-cell align-middle text-success fw-semibold">Rp 0</td>
        <td class="subtotal-cell align-middle">Rp 0</td>
        <td><button type="button" class="btn btn-sm btn-outline-danger btn-remove"><i class="bi bi-trash"></i></button></td>
    </tr>
</template>
@endsection

@push('scripts')
<script>
let itemIndex = 0;
function formatRupiah(n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(n); }

function getGrandTotal() {
    let grand = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const qty   = parseFloat(row.querySelector('.qty-input').value) || 0;
        const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
        grand += qty * harga;
    });
    return grand;
}

function updateTotals() {
    let grandTotal = 0;
    let grandKeuntungan = 0;

    document.querySelectorAll('.item-row').forEach(row => {
        const qty      = parseFloat(row.querySelector('.qty-input').value) || 0;
        const harga    = parseFloat(row.querySelector('.harga-input').value) || 0;
        const biayaProd= parseFloat(row.querySelector('.biaya-produksi-input').value) || 0;
        const biayaAks = parseFloat(row.querySelector('.biaya-aksesori-input').value) || 0;
        const sub      = qty * harga;
        const untung   = sub - biayaProd - biayaAks;

        row.querySelector('.subtotal-cell').textContent    = formatRupiah(sub);
        row.querySelector('.keuntungan-cell').textContent  = formatRupiah(untung);
        row.querySelector('.keuntungan-cell').style.color  = untung >= 0 ? '#198754' : '#dc3545';

        grandTotal      += sub;
        grandKeuntungan += untung;
    });

    document.getElementById('grandTotal').textContent      = formatRupiah(grandTotal);
    document.getElementById('grandKeuntungan').textContent = formatRupiah(grandKeuntungan);
    document.getElementById('grandKeuntungan').style.color = grandKeuntungan >= 0 ? '#198754' : '#dc3545';
    updateSisa();
}

function updateSisa() {
    const total = getGrandTotal();
    const dp    = parseFloat(document.getElementById('dpInput').value) || 0;
    const sisa  = total - dp;
    document.getElementById('sisaDisplay').value = formatRupiah(sisa >= 0 ? sisa : 0);
    if (dp > total) {
        document.getElementById('dpInput').classList.add('is-invalid');
    } else {
        document.getElementById('dpInput').classList.remove('is-invalid');
    }
}

function toggleDpSection() {
    const isDp = document.getElementById('statusDp').checked;
    const section = document.getElementById('dpSection');
    section.style.display = isDp ? 'block' : 'none';
    document.getElementById('dpInput').required = isDp;
    if (!isDp) {
        document.getElementById('dpInput').value = '';
        document.getElementById('sisaDisplay').value = '';
    }
}

function addItem() {
    document.getElementById('itemsBody').insertAdjacentHTML('beforeend',
        document.getElementById('itemTemplate').innerHTML.replace(/INDEX/g, itemIndex++));
    updateTotals();
}

document.getElementById('btnAddItem').addEventListener('click', addItem);
document.getElementById('itemsBody').addEventListener('input', updateTotals);
document.getElementById('itemsBody').addEventListener('click', e => {
    if (e.target.closest('.btn-remove')) {
        e.target.closest('.item-row').remove();
        updateTotals();
    }
});
document.getElementById('statusLunas').addEventListener('change', toggleDpSection);
document.getElementById('statusDp').addEventListener('change', toggleDpSection);
document.getElementById('dpInput').addEventListener('input', updateSisa);

addItem();
toggleDpSection();
</script>
@endpush
