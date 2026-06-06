@extends('layouts.admin')

@section('title', 'Transaksi Penjualan Baru')

@section('content')
<form action="{{ route('penjualans.store') }}" method="POST" id="formPenjualan">
    @csrf
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white fw-semibold">Informasi Transaksi</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Pelanggan</label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">Pilih pelanggan</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Diskon (Rp)</label>
                        <input type="number" name="diskon" id="diskon" class="form-control" value="{{ old('diskon', 0) }}" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between"><span>Subtotal</span><strong id="displaySubtotal">Rp 0</strong></div>
                    <div class="d-flex justify-content-between"><span>Diskon</span><strong id="displayDiskon">Rp 0</strong></div>
                    <div class="d-flex justify-content-between fs-5 mt-2"><span>Total</span><strong class="text-primary" id="displayTotal">Rp 0</strong></div>
                    <button type="submit" class="btn btn-primary w-100 mt-3"><i class="bi bi-check-lg"></i> Simpan Transaksi</button>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Item Produk</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddItem"><i class="bi bi-plus-lg"></i> Tambah Item</button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" id="itemsTable">
                            <thead><tr><th>Produk</th><th width="100">Qty</th><th>Harga</th><th>Subtotal</th><th width="50"></th></tr></thead>
                            <tbody id="itemsBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<template id="itemTemplate">
    <tr class="item-row">
        <td>
            <select name="items[INDEX][product_id]" class="form-select form-select-sm product-select" required>
                <option value="">Pilih produk</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" data-harga="{{ $p->harga }}" data-stok="{{ $p->stok }}">
                        {{ $p->kode }} - {{ $p->nama }} (Stok: {{ $p->stok }})
                    </option>
                @endforeach
            </select>
        </td>
        <td><input type="number" name="items[INDEX][qty]" class="form-control form-control-sm qty-input" min="1" value="1" required></td>
        <td class="harga-cell">Rp 0</td>
        <td class="subtotal-cell">Rp 0</td>
        <td><button type="button" class="btn btn-sm btn-outline-danger btn-remove"><i class="bi bi-trash"></i></button></td>
    </tr>
</template>
@endsection

@push('scripts')
<script>
let itemIndex = 0;

function formatRupiah(num) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
}

function updateTotals() {
    let subtotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const select = row.querySelector('.product-select');
        const qty = parseInt(row.querySelector('.qty-input').value) || 0;
        const harga = select.selectedOptions[0]?.dataset.harga ? parseFloat(select.selectedOptions[0].dataset.harga) : 0;
        const itemSub = harga * qty;
        row.querySelector('.harga-cell').textContent = formatRupiah(harga);
        row.querySelector('.subtotal-cell').textContent = formatRupiah(itemSub);
        subtotal += itemSub;
    });
    const diskon = parseFloat(document.getElementById('diskon').value) || 0;
    document.getElementById('displaySubtotal').textContent = formatRupiah(subtotal);
    document.getElementById('displayDiskon').textContent = formatRupiah(diskon);
    document.getElementById('displayTotal').textContent = formatRupiah(Math.max(0, subtotal - diskon));
}

function addItem() {
    const template = document.getElementById('itemTemplate').innerHTML.replace(/INDEX/g, itemIndex++);
    document.getElementById('itemsBody').insertAdjacentHTML('beforeend', template);
    updateTotals();
}

document.getElementById('btnAddItem').addEventListener('click', addItem);
document.getElementById('diskon').addEventListener('input', updateTotals);
document.getElementById('itemsBody').addEventListener('change', updateTotals);
document.getElementById('itemsBody').addEventListener('input', updateTotals);
document.getElementById('itemsBody').addEventListener('click', function(e) {
    if (e.target.closest('.btn-remove')) {
        e.target.closest('.item-row').remove();
        updateTotals();
    }
});

addItem();
</script>
@endpush
