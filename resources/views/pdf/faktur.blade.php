<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Invoice {{ $penjualan->no_faktur }}</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 11px;
    color: #111;
    background: #fff;
    padding: 48px 52px;
}

/* ── TOP ── */
.top { display: table; width: 100%; margin-bottom: 6px; }
.top-left  { display: table-cell; vertical-align: top; }
.top-right { display: table-cell; vertical-align: top; text-align: right; }
.order-label { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; color: #111; }
.order-number { font-size: 13px; font-weight: 700; color: #111; margin-top: 2px; }
.invoice-word { font-size: 36px; font-weight: 700; color: #111; letter-spacing: -1px; line-height: 1; }

/* ── DIVIDER ── */
.line { border: none; border-top: 1.5px solid #111; margin: 14px 0 24px; }
.line-thin { border: none; border-top: 1px solid #ddd; margin: 0; }

/* ── BILL TO / DATE ── */
.meta { display: table; width: 100%; margin-bottom: 32px; }
.meta-left  { display: table-cell; vertical-align: top; width: 60%; }
.meta-right { display: table-cell; vertical-align: top; text-align: right; }
.meta-eyebrow { font-size: 9px; text-transform: uppercase; letter-spacing: .1em; color: #888; margin-bottom: 4px; }
.meta-name  { font-size: 13px; font-weight: 700; color: #111; }
.meta-sub   { font-size: 11px; color: #555; margin-top: 3px; line-height: 1.5; }
.meta-date-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #111; margin-bottom: 4px; }
.meta-date-value { font-size: 12px; color: #333; }

/* ── ITEMS TABLE ── */
.items { width: 100%; border-collapse: collapse; margin-bottom: 0; }
.items thead th {
    font-size: 9px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .1em; color: #111;
    padding: 9px 0 9px;
    border-top: 1.5px solid #111;
    border-bottom: 1.5px solid #111;
    text-align: left;
}
.items thead th.r { text-align: right; }
.items tbody td {
    padding: 11px 0;
    border-bottom: 1px solid #e8e8e8;
    font-size: 11px;
    color: #222;
}
.items tbody td.r { text-align: right; color: #333; }
.items tbody tr:last-child td { border-bottom: 1.5px solid #111; }

/* ── TOTALS ── */
.totals { width: 220px; margin-left: auto; margin-top: 10px; }
.total-row { display: table; width: 100%; padding: 5px 0; }
.tr-label { display: table-cell; font-size: 10px; color: #555; }
.tr-value { display: table-cell; text-align: right; font-size: 10px; color: #222; font-weight: 500; }
.total-final { display: table; width: 100%; padding: 10px 0 4px; border-top: 1.5px solid #111; margin-top: 4px; }
.tf-label { display: table-cell; font-size: 13px; font-weight: 700; color: #111; }
.tf-value { display: table-cell; text-align: right; font-size: 13px; font-weight: 700; color: #111; }

/* ── THANK YOU ── */
.thankyou { font-size: 22px; font-weight: 700; color: #111; margin: 32px 0 28px; }

/* ── FOOTER ── */
.footer { display: table; width: 100%; border-top: 1.5px solid #111; padding-top: 16px; margin-top: 8px; }
.footer-left  { display: table-cell; vertical-align: top; width: 50%; }
.footer-right { display: table-cell; vertical-align: top; text-align: right; }
.footer-title { font-size: 12px; font-weight: 700; color: #111; margin-bottom: 6px; }
.footer-line  { font-size: 10px; color: #444; line-height: 1.7; }

/* ── STATUS NOTE ── */
.status-note { font-size: 10px; color: #555; margin-bottom: 20px; }
.status-note strong { color: #111; }
</style>
</head>
<body>

{{-- Top --}}
<div class="top">
    <div class="top-left">
        <div class="order-label">Order Number:</div>
        <div class="order-number">{{ $penjualan->no_faktur }}</div>
    </div>
    <div class="top-right">
        <div class="invoice-word">INVOICE</div>
    </div>
</div>

<hr class="line">

{{-- Meta --}}
<div class="meta">
    <div class="meta-left">
        <div class="meta-eyebrow">Invoice To:</div>
        <div class="meta-name">{{ strtoupper($penjualan->customer) }}</div>
        <div class="meta-sub">
            Metode Bayar: {{ ucfirst($penjualan->metode_bayar) }}
            @if($penjualan->keterangan)<br>{{ $penjualan->keterangan }}@endif
        </div>
    </div>
    <div class="meta-right">
        <div class="meta-date-label">Invoice Date:</div>
        <div class="meta-date-value">{{ $penjualan->tanggal->format('d F Y') }}</div>
    </div>
</div>

{{-- Items --}}
<table class="items">
    <thead>
        <tr>
            <th>Item</th>
            <th class="r" width="50">Qty</th>
            <th class="r" width="130">Unit Price</th>
            <th class="r" width="130">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($penjualan->details as $d)
        <tr>
            <td>{{ $d->produk }}</td>
            <td class="r">{{ $d->qty }}</td>
            <td class="r">Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
            <td class="r">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- Totals --}}
<div class="totals">
    @if($penjualan->status_bayar === 'dp')
    <div class="total-row">
        <span class="tr-label">Subtotal</span>
        <span class="tr-value">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</span>
    </div>
    <div class="total-row">
        <span class="tr-label">DP Dibayar</span>
        <span class="tr-value">Rp {{ number_format($penjualan->dp, 0, ',', '.') }}</span>
    </div>
    <div class="total-final">
        <span class="tf-label">Sisa Tagihan</span>
        <span class="tf-value">Rp {{ number_format($penjualan->sisa, 0, ',', '.') }}</span>
    </div>
    @else
    <div class="total-final">
        <span class="tf-label">Total</span>
        <span class="tf-value">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</span>
    </div>
    @endif
</div>

{{-- Thank you --}}
<div class="thankyou">Thank you!</div>

@if($penjualan->status_bayar === 'dp')
<div class="status-note">
    <strong>Status: DP / Uang Muka.</strong>
    Sisa tagihan sebesar <strong>Rp {{ number_format($penjualan->sisa, 0, ',', '.') }}</strong> harap dilunasi sesuai kesepakatan.
</div>
@else
<div class="status-note"><strong>Status: Lunas.</strong> Pembayaran telah diterima. Terima kasih atas kepercayaan Anda.</div>
@endif

{{-- Footer: Payment Info + Company --}}
<div class="footer">
    <div class="footer-left">
        <div class="footer-title">Payment Information</div>
        <div class="footer-line">
            <strong>Bank BCA</strong><br>
            Account Name &nbsp;: AHMAD HAMDI<br>
            Account No. &nbsp;&nbsp;&nbsp;&nbsp;: 2471155391<br>
            <br>
            <strong>Bank BRI</strong><br>
            Account Name &nbsp;: ISTIROHAH<br>
            Account No. &nbsp;&nbsp;&nbsp;&nbsp;: 589701073180538
        </div>
    </div>
    <div class="footer-right">
        <div class="footer-title">Cacam Furniture</div>
        <div class="footer-line">
            Mebel &amp; Furnitur Custom<br>
            Dicetak {{ date('d/m/Y H:i') }}
        </div>
    </div>
</div>

</body>
</html>
