@extends('layouts.admin')

@section('title', 'Detail Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Faktur: {{ $penjualan->no_faktur }}</h5>
    <div>
        @if($penjualan->status == 'selesai')
        <a href="{{ route('penjualans.pdf', $penjualan) }}" class="btn btn-danger btn-sm" target="_blank">
            <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
        </a>
        @endif
        <a href="{{ route('penjualans.index') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <p><strong>Tanggal:</strong> {{ $penjualan->tanggal->format('d F Y') }}</p>
                <p><strong>Pelanggan:</strong> {{ $penjualan->customer->nama }}</p>
                <p><strong>Telepon:</strong> {{ $penjualan->customer->telepon ?? '-' }}</p>
                <p><strong>Status:</strong>
                    @if($penjualan->status == 'selesai')
                        <span class="badge bg-success">Selesai</span>
                    @else
                        <span class="badge bg-danger">Batal</span>
                    @endif
                </p>
                @if($penjualan->catatan)
                <p><strong>Catatan:</strong> {{ $penjualan->catatan }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
                        <tbody>
                            @foreach($penjualan->details as $detail)
                            <tr>
                                <td>{{ $detail->product->nama }} ({{ $detail->product->kode }})</td>
                                <td>{{ $detail->qty }}</td>
                                <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr><td colspan="3" class="text-end">Subtotal</td><td>Rp {{ number_format($penjualan->subtotal, 0, ',', '.') }}</td></tr>
                            <tr><td colspan="3" class="text-end">Diskon</td><td>Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}</td></tr>
                            <tr><td colspan="3" class="text-end fw-bold">Total</td><td class="fw-bold">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td></tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
