<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PenjualanController extends Controller
{
    public function index()
    {
        $noInvoicePreview = $this->generateNoInvoice();

        $riwayat = PenjualanDetail::with('penjualan')
            ->whereHas('penjualan', fn ($q) => $q->where('status', 'selesai'))
            ->latest()
            ->paginate(15);

        return view('penjualans.index', compact('noInvoicePreview', 'riwayat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'        => 'required|date',
            'customer'       => 'required|string|max:255',
            'status_bayar'   => 'required|in:dp,lunas',
            'dp'             => 'required_if:status_bayar,dp|nullable|numeric|min:0',
            'metode_bayar'   => 'required|in:cash,transfer',
            'keterangan'     => 'nullable|string',
            'bukti_transfer' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'items'          => 'required|array|min:1',
            'items.*.produk' => 'required|string|max:255',
            'items.*.qty'    => 'required|integer|min:1',
            'items.*.harga'  => 'required|numeric|min:0',
            'items.*.biaya_produksi' => 'required|numeric|min:0',
            'items.*.biaya_aksesori' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $total = 0;
            $items = [];

            foreach ($validated['items'] as $item) {
                $subtotal = $item['harga'] * $item['qty'];
                $total += $subtotal;
                $items[] = [
                    'produk'         => $item['produk'],
                    'qty'            => $item['qty'],
                    'harga'          => $item['harga'],
                    'subtotal'       => $subtotal,
                    'biaya_produksi' => $item['biaya_produksi'],
                    'biaya_aksesori' => $item['biaya_aksesori'] ?? 0,
                ];
            }

            $statusBayar = $validated['status_bayar'];
            $dp          = $statusBayar === 'dp' ? (float) $validated['dp'] : $total;
            $sisa        = $statusBayar === 'dp' ? $total - $dp : 0;

            $buktiPath = null;
            if ($request->hasFile('bukti_transfer')) {
                $buktiPath = $request->file('bukti_transfer')->store('bukti-transfer', 'public');
            }

            $penjualan = Penjualan::create([
                'no_faktur'    => $this->generateNoInvoice(),
                'tanggal'      => $validated['tanggal'],
                'customer'     => $validated['customer'],
                'total'        => $total,
                'status_bayar' => $statusBayar,
                'dp'           => $dp,
                'sisa'         => $sisa,
                'metode_bayar' => $validated['metode_bayar'],
                'bukti_transfer' => $buktiPath,
                'keterangan'   => $validated['keterangan'] ?? null,
                'status'       => 'selesai',
            ]);

            foreach ($items as $item) {
                $penjualan->details()->create($item);
            }

            // Catat otomatis ke kas — DP saja kalau status DP, full kalau lunas
            Kas::create([
                'tipe'          => 'masuk',
                'kategori'      => 'pendapatan',
                'jumlah'        => $dp,   // $dp = total jika lunas, nominal dp jika status dp
                'tanggal'       => $validated['tanggal'],
                'keterangan'    => 'Invoice ' . $penjualan->no_faktur . ' — ' . $validated['customer'],
                'penjualan_id'  => $penjualan->id,
            ]);
        });

        return redirect()->route('penjualans.index')->with('success', 'Penjualan berhasil disimpan.');
    }

    public function lunasi(Request $request, Penjualan $penjualan)
    {
        if ($penjualan->status_bayar !== 'dp') {
            return back()->with('error', 'Invoice ini sudah lunas.');
        }

        $request->validate([
            'tanggal_lunas' => 'required|date',
        ]);

        $sisa = $penjualan->sisa;

        $penjualan->update([
            'status_bayar'  => 'lunas',
            'dp'            => $penjualan->total,
            'sisa'          => 0,
            'tanggal_lunas' => $request->tanggal_lunas,
        ]);

        // Catat pelunasan sisa ke kas
        \App\Models\Kas::create([
            'tipe'         => 'masuk',
            'kategori'     => 'pendapatan',
            'jumlah'       => $sisa,
            'tanggal'      => $request->tanggal_lunas,
            'keterangan'   => 'Pelunasan DP ' . $penjualan->no_faktur . ' — ' . $penjualan->customer,
            'penjualan_id' => $penjualan->id,
        ]);

        return redirect()->route('admin-keuangan.index', ['tab' => 'invoice'])
            ->with('success', 'Invoice ' . $penjualan->no_faktur . ' berhasil dilunasi.');
    }

    public function destroy(Penjualan $penjualan)
    {
        if ($penjualan->bukti_transfer) {
            Storage::disk('public')->delete($penjualan->bukti_transfer);
        }

        // Hapus entri kas yang terkait
        \App\Models\Kas::where('penjualan_id', $penjualan->id)->delete();

        $penjualan->delete();

        return redirect()->route('penjualans.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    private function generateNoInvoice()
    {
        $prefix = 'INV-' . date('Ym') . '-';
        $last = Penjualan::where('no_faktur', 'like', $prefix . '%')
            ->orderByDesc('no_faktur')
            ->value('no_faktur');

        $number = $last ? (int) substr($last, -4) + 1 : 1;

        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}
